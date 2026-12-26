<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EsewaPaymentController extends Controller
{
    // Start eSewa payment
    public function pay(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_method !== 'eSewa') {
            abort(403);
        }

        // Prevent duplicate payment
        if ($order->payment_status === 'Paid') {
            return redirect()->route('orders.success', [
                'order' => $order->id,
            ])->with('success', 'This order has already been paid.');
        }

        $amount = number_format((float) $order->price, 2, '.', '');

        $transactionUuid = (string) Str::uuid();

        $order->update([
            'esewa_transaction_uuid' => $transactionUuid,
            'payment_status' => 'Pending',
        ]);

        $productCode = config('services.esewa.product_code');
        $secretKey = config('services.esewa.secret_key');

        $signedFieldNames = 'total_amount,transaction_uuid,product_code';

        $message = "total_amount={$amount},transaction_uuid={$transactionUuid},product_code={$productCode}";

        $signature = base64_encode(
            hash_hmac('sha256', $message, $secretKey, true)
        );

        $paymentData = [
            'amount' => $amount,
            'tax_amount' => '0',
            'total_amount' => $amount,
            'transaction_uuid' => $transactionUuid,
            'product_code' => $productCode,
            'product_service_charge' => '0',
            'product_delivery_charge' => '0',
            'success_url' => route('esewa.success', $order->id),
            'failure_url' => route('esewa.failure', $order->id),
            'signed_field_names' => $signedFieldNames,
            'signature' => $signature,
        ];

        return view('esewa-redirect', [
            'formUrl' => config('services.esewa.form_url'),
            'paymentData' => $paymentData,
        ]);
    }

    // Verify successful payment
    public function success(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === 'Paid') {
            return redirect()->route('orders.success', [
                'order' => $order->id,
            ]);
        }

        try {
            $encodedData = str_replace(
                ' ',
                '+',
                $request->query('data', '')
            );

            $decodedData = base64_decode($encodedData, true);

            if ($decodedData === false) {
                throw new \Exception('Invalid eSewa response.');
            }

            $responseData = json_decode($decodedData, true);

            if (!is_array($responseData)) {
                throw new \Exception('Invalid payment response.');
            }

            $signedFields = explode(
                ',',
                $responseData['signed_field_names'] ?? ''
            );

            $requiredFields = [
                'status',
                'total_amount',
                'transaction_uuid',
                'product_code',
            ];

            if (array_diff($requiredFields, $signedFields)) {
                throw new \Exception('Required signed fields are missing.');
            }

            $messageParts = [];

            foreach ($signedFields as $field) {
                if (!array_key_exists($field, $responseData)) {
                    throw new \Exception('Missing signed response field.');
                }

                $messageParts[] = $field . '=' . $responseData[$field];
            }

            $message = implode(',', $messageParts);

            $expectedSignature = base64_encode(
                hash_hmac(
                    'sha256',
                    $message,
                    config('services.esewa.secret_key'),
                    true
                )
            );

            if (!hash_equals(
                $expectedSignature,
                $responseData['signature'] ?? ''
            )) {
                throw new \Exception('Payment signature verification failed.');
            }

            $expectedAmount = number_format(
                (float) $order->price,
                2,
                '.',
                ''
            );

            if (
                ($responseData['status'] ?? '') !== 'COMPLETE' ||
                ($responseData['transaction_uuid'] ?? '') !== $order->esewa_transaction_uuid ||
                ($responseData['product_code'] ?? '') !== config('services.esewa.product_code') ||
                number_format((float) ($responseData['total_amount'] ?? 0), 2, '.', '') !== $expectedAmount
            ) {
                throw new \Exception('Payment details do not match the order.');
            }

            // Verify payment directly with eSewa
            $verification = Http::timeout(20)->get(
                config('services.esewa.status_url'),
                [
                    'product_code' => config('services.esewa.product_code'),
                    'total_amount' => $expectedAmount,
                    'transaction_uuid' => $order->esewa_transaction_uuid,
                ]
            );

            if (!$verification->successful()) {
                throw new \Exception('Could not verify payment with eSewa.');
            }

            $verificationData = $verification->json();

            if (
                !is_array($verificationData) ||
                ($verificationData['status'] ?? '') !== 'COMPLETE' ||
                ($verificationData['transaction_uuid'] ?? '') !== $order->esewa_transaction_uuid ||
                ($verificationData['product_code'] ?? '') !== config('services.esewa.product_code') ||
                number_format((float) ($verificationData['total_amount'] ?? 0), 2, '.', '') !== $expectedAmount
            ) {
                throw new \Exception('eSewa has not confirmed this payment.');
            }

            $order->update([
                'payment_status' => 'Paid',
                'esewa_reference_code' => $verificationData['ref_id'] ?? null,
            ]);

            return redirect()->route('orders.success', [
                'order' => $order->id,
            ])->with('success', 'Your eSewa payment was successful!');

        } catch (\Throwable $e) {

            Log::error(
                'eSewa payment verification failed: ' . $e->getMessage()
            );

            return redirect()->route('orders.success', [
                'order' => $order->id,
            ])->with('error', 'Payment could not be verified. Please contact the administrator.');
        }
    }

    // Handle failed or cancelled payment
    public function failure(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === 'Pending') {
            $order->update([
                'payment_status' => 'Failed',
            ]);
        }

        return redirect()->route('orders.success', [
            'order' => $order->id,
        ])->with('error', 'Payment was cancelled or unsuccessful. You can contact the administrator for assistance.');
    }
}
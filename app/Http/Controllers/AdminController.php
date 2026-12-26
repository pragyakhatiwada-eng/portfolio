<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\OrderStatusUpdatedMail;

class AdminController extends Controller
{
    // Admin Orders Dashboard
    public function index()
    {
        $orders = Order::with('user')->latest()->get();

        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'Pending')->count();

        $confirmedOrders = Order::where('status', 'Confirmed')->count();

        $deliveredOrders = Order::where('status', 'Delivered')->count();

        $totalOrderValue = Order::whereIn('status', [
            'Confirmed',
            'Shipped',
            'Delivered'
        ])->sum('price');

        $totalPaid = Order::where('payment_status', 'Paid')->sum('price');

        $unpaidOrders = Order::whereIn('payment_status', [
            'Unpaid',
            'Pending'
        ])->count();

        return view('admin.orders', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'confirmedOrders',
            'deliveredOrders',
            'totalOrderValue',
            'totalPaid',
            'unpaidOrders'
        ));
    }

    // Update Order Delivery Status and Send Email
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Shipped,Delivered,Cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update([
            'status' => $newStatus,
        ]);

        if ($oldStatus !== $newStatus) {
            try {
                $customerEmail = $order->user?->email;

                if ($customerEmail) {
                    Mail::to($customerEmail)
                        ->send(new OrderStatusUpdatedMail($order));
                }
            } catch (\Throwable $e) {
                Log::error('BookBridge order status email failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders')
            ->with('success', 'Order status updated successfully!');
    }

    // Update Payment Status Separately
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:Pending,Paid,Unpaid,Failed',
        ]);

        if (
            $request->payment_status === 'Paid' &&
            $order->payment_method === 'eSewa' &&
            empty($order->esewa_reference_code)
        ) {
            return redirect()->route('admin.orders')
                ->with('error', 'Cannot mark eSewa payment as Paid without a verified eSewa reference code.');
        }

        $order->update([
            'payment_status' => $request->payment_status,
        ]);

        return redirect()->route('admin.orders')
            ->with('success', 'Payment status updated successfully!');
    }

    // Update Order Status and Payment Status Together
    public function updateBothStatuses(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Shipped,Delivered,Cancelled',
            'payment_status' => 'required|in:Pending,Paid,Unpaid,Failed',
        ]);

        if (
            $request->payment_status === 'Paid' &&
            $order->payment_method === 'eSewa' &&
            empty($order->esewa_reference_code)
        ) {
            return redirect()->route('admin.orders')
                ->with('error', 'Cannot mark eSewa payment as Paid without a verified eSewa reference code.');
        }

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update([
            'status' => $newStatus,
            'payment_status' => $request->payment_status,
        ]);

        // Send email when delivery status changes
        if ($oldStatus !== $newStatus) {
            try {
                $customerEmail = $order->user?->email;

                if ($customerEmail) {
                    Mail::to($customerEmail)
                        ->send(new OrderStatusUpdatedMail($order));
                }
            } catch (\Throwable $e) {
                Log::error('BookBridge order status email failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders')
            ->with('success', 'Order and payment statuses updated successfully!');
    }
}
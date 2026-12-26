<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function cancel($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        if ($order->status !== 'Pending') {
            return redirect()->route('orders.index')
                ->with('error', 'Only pending orders can be cancelled.');
        }

        $order->update([
            'status' => 'Cancelled',
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Your order has been cancelled successfully.');
    }
}
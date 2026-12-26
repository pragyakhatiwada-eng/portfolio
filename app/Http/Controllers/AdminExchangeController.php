<?php

namespace App\Http\Controllers;

use App\Models\Exchange;
use Illuminate\Http\Request;

class AdminExchangeController extends Controller
{
    // Display all exchange requests
    public function index()
    {
        $exchanges = Exchange::with('user')
            ->latest()
            ->get();

        return view('admin.exchanges', compact('exchanges'));
    }

    // Update exchange request status
    public function updateStatus(Request $request, Exchange $exchange)
    {
        $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected,Completed',
        ]);

        $exchange->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.exchanges')
            ->with('success', 'Exchange status updated successfully!');
    }
}

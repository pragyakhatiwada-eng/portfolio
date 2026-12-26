<?php

namespace App\Http\Controllers;

use App\Models\Exchange;
use Illuminate\Http\Request;

class ExchangeController extends Controller
{
    // Show logged-in user's exchange requests
    public function myExchanges()
    {
        $exchanges = Exchange::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('my-exchanges', compact('exchanges'));
    }
}
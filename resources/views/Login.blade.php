@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-6 py-16">
    <div class="bg-white p-8 rounded-3xl border border-rose-100 shadow-sm">
        <h2 class="text-2xl font-bold text-rose-950 text-center mb-6">Login to BookBridge</h2>
        
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                <input type="email" placeholder="you@example.com" class="w-full p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" placeholder="••••••••" class="w-full p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
            </div>
            <button class="w-full bg-rose-800 text-white font-semibold py-3 rounded-xl hover:bg-rose-900 transition mt-2">
                Sign In
            </button>
        </form>
    </div>
</div>
@endsection
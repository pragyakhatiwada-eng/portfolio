@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-6 py-12">
    <div class="bg-white p-8 rounded-3xl border border-rose-100 shadow-sm">
        <h2 class="text-2xl font-bold text-rose-950 text-center mb-2">Join BookBridge Community 💖</h2>
        <p class="text-sm text-gray-500 text-center mb-6">Create an account to start exchanging books across Nepal.</p>
        
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" placeholder="e.g. Aarav Sharma" class="w-full p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                <input type="email" placeholder="you@example.com" class="w-full p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" placeholder="••••••••" class="w-full p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password</label>
                <input type="password" placeholder="••••••••" class="w-full p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
            </div>
            <button class="w-full bg-rose-800 text-white font-semibold py-3 rounded-xl hover:bg-rose-900 transition mt-2">
                Create Account
            </button>
        </form>

        <p class="text-xs text-center text-gray-500 mt-6">
            Already have an account? <a href="/login" class="text-rose-800 font-semibold hover:underline">Log in here</a>
        </p>
    </div>
</div>
@endsection
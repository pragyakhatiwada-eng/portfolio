@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-16 text-center">
    <!-- Title -->
    <h2 class="text-4xl font-extrabold text-rose-950 mb-6">About BookBridge</h2>
    
    <!-- Mission Statement -->
    <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto mb-12">
        BookBridge was created to make books affordable, accessible, and sustainable across Nepal. Instead of letting great books sit on shelves gathering dust, our community allows readers to <span class="font-semibold text-rose-900">buy thrift books at low prices</span>, <span class="font-semibold text-rose-900">sell read collections</span>, and <span class="font-semibold text-rose-900">exchange novels</span> directly with fellow book lovers.
    </p>

    <!-- Stats Section -->
    <div class="bg-white p-8 rounded-3xl border border-rose-100 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
        <div>
            <h3 class="text-4xl font-extrabold text-rose-900 mb-1">500+</h3>
            <p class="text-gray-500 text-sm font-medium">Thrift Books Listed</p>
        </div>
        <div>
            <h3 class="text-4xl font-extrabold text-rose-900 mb-1">300+</h3>
            <p class="text-gray-500 text-sm font-medium">Exchanges & Sales</p>
        </div>
        <div>
            <h3 class="text-4xl font-extrabold text-rose-900 mb-1">200+</h3>
            <p class="text-gray-500 text-sm font-medium">Active Readers</p>
        </div>
    </div>

    <!-- Core Pillars -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
        <div class="bg-white/60 p-6 rounded-2xl border border-rose-100">
            <h4 class="font-bold text-rose-950 text-lg mb-1">🛍️ Affordable Thrift</h4>
            <p class="text-xs text-gray-600">Buy second-hand literature, textbooks, and novels without breaking your bank account.</p>
        </div>
        <div class="bg-white/60 p-6 rounded-2xl border border-rose-100">
            <h4 class="font-bold text-rose-950 text-lg mb-1">💵 Turn Shelf Space to Cash</h4>
            <p class="text-xs text-gray-600">Give your read books a new home and earn money by selling them directly to buyers.</p>
        </div>
        <div class="bg-white/60 p-6 rounded-2xl border border-rose-100">
            <h4 class="font-bold text-rose-950 text-lg mb-1">🤝 Zero-Cost Swaps</h4>
            <p class="text-xs text-gray-600">Trade books directly with readers in your local city without spending a rupee.</p>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto text-center px-6 py-16">
    <!-- Hero Heading -->
    <h1 class="text-5xl font-extrabold text-rose-950 mb-6 leading-tight">
        Welcome to BookBridge
    </h1>
    
    <!-- Hero Subtitle featuring Thrift, Buy, Sell & Exchange -->
    <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-10">
        Nepal's marketplace for pre-loved stories. Buy affordable thrift books, sell your read collection, or exchange novels with book lovers near you.
    </p>
    
    <!-- Action Buttons -->
    <div class="flex justify-center gap-4 mb-16">
        <a href="/browse" class="bg-rose-200 text-rose-950 font-semibold px-8 py-3 rounded-2xl hover:bg-rose-300 transition shadow-sm">
            📖 Explore Books
        </a>
        <a href="/register" class="border-2 border-rose-300 text-rose-900 font-semibold px-8 py-3 rounded-2xl hover:bg-rose-50 transition">
            💖 Join Community
        </a>
    </div>

    <!-- Feature Cards: Buy, Sell, Exchange -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
        <!-- Card 1: Buy Thrift Books -->
        <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
            <div class="text-3xl mb-3">🛒</div>
            <h3 class="font-bold text-lg text-rose-950 mb-2">Buy Thrift Books</h3>
            <p class="text-sm text-gray-600">Find second-hand novels, textbooks, and rare finds at student-friendly prices.</p>
        </div>

        <!-- Card 2: Sell Your Books -->
        <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
            <div class="text-3xl mb-3">💰</div>
            <h3 class="font-bold text-lg text-rose-950 mb-2">Sell & Earn</h3>
            <p class="text-sm text-gray-600">Turn your read books sitting on shelves into extra cash by listing them in seconds.</p>
        </div>

        <!-- Card 3: Exchange Novels -->
        <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
            <div class="text-3xl mb-3">🔄</div>
            <h3 class="font-bold text-lg text-rose-950 mb-2">Free Exchange</h3>
            <p class="text-sm text-gray-600">Swap books directly with local readers without spending money on new reads.</p>
        </div>
    </div>
</div>
@endsection
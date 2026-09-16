@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    
    <!-- Title & Explanation -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h1 class="text-3xl font-extrabold text-rose-950">Book Exchange Hub 🔄</h1>
        <p class="text-gray-600 text-sm mt-2">
            Post a book you've finished reading to trade, or request a swap from another community member across Nepal without spending money.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Left Side: Post a Book Form -->
        <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm">
            <h2 class="text-lg font-bold text-rose-950 mb-1">List Your Book for Swap</h2>
            <p class="text-xs text-gray-500 mb-5">Offer a book to receive swap requests.</p>

            <form action="/exchange" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Book Title</label>
                    <input type="text" placeholder="e.g. Palpasa Café" class="w-full p-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Author</label>
                    <input type="text" placeholder="e.g. Narayan Wagle" class="w-full p-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Book Condition</label>
                    <select class="w-full p-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
                        <option>Like New</option>
                        <option>Good Condition</option>
                        <option>Fair Condition</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Book Wanted in Return</label>
                    <input type="text" placeholder="e.g. Karnali Blues or Open" class="w-full p-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Contact / Phone Number</label>
                    <input type="text" placeholder="e.g. 98XXXXXXXX" class="w-full p-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-rose-300" required>
                </div>

                <button type="submit" class="w-full bg-rose-800 text-white font-semibold py-3 rounded-xl hover:bg-rose-900 transition mt-2 shadow-sm text-sm">
                    Post Book for Swap
                </button>
            </form>
        </div>

        <!-- Right Side: Available Swap Listings Feed -->
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-lg font-bold text-rose-950 mb-1">Available Books for Exchange</h2>
            <p class="text-xs text-gray-500 mb-4">Click "Request Swap" to connect with the owner directly.</p>

            @php
                $exchangeListings = [
                    ['title' => 'Karnali Blues', 'author' => 'Buddhisagar', 'owner' => 'Aarav S.', 'wanted' => 'Seto Dharti', 'condition' => 'Like New', 'phone' => '9800000000'],
                    ['title' => 'Shirishko Phool', 'author' => 'Parijat', 'owner' => 'Srijana K.', 'wanted' => 'Any Fiction', 'condition' => 'Good Condition', 'phone' => '9800000001'],
                    ['title' => 'Summer Love', 'author' => 'Subin Bhattarai', 'owner' => 'Pooja T.', 'wanted' => 'Saaya', 'condition' => 'Fair Condition', 'phone' => '9800000002'],
                ];
            @endphp

            @foreach($exchangeListings as $item)
                <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="bg-emerald-100 text-emerald-900 text-[10px] font-bold px-2 py-0.5 rounded-full">Available</span>
                            <span class="text-xs text-gray-400 font-medium">{{ $item['condition'] }}</span>
                        </div>
                        <h3 class="font-bold text-rose-950 text-base">{{ $item['title'] }}</h3>
                        <p class="text-xs text-gray-500">By {{ $item['author'] }} • Posted by <span class="font-semibold text-gray-700">{{ $item['owner'] }}</span></p>
                        <p class="text-xs text-rose-900 bg-rose-50 inline-block px-2 py-1 rounded-md mt-1">
                            🎯 Looking to swap for: <span class="font-semibold">{{ $item['wanted'] }}</span>
                        </p>
                    </div>

                    <a href="https://wa.me/977{{ $item['phone'] }}?text=Hi!%20I%20want%20to%20swap%20books%20with%20you%20for%20{{ urlencode($item['title']) }}" target="_blank" class="w-full sm:w-auto text-center bg-rose-800 text-white font-semibold text-xs px-4 py-2.5 rounded-xl hover:bg-rose-900 transition shadow-sm whitespace-nowrap">
                        Request Swap 🤝
                    </a>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Top Banner for Exchange Users -->
    <div class="bg-rose-100/70 border border-rose-200 rounded-2xl p-4 mb-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="text-2xl">🔄</span>
            <div>
                <p class="text-rose-950 font-bold text-sm">Looking to swap books for free instead of buying?</p>
                <p class="text-rose-800 text-xs">Visit our dedicated Exchange Hub to trade directly with local readers.</p>
            </div>
        </div>
        <a href="/exchange" class="whitespace-nowrap bg-white text-rose-900 border border-rose-300 font-bold text-xs px-4 py-2 rounded-xl hover:bg-rose-50 transition shadow-sm">
            Go to Exchange Hub →
        </a>
    </div>

    <!-- Header & Search Bar Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-rose-950 tracking-tight">Thrift Book Store</h1>
            <p class="text-gray-500 text-sm mt-1">Buy pre-loved Nepalese literature delivered straight to you.</p>
        </div>

        <!-- Search Input Bar -->
        <div class="w-full md:w-80 relative">
            <input 
                type="text" 
                id="searchInput" 
                onkeyup="filterBooks()" 
                placeholder="Search title or author..." 
                class="w-full pl-10 pr-4 py-3 rounded-2xl border border-rose-200 bg-white focus:outline-none focus:ring-2 focus:ring-rose-400 text-sm shadow-sm"
            >
            <span class="absolute left-3.5 top-3.5 text-gray-400 text-sm">🔍</span>
        </div>
    </div>

    <!-- Book Grid Container -->
    <div id="bookGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @php
            $books = [
                ['title' => 'Palpasa Cafe', 'author' => 'Narayan Wagle', 'price' => '250', 'condition' => 'Like New'],
                ['title' => 'Seto Dharti', 'author' => 'Amar Neupane', 'price' => '300', 'condition' => 'Good Condition'],
                ['title' => 'Karnali Blues', 'author' => 'Buddhisagar', 'price' => '280', 'condition' => 'Fair Condition'],
                ['title' => 'Phirphire', 'author' => 'Buddhisagar', 'price' => '320', 'condition' => 'Like New'],
                ['title' => 'Eklo', 'author' => 'Buddhisagar', 'price' => '350', 'condition' => 'Brand New'],
                ['title' => 'Shirishko Phool', 'author' => 'Parijat', 'price' => '180', 'condition' => 'Good Condition'],
                ['title' => 'Mahattahin', 'author' => 'Parijat', 'price' => '200', 'condition' => 'Fair Condition'],
                ['title' => 'Toribari Bata ra Sapanaharu', 'author' => 'Parijat', 'price' => '220', 'condition' => 'Good Condition'],
                ['title' => 'Sumnima', 'author' => 'B. P. Koirala', 'price' => '150', 'condition' => 'Well Read'],
                ['title' => 'Narendra Dai', 'author' => 'B. P. Koirala', 'price' => '160', 'condition' => 'Good Condition'],
                ['title' => 'Teen Ghumti', 'author' => 'B. P. Koirala', 'price' => '170', 'condition' => 'Like New'],
                ['title' => 'Modiaain', 'author' => 'B. P. Koirala', 'price' => '140', 'condition' => 'Fair Condition'],
                ['title' => 'Hitler ra Yahudi', 'author' => 'B. P. Koirala', 'price' => '190', 'condition' => 'Good Condition'],
                ['title' => 'Babu, Aama ra Chhora', 'author' => 'B. P. Koirala', 'price' => '180', 'condition' => 'Good Condition'],
                ['title' => 'Seto Bagh', 'author' => 'Diamond Shumsher Rana', 'price' => '260', 'condition' => 'Fair Condition'],
                ['title' => 'Basanti', 'author' => 'Diamond Shumsher Rana', 'price' => '240', 'condition' => 'Good Condition'],
                ['title' => 'Anita', 'author' => 'Diamond Shumsher Rana', 'price' => '230', 'condition' => 'Like New'],
                ['title' => 'Pagal Basti', 'author' => 'Sarubhakta', 'price' => '270', 'condition' => 'Good Condition'],
                ['title' => 'Taruni Kheti', 'author' => 'Sarubhakta', 'price' => '210', 'condition' => 'Fair Condition'],
                ['title' => 'Samaya Trasadi', 'author' => 'Sarubhakta', 'price' => '220', 'condition' => 'Good Condition'],
                ['title' => 'Summer Love', 'author' => 'Subin Bhattarai', 'price' => '220', 'condition' => 'Like New'],
                ['title' => 'Saaya', 'author' => 'Subin Bhattarai', 'price' => '230', 'condition' => 'Good Condition'],
                ['title' => 'Priya Sufi', 'author' => 'Subin Bhattarai', 'price' => '250', 'condition' => 'Brand New'],
                ['title' => 'Monsoon', 'author' => 'Subin Bhattarai', 'price' => '240', 'condition' => 'Good Condition'],
                ['title' => 'Maya Jal', 'author' => 'Subin Bhattarai', 'price' => '260', 'condition' => 'Like New'],
                ['title' => 'Radha', 'author' => 'Krishna Dharabasi', 'price' => '290', 'condition' => 'Good Condition'],
                ['title' => 'Urgenko Ghoda', 'author' => 'Krishna Dharabasi', 'price' => '270', 'condition' => 'Fair Condition'],
                ['title' => 'Nathiya', 'author' => 'Saraswati Pratiksha', 'price' => '310', 'condition' => 'Like New'],
                ['title' => 'Karaudau Kasturi', 'author' => 'Amar Neupane', 'price' => '280', 'condition' => 'Good Condition'],
                ['title' => 'Ular', 'author' => 'Nayan Raj Pandey', 'price' => '190', 'condition' => 'Fair Condition'],
                ['title' => 'Loo', 'author' => 'Nayan Raj Pandey', 'price' => '260', 'condition' => 'Good Condition'],
                ['title' => 'Sallipir', 'author' => 'Nayan Raj Pandey', 'price' => '280', 'condition' => 'Like New'],
                ['title' => 'Jiyara', 'author' => 'Nayan Raj Pandey', 'price' => '300', 'condition' => 'Brand New'],
                ['title' => 'Pallo Gharko Jhyal', 'author' => 'Govinda Bahadur Malla (Gothale)', 'price' => '150', 'condition' => 'Well Read'],
                ['title' => 'Rupamati', 'author' => 'Rudra Raj Pandey', 'price' => '180', 'condition' => 'Fair Condition'],
                ['title' => 'Madhavi', 'author' => 'Madan Mani Dixit', 'price' => '350', 'condition' => 'Good Condition'],
                ['title' => 'Champa', 'author' => 'Laxmi Prasad Devkota', 'price' => '160', 'condition' => 'Good Condition'],
                ['title' => 'Basain', 'author' => 'Lil Bahadur Chhetri', 'price' => '170', 'condition' => 'Fair Condition'],
                ['title' => 'Muglan', 'author' => 'Diamond Shumsher Rana', 'price' => '200', 'condition' => 'Good Condition'],
                ['title' => 'Alikhit', 'author' => 'Dhruba Chandra Gautam', 'price' => '220', 'condition' => 'Fair Condition'],
                ['title' => 'Ghamka Pailaharu', 'author' => 'Dhruba Chandra Gautam', 'price' => '210', 'condition' => 'Good Condition'],
                ['title' => 'Dhamboji Chowk', 'author' => 'Dhruba Chandra Gautam', 'price' => '230', 'condition' => 'Like New'],
                ['title' => 'Jyoti Jyoti Mahajyoti', 'author' => 'Daulat Bikram Bista', 'price' => '240', 'condition' => 'Fair Condition'],
                ['title' => 'Chhapamar ko Chhoro', 'author' => 'Daulat Bikram Bista', 'price' => '190', 'condition' => 'Good Condition'],
                ['title' => 'Kharani', 'author' => 'Bhawani Bhikshu', 'price' => '180', 'condition' => 'Well Read'],
                ['title' => 'Agat', 'author' => 'Bhawani Bhikshu', 'price' => '250', 'condition' => 'Good Condition'],
                ['title' => 'Hari Bahadur', 'author' => 'Krishna Abiral', 'price' => '220', 'condition' => 'Like New'],
                ['title' => 'Gulabi Umer', 'author' => 'Nabin Bibhas', 'price' => '200', 'condition' => 'Good Condition'],
                ['title' => 'Nilo Prem', 'author' => 'Bimal Acharya', 'price' => '210', 'condition' => 'Like New'],
                ['title' => 'Mayur Times', 'author' => 'Narayan Wagle', 'price' => '270', 'condition' => 'Good Condition']
            ];
        @endphp

        @foreach($books as $book)
            <div class="book-card bg-white rounded-3xl p-5 border border-rose-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                <div>
                    <!-- Visual Cover Box Placeholder -->
                    <div class="w-full h-40 bg-gradient-to-br from-rose-50 to-pink-100 rounded-2xl flex flex-col items-center justify-center p-3 text-center mb-4 border border-rose-100/60 relative group">
                        <span class="text-3xl mb-1">📖</span>
                        <span class="text-xs font-bold text-rose-900/80 px-2 line-clamp-2">{{ $book['title'] }}</span>
                        
                        <!-- Condition Tag -->
                        <span class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded-full border border-gray-100">
                            {{ $book['condition'] }}
                        </span>
                    </div>

                    <!-- Book Info -->
                    <h3 class="book-title font-bold text-base text-rose-950 leading-snug line-clamp-1">{{ $book['title'] }}</h3>
                    <p class="book-author text-xs text-gray-500 mt-1">By {{ $book['author'] }}</p>
                </div>

                <!-- Footer / Price & Action -->
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-gray-400 block font-medium">Thrift Price</span>
                        <span class="text-base font-extrabold text-rose-900">Rs. {{ $book['price'] }}</span>
                    </div>
                    <button class="bg-rose-800 text-white px-4 py-2 rounded-xl text-xs font-semibold hover:bg-rose-900 transition shadow-sm active:scale-95">
                        Buy Now
                    </button>
                </div>
            </div>
        @endforeach

    </div>
</div>

<!-- JS Instant Search -->
<script>
    function filterBooks() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.book-card');

        cards.forEach(card => {
            const title = card.querySelector('.book-title').textContent.toLowerCase();
            const author = card.querySelector('.book-author').textContent.toLowerCase();

            if (title.includes(query) || author.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endsection
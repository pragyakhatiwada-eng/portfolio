<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookBridge - Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-rose-50/30 text-gray-800 font-sans antialiased">

    <!-- Navigation Header -->
    <header class="bg-white border-b border-rose-100 py-4 px-6">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-rose-950">📚 BookBridge</a>
            <div class="flex items-center gap-4">
                <a href="{{ url('/browse') }}" class="text-sm font-semibold text-gray-600 hover:text-rose-900">Browse Store</a>
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-rose-950">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-rose-900">Log in</a>
                    <a href="{{ route('register') }}" class="bg-rose-200 text-rose-950 text-sm font-semibold px-4 py-2 rounded-xl hover:bg-rose-300 transition">Join</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto text-center px-6 py-16">
        <h1 class="text-5xl md:text-6xl font-extrabold text-rose-950 mb-6 leading-tight tracking-tight">
            Welcome to <span class="text-rose-600">BookBridge</span>
        </h1>
        
        <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-10 leading-relaxed">
            Nepal's hub for pre-loved books. Purchase affordable thrift books or exchange your favorite novels with local readers across the community.
        </p>
        
        <div class="flex flex-wrap justify-center gap-4 mb-16">
            <a href="{{ url('/browse') }}" class="inline-flex items-center gap-2 bg-rose-200 text-rose-950 font-semibold px-8 py-3.5 rounded-2xl hover:bg-rose-300 transition-all shadow-sm">
                📖 Browse Store
            </a>

            @auth
                <a href="{{ url('/books/create') }}" class="inline-flex items-center gap-2 border-2 border-rose-300 text-rose-900 font-semibold px-8 py-3.5 rounded-2xl hover:bg-rose-50 transition-all">
                    ➕ Post a Book
                </a>
            @else
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 border-2 border-rose-300 text-rose-900 font-semibold px-8 py-3.5 rounded-2xl hover:bg-rose-50 transition-all">
                    💖 Join Community
                </a>
            @endauth
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left max-w-3xl mx-auto">
            <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
                <div class="text-3xl mb-3">🛍️</div>
                <h3 class="font-bold text-lg text-rose-950 mb-2">Purchase Thrift Books</h3>
                <p class="text-sm text-gray-600">Buy quality second-hand novels, literature, and academic books at student-friendly prices.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-rose-100 shadow-sm">
                <div class="text-3xl mb-3">🔄</div>
                <h3 class="font-bold text-lg text-rose-950 mb-2">Free Exchange</h3>
                <p class="text-sm text-gray-600">Swap books directly with local readers across Nepal without spending a single rupee.</p>
            </div>
        </div>
    </div>

</body>
</html>
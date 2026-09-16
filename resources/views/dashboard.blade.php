<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('BookBridge User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Banner --}}
            <div class="bg-indigo-700 text-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                    <p class="mt-1 text-indigo-100">Manage your listed books, view recent exchanges, or discover new reads on BookBridge.</p>
                </div>
                <a href="{{ route('books.create') }}" class="px-4 py-2 bg-white text-indigo-700 font-semibold rounded-lg shadow hover:bg-indigo-50 transition">
                    + List a New Book
                </a>
            </div>

            {{-- Overview Quick Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat 1: Total Listed -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">My Listed Books</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">
                        {{ $myBooksCount ?? 0 }}
                    </p>
                </div>

                <!-- Stat 2: Total Categories -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Available Categories</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">
                        {{ $categoriesCount ?? 0 }}
                    </p>
                </div>

                <!-- Stat 3: Total Books Available -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-amber-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Community Platform Books</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">
                        {{ $totalBooksCount ?? 0 }}
                    </p>
                </div>
            </div>

            {{-- Quick Links & Navigation --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h4>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 transition">
                        Browse All Books
                    </a>
                    <a href="{{ route('my-books.index') }}" class="px-4 py-2 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-200 transition">
                        Manage My Listings
                    </a>
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-200 transition">
                        Update Account Profile
                    </a>
                </div>
            </div>

            {{-- Recent Books Table / List --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Your Recent Book Listings</h4>
                
                @if(isset($recentBooks) && $recentBooks->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase">
                                    <th class="py-3 px-4">Title</th>
                                    <th class="py-3 px-4">Author</th>
                                    <th class="py-3 px-4">Category</th>
                                    <th class="py-3 px-4">Price (NPR)</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @foreach($recentBooks as $book)
                                    <tr>
                                        <td class="py-3 px-4 font-medium text-gray-900">{{ $book->title }}</td>
                                        <td class="py-3 px-4 text-gray-600">{{ $book->author }}</td>
                                        <td class="py-3 px-4 text-gray-600">{{ $book->category->name ?? 'N/A' }}</td>
                                        <td class="py-3 px-4 font-semibold text-gray-800">
                                            {{ $book->price > 0 ? 'Rs. ' . $book->price : 'Free / Donate' }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $book->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $book->is_available ? 'Available' : 'Unavailable' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <a href="{{ route('books.show', $book->id) }}" class="text-indigo-600 hover:underline mr-2">View</a>
                                            <a href="{{ route('books.edit', $book->id) }}" class="text-gray-600 hover:underline">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 py-4">You haven't added any books yet. Click <strong>"List a New Book"</strong> to get started!</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
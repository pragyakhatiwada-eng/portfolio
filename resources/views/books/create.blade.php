<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add a New Book for Exchange') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="title" :value="__('Book Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required autofocus />
                    </div>

                    <div>
                        <x-input-label for="author" :value="__('Author')" />
                        <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" required />
                    </div>

                    <div>
                        <x-input-label for="genre" :value="__('Genre / Category')" />
                        <x-text-input id="genre" name="genre" type="text" class="mt-1 block w-full" placeholder="e.g. Fiction, Computer Science, Mystery" />
                    </div>

                    <div>
                        <x-input-label for="condition" :value="__('Condition')" />
                        <select name="condition" id="condition" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="New">New</option>
                            <option value="Like New">Like New</option>
                            <option value="Good" selected>Good</option>
                            <option value="Fair">Fair</option>
                            <option value="Poor">Poor</option>
                        </select>
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Tell readers about the book's condition or what you want to swap for..."></textarea>
                    </div>

                    <div>
                        <x-input-label for="cover_image" :value="__('Book Cover Image (Optional)')" />
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Post Book') }}</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
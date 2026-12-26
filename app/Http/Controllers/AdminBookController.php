<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        return view('admin.books', compact('books'));
    }

    public function create()
    {
        return view('admin.books-create');
    }

    private function storeCoverImage($file)
    {
        $imageInfo = getimagesize($file->getRealPath());

        if ($imageInfo === false) {
            throw ValidationException::withMessages([
                'cover_image' => 'Please upload a valid image.',
            ]);
        }

        $extensions = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
        ];

        $imageType = $imageInfo[2];

        if (!isset($extensions[$imageType])) {
            throw ValidationException::withMessages([
                'cover_image' => 'Only JPG, PNG and WebP images are allowed.',
            ]);
        }

        $directory = storage_path('app/public/books');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::random(40) . '.' . $extensions[$imageType];

        $file->move($directory, $filename);

        return 'books/' . $filename;
    }

    private function deleteCoverImage($imagePath)
    {
        if (!$imagePath) {
            return;
        }

        $fullPath = storage_path('app/public/' . $imagePath);

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|file|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('cover_image')) {
            $imagePath = $this->storeCoverImage(
                $request->file('cover_image')
            );
        }

        Book::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'author' => $request->author,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'cover_image' => $imagePath,
            'is_available' => true,
        ]);

        return redirect()->route('admin.books')
            ->with('success', 'Book added successfully!');
    }

    public function edit(Book $book)
    {
        return view('admin.books-edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|file|max:2048',
            'is_available' => 'required|boolean',
        ]);

        $imagePath = $book->cover_image;

        if ($request->hasFile('cover_image')) {
            $newImagePath = $this->storeCoverImage(
                $request->file('cover_image')
            );

            $this->deleteCoverImage($imagePath);

            $imagePath = $newImagePath;
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'cover_image' => $imagePath,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.books')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        $this->deleteCoverImage($book->cover_image);

        $book->delete();

        return redirect()->route('admin.books')
            ->with('success', 'Book deleted successfully!');
    }
}

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| BookBridge Frontend & Public Routes
|--------------------------------------------------------------------------
*/

// Home / Welcome Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Custom Bookbridge Frontend Pages
Route::get('/exchange', function () {
    return view('Exchange');
});

Route::get('/about', function () {
    return view('About');
});

/*
|--------------------------------------------------------------------------
| Authenticated Dashboard & User Routes
|--------------------------------------------------------------------------
*/

// User Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Auth Protected Routes (Profile & Book Management)
Route::middleware('auth')->group(function () {
    // User Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Book Management
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
});

// Laravel Breeze Authentication Routes (login, register, logout, etc.)
require __DIR__.'/auth.php';
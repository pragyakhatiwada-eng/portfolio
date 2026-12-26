<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

use App\Models\Order;
use App\Models\Book;
use App\Models\Exchange;

use App\Mail\OrderPlacedMail;

use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\AdminExchangeController;
use App\Http\Controllers\EsewaPaymentController;


// ==========================================
// HOME
// ==========================================

Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// PUBLIC PAGES
// ==========================================

Route::get('/browse', function () {
    $databaseBooks = Book::latest()->get();

    return view('browse', compact('databaseBooks'));
});

Route::get('/exchange', function () {
    return view('exchange');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/sell', function () {
    return view('sell');
});


// ==========================================
// ORIGINAL BOOKS
// ==========================================

$originalBooks = [
    'summer-love' => ['title' => 'Summer Love', 'price' => 300],
    'saaya' => ['title' => 'Saaya', 'price' => 250],
    'monsoon' => ['title' => 'Monsoon', 'price' => 280],
    'priya-sufi' => ['title' => 'Priya Sufi', 'price' => 300],
    'palpasa-cafe' => ['title' => 'Palpasa Cafe', 'price' => 350],
    'karnali-blues' => ['title' => 'Karnali Blues', 'price' => 350],
    'phirphire' => ['title' => 'Phirphire', 'price' => 300],
    'seto-dharti' => ['title' => 'Seto Dharti', 'price' => 300],
    'radha' => ['title' => 'Radha', 'price' => 250],
    'shirishko-phool' => ['title' => 'Shirishko Phool', 'price' => 200],
    'muna-madan' => ['title' => 'Muna Madan', 'price' => 150],
    'basain' => ['title' => 'Basain', 'price' => 250],
    'muglan' => ['title' => 'Muglan', 'price' => 300],
    'pagal-basti' => ['title' => 'Pagal Basti', 'price' => 280],
    'yogmaya' => ['title' => 'Yogmaya', 'price' => 350],
    'loo' => ['title' => 'Loo', 'price' => 200],
    'seto-bagh' => ['title' => 'Seto Bagh', 'price' => 300],
    'atomic-habits' => ['title' => 'Atomic Habits', 'price' => 450],
    'deep-work' => ['title' => 'Deep Work', 'price' => 400],
    'psychology-of-money' => ['title' => 'The Psychology of Money', 'price' => 450],
    '5-am-club' => ['title' => 'The 5 AM Club', 'price' => 400],
    'godan' => ['title' => 'Godan', 'price' => 200],
    'gaban' => ['title' => 'Gaban', 'price' => 200],
    'nirmala' => ['title' => 'Nirmala', 'price' => 180],
];


// ==========================================
// MY ORDERS
// ==========================================

Route::get('/my-orders', [
    OrderController::class,
    'index'
])->middleware('auth')->name('orders.index');

Route::patch('/my-orders/{id}/cancel', [
    OrderController::class,
    'cancel'
])->middleware('auth')->name('orders.cancel');


// ==========================================
// MY EXCHANGES
// ==========================================

Route::get('/my-exchanges', [
    ExchangeController::class,
    'myExchanges'
])->middleware('auth')->name('exchanges.my');


// ==========================================
// SUBMIT EXCHANGE REQUEST
// ==========================================

Route::post('/exchange/request', function (Request $request) {

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'book' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'condition' => 'required|string|max:100',
        'wanted_book' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
    ]);

    Exchange::create([
        'user_id' => auth()->id(),
        'name' => $data['name'],
        'phone' => $data['phone'],
        'book' => $data['book'],
        'author' => $data['author'],
        'category' => $data['category'],
        'condition' => $data['condition'],
        'wanted_book' => $data['wanted_book'],
        'description' => $data['description'] ?? null,
        'status' => 'Pending',
    ]);

    return redirect('/exchange')
        ->with('success', 'Your exchange request has been submitted successfully!');

})->middleware('auth')->name('exchange.request');


// ==========================================
// BUY NOW - CHECKOUT PAGE
// ==========================================

Route::get('/buy-book/{book}', function ($book) use ($originalBooks) {

    $databaseBook = Book::where('slug', $book)->first();

    if ($databaseBook) {

        if (!$databaseBook->is_available) {
            return redirect('/browse')
                ->with('error', 'Sorry! This book is currently unavailable.');
        }

        $selectedBook = $databaseBook;

    } else {

        if (!isset($originalBooks[$book])) {
            abort(404);
        }

        $selectedBook = (object) $originalBooks[$book];
    }

    return view('checkout', compact('selectedBook'));

})->middleware('auth')->name('books.buy');


// ==========================================
// SUBMIT CHECKOUT ORDER
// ==========================================

Route::post('/buy-book/{book}/checkout', function (Request $request, $book) use ($originalBooks) {

    $data = $request->validate([
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'delivery_address' => 'required|string|max:1000',
        'payment_method' => 'required|in:eSewa,Cash on Delivery',
    ]);

    $databaseBook = Book::where('slug', $book)->first();

    if ($databaseBook) {

        if (!$databaseBook->is_available) {
            return redirect('/browse')
                ->with('error', 'Sorry! This book is currently unavailable.');
        }

        $selectedBook = [
            'title' => $databaseBook->title,
            'author' => $databaseBook->author,
            'price' => $databaseBook->price,
        ];

    } else {

        if (!isset($originalBooks[$book])) {
            abort(404);
        }

        $selectedBook = $originalBooks[$book];
        $selectedBook['author'] = null;
    }

    $order = Order::create([
        'user_id' => auth()->id(),
        'book_title' => $selectedBook['title'],
        'author' => $selectedBook['author'] ?? null,
        'price' => $selectedBook['price'],
        'status' => 'Pending',
        'customer_name' => $data['customer_name'],
        'phone' => $data['phone'],
        'delivery_address' => $data['delivery_address'],
        'payment_method' => $data['payment_method'],
        'payment_status' => $data['payment_method'] === 'eSewa'
            ? 'Pending'
            : 'Unpaid',
        'transaction_id' => null,
    ]);

    // Send order confirmation email
    try {

        Mail::to(auth()->user()->email)
            ->send(new OrderPlacedMail($order));

    } catch (\Throwable $e) {

        Log::error('BookBridge order email failed: ' . $e->getMessage());
    }

    // eSewa payment
    if ($data['payment_method'] === 'eSewa') {

        return redirect()->route('esewa.pay', [
            'order' => $order->id,
        ]);
    }

    // Cash on Delivery
    return redirect()->route('orders.success', [
        'order' => $order->id,
    ]);

})->middleware('auth')->name('books.checkout.store');


// ==========================================
// ORDER SUCCESS PAGE
// ==========================================

Route::get('/order-success/{order}', function ($order) {

    $order = Order::where('user_id', auth()->id())
        ->findOrFail($order);

    return view('order-success', compact('order'));

})->middleware('auth')->name('orders.success');


// ==========================================
// ESEWA SANDBOX PAYMENT
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/esewa/pay/{order}', [
        EsewaPaymentController::class,
        'pay'
    ])->name('esewa.pay');

    Route::get('/esewa/success/{order}', [
        EsewaPaymentController::class,
        'success'
    ])->name('esewa.success');

    Route::get('/esewa/failure/{order}', [
        EsewaPaymentController::class,
        'failure'
    ])->name('esewa.failure');

});


// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    // Admin Orders
    Route::get('/admin/orders', [
        AdminController::class,
        'index'
    ])->name('admin.orders');

    Route::patch('/admin/orders/{order}', [
        AdminController::class,
        'updateStatus'
    ])->name('admin.orders.update');

    Route::patch('/admin/orders/{order}/payment', [
        AdminController::class,
        'updatePaymentStatus'
    ])->name('admin.orders.payment');

    // Update Order Status and Payment Status Together
    Route::patch('/admin/orders/{order}/update-both', [
        AdminController::class,
        'updateBothStatuses'
    ])->name('admin.orders.updateBoth');


    // Admin Books
    Route::get('/admin/books', [
        AdminBookController::class,
        'index'
    ])->name('admin.books');

    Route::get('/admin/books/create', [
        AdminBookController::class,
        'create'
    ])->name('admin.books.create');

    Route::post('/admin/books', [
        AdminBookController::class,
        'store'
    ])->name('admin.books.store');

    Route::get('/admin/books/{book}/edit', [
        AdminBookController::class,
        'edit'
    ])->name('admin.books.edit');

    Route::put('/admin/books/{book}', [
        AdminBookController::class,
        'update'
    ])->name('admin.books.update');

    Route::delete('/admin/books/{book}', [
        AdminBookController::class,
        'destroy'
    ])->name('admin.books.destroy');


    // Admin Exchanges
    Route::get('/admin/exchanges', [
        AdminExchangeController::class,
        'index'
    ])->name('admin.exchanges');

    Route::patch('/admin/exchanges/{exchange}', [
        AdminExchangeController::class,
        'updateStatus'
    ])->name('admin.exchanges.update');

});


// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

require __DIR__.'/auth.php';
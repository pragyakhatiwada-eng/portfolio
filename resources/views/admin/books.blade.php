
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books | BookBridge</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #fff5f8;
            color: #6d4654;
        }

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #b76e87;
            font-size: 34px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #94727e;
            margin-bottom: 25px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .top-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .add-btn, .home-btn {
            padding: 12px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .add-btn {
            background: #d98da6;
            color: white;
        }

        .add-btn:hover {
            background: #bf718e;
        }

        .home-btn {
            background: white;
            color: #98536c;
            border: 1px solid #e8bfd0;
        }

        .home-btn:hover {
            background: #f9dce6;
        }

        .alert {
            background: #e8f7e9;
            color: #347b42;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 22px;
        }

        .book-card {
            background: white;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 5px 18px rgba(180, 110, 135, 0.10);
        }

        .book-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 12px;
            background: #fff0f4;
        }

        .no-image {
            height: 210px;
            background: #fff0f4;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #bd8296;
        }

        .book-card h3 {
            margin-top: 15px;
            color: #9f5f77;
            font-size: 19px;
        }

        .book-card p {
            margin-top: 7px;
            font-size: 13px;
            color: #92717d;
        }

        .price {
            color: #b76e87 !important;
            font-weight: 700;
            font-size: 17px !important;
        }

        .status {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 12px;
            border-radius: 20px;
            background: #e8f7e9;
            color: #347b42;
            font-size: 12px;
        }

        .unavailable {
            background: #ffe5e5;
            color: #b44b4b;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }

        .edit-btn, .delete-btn {
            border: none;
            padding: 9px 15px;
            border-radius: 20px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .edit-btn {
            background: #f9dce6;
            color: #98536c;
        }

        .delete-btn {
            background: #ffe2e2;
            color: #b44b4b;
        }

        .empty {
            text-align: center;
            background: white;
            padding: 50px 20px;
            border-radius: 18px;
            color: #94727e;
        }

        @media(max-width: 600px) {
            h1 {
                font-size: 27px;
            }

            .container {
                margin: 20px auto;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <div>
            <h1>Manage Books 📚</h1>
            <p class="subtitle">Manage your BookBridge collection.</p>
        </div>

        <div class="top-actions">

            <a href="{{ url('/') }}" class="home-btn">
                ← Back to Home
            </a>

            <a href="{{ route('admin.books.create') }}" class="add-btn">
                + Add New Book
            </a>

        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($books->count() > 0)

        <div class="books-grid">

            @foreach($books as $book)

                <div class="book-card">

                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                    @else
                        <div class="no-image">
                            📖 No Cover Image
                        </div>
                    @endif

                    <h3>{{ $book->title }}</h3>

                    <p>Author: {{ $book->author }}</p>

                    <p>Category: {{ $book->category }}</p>

                    <p class="price">Rs. {{ number_format($book->price, 2) }}</p>

                    @if($book->is_available)
                        <span class="status">Available</span>
                    @else
                        <span class="status unavailable">Unavailable</span>
                    @endif

                    <div class="actions">

                        <a href="{{ route('admin.books.edit', $book->id) }}" class="edit-btn">
                            Edit
                        </a>

                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this book?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h2>No books added yet 📚</h2>
            <p>Click the Add New Book button to add your first book.</p>
        </div>

    @endif

</div>

</body>
</html>

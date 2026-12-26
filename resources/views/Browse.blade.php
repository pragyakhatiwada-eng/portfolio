
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Browse Books | BookBridge</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #fff7fa;
            color: #3d2630;
        }

        /* HEADER */
        .page-header {
            text-align: center;
            padding: 65px 20px 40px;
            background: linear-gradient(135deg, #fff7fa, #fce5ed);
        }

        .page-header h1 {
            font-family: Georgia, serif;
            font-size: 48px;
            margin-bottom: 12px;
        }

        .page-header h1 span {
            color: #c75b7a;
        }

        .page-header p {
            color: #765f68;
            font-size: 17px;
        }

        /* SEARCH */
        .search-area {
            padding: 35px 7% 10px;
        }

        .search-box {
            max-width: 700px;
            margin: auto;
            display: flex;
            background: white;
            border: 1px solid #efd5de;
            border-radius: 35px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 16px 22px;
            font-size: 16px;
        }

        .search-box button {
            border: none;
            background: #c75b7a;
            color: white;
            padding: 0 28px;
            cursor: pointer;
        }

        /* FILTER */
        .filter-area {
            padding: 25px 7%;
            text-align: center;
        }

        .filter-area button {
            border: 1px solid #e0a5b7;
            background: white;
            color: #a94462;
            padding: 9px 18px;
            margin: 5px;
            border-radius: 20px;
            cursor: pointer;
        }

        .filter-area button:hover,
        .filter-area button.active {
            background: #c75b7a;
            color: white;
        }

        /* BOOK GRID */
        .books-container {
            padding: 30px 7% 80px;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 28px;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #f0dce3;
            box-shadow: 0 5px 18px rgba(0,0,0,0.06);
            transition: 0.3s;
        }

        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }

        .book-cover {
            width: 100%;
            height: 260px;
            object-fit: cover;
            background: #f7dce5;
        }

        .book-info {
            padding: 17px;
        }

        .category {
            font-size: 11px;
            color: #c75b7a;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .book-info h3 {
            font-family: Georgia, serif;
            font-size: 18px;
            margin: 7px 0;
            line-height: 1.3;
        }

        .author {
            color: #806a73;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .price {
            color: #c75b7a;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .condition {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .available {
            color: #25834b;
        }

        .unavailable {
            color: #c03952;
        }

        .exchange-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #c75b7a;
            color: white;
            padding: 10px;
            border-radius: 22px;
            font-size: 14px;
        }

        .exchange-btn:hover {
            background: #a94462;
        }

        .disabled-btn {
            display: block;
            text-align: center;
            background: #e5d5da;
            color: #806a73;
            padding: 10px;
            border-radius: 22px;
            font-size: 14px;
            cursor: not-allowed;
        }

        .no-books {
            display: none;
            text-align: center;
            color: #806a73;
            padding: 35px;
            font-size: 17px;
            grid-column: 1 / -1;
        }

        .success-message {
            max-width: 700px;
            margin: 20px auto 0;
            padding: 12px 18px;
            background: #fce5ed;
            color: #a94462;
            border-radius: 10px;
            text-align: center;
        }

        /* FOOTER */
        footer {
            background: #3d2630;
            color: white;
            text-align: center;
            padding: 30px;
        }

        footer h3 {
            font-family: Georgia, serif;
            margin-bottom: 8px;
        }

        footer p {
            color: #d9c5cc;
            font-size: 14px;
        }

        /* MOBILE */
        @media(max-width: 700px) {
            .page-header h1 {
                font-size: 38px;
            }

            .search-box button {
                padding: 0 18px;
            }

            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .book-cover {
                height: 220px;
            }
        }
    </style>
</head>

<body>

    {{-- SHARED NAVBAR --}}
    @include('partials.navbar')

    <!-- HEADER -->
    <section class="page-header">
        <h1>Explore Our <span>Books</span></h1>

        <p>
            Discover stories, ideas and adventures waiting for a new reader.
        </p>
    </section>

    <!-- SUCCESS / ERROR MESSAGE -->
    @if(session('error'))
        <div class="success-message">
            {{ session('error') }}
        </div>
    @endif

    <!-- SEARCH -->
    <div class="search-area">
        <div class="search-box">

            <input
                type="text"
                id="searchInput"
                placeholder="Search by book title or author..."
            >

            <button type="button" onclick="searchBooks()">
                Search
            </button>

        </div>
    </div>

    <!-- FILTER BUTTONS -->
    <div class="filter-area">

        <button class="active" onclick="filterBooks('all', this)">
            All Books
        </button>

        <button onclick="filterBooks('nepali', this)">
            Nepali
        </button>

        <button onclick="filterBooks('selfhelp', this)">
            Self-Help
        </button>

        <button onclick="filterBooks('hindi', this)">
            Hindi
        </button>

    </div>

    <!-- BOOKS -->
    <section class="books-container">

        <div class="books-grid" id="booksGrid">

            {{-- ALL BOOKS FROM DATABASE --}}
            @forelse($databaseBooks as $book)

                @php
                    $bookCategory = strtolower($book->category ?? '');

                    if (str_contains($bookCategory, 'nepali')) {
                        $filterCategory = 'nepali';
                    } elseif (str_contains($bookCategory, 'hindi')) {
                        $filterCategory = 'hindi';
                    } elseif (str_contains($bookCategory, 'self')) {
                        $filterCategory = 'selfhelp';
                    } else {
                        $filterCategory = 'all';
                    }
                @endphp

                <div class="book-card"
                     data-category="{{ $filterCategory }}"
                     data-search="{{ strtolower(($book->title ?? '') . ' ' . ($book->author ?? '') . ' ' . ($book->category ?? '')) }}">

                    {{-- BOOK COVER --}}
                    @if($book->cover_image)
                        <img
                            class="book-cover"
                            src="{{ asset('storage/' . $book->cover_image) }}"
                            alt="{{ $book->title }}"
                            onerror="this.onerror=null; this.src='https://placehold.co/300x420/f4c8d5/6d4654?text={{ urlencode($book->title) }}';"
                        >
                    @else
                        <img
                            class="book-cover"
                            src="https://placehold.co/300x420/f4c8d5/6d4654?text={{ urlencode($book->title) }}"
                            alt="{{ $book->title }}"
                        >
                    @endif

                    <div class="book-info">

                        <div class="category">
                            {{ $book->category }}
                        </div>

                        <h3>{{ $book->title }}</h3>

                        <p class="author">
                            {{ $book->author }}
                        </p>

                        <p class="price">
                            Rs. {{ number_format((float) $book->price, 2) }}
                        </p>

                        {{-- AVAILABILITY STATUS --}}
                        @if($book->is_available)
                            <p class="condition available">
                                ● Available
                            </p>

                            <a
                                href="{{ route('books.buy', ['book' => $book->slug]) }}"
                                class="exchange-btn"
                            >
                                Buy Now
                            </a>
                        @else
                            <p class="condition unavailable">
                                ● Unavailable
                            </p>

                            <span class="disabled-btn">
                                Currently Unavailable
                            </span>
                        @endif

                    </div>
                </div>

            @empty

                <p class="no-books" style="display:block;">
                    No books have been added yet.
                </p>

            @endforelse

            <p class="no-books" id="noBooks">
                No books found. Try another search.
            </p>

        </div>

    </section>

    <!-- FOOTER -->
    <footer>

        <h3>BookBridge</h3>

        <p>Exchange. Discover. Read.</p>

        <p>© 2026 BookBridge. All rights reserved.</p>

    </footer>

    <!-- SEARCH AND FILTER SCRIPT -->
    <script>

        let selectedCategory = "all";

        function updateBooks() {

            const input = document.getElementById("searchInput")
                .value.toLowerCase().trim();

            const books = document.querySelectorAll(".book-card");

            let visibleCount = 0;

            books.forEach(function(book) {

                const searchText =
                    (book.getAttribute("data-search") || "").toLowerCase();

                const category =
                    book.getAttribute("data-category") || "all";

                const matchesSearch = searchText.includes(input);

                const matchesCategory =
                    selectedCategory === "all" ||
                    category === selectedCategory;

                if (matchesSearch && matchesCategory) {
                    book.style.display = "";
                    visibleCount++;
                } else {
                    book.style.display = "none";
                }

            });

            document.getElementById("noBooks").style.display =
                visibleCount === 0 ? "block" : "none";
        }

        function searchBooks() {
            updateBooks();
        }

        function filterBooks(category, button) {

            selectedCategory = category;

            document.querySelectorAll(".filter-area button")
                .forEach(function(btn) {
                    btn.classList.remove("active");
                });

            button.classList.add("active");

            updateBooks();
        }

        document.getElementById("searchInput")
            .addEventListener("input", updateBooks);

    </script>

</body>
</html>

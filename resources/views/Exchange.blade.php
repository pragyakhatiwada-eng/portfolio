
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Exchange Books - BookBridge</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #4a3540;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
        }

        .heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .heading h1 {
            font-size: 38px;
            color: #8b4964;
            margin-bottom: 10px;
        }

        .heading p {
            color: #765b66;
            font-size: 16px;
        }

        .exchange-box {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(120, 70, 90, 0.12);
            max-width: 700px;
            margin: auto;
        }

        .exchange-box h2 {
            text-align: center;
            color: #9b5270;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #5c3b49;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5b8c9;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            background: #fffafa;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #c97897;
        }

        textarea {
            height: 100px;
            resize: none;
        }

        .exchange-submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #e88eae, #d96b91);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(217, 107, 145, 0.25);
            transition: 0.3s ease;
            margin-top: 10px;
        }

        .exchange-submit-btn:hover {
            background: linear-gradient(135deg, #d96b91, #c95780);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(217, 107, 145, 0.35);
        }

        .available {
            margin-top: 60px;
        }

        .available h2 {
            text-align: center;
            color: #8b4964;
            margin-bottom: 25px;
        }

        .books {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .book-card {
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(120, 70, 90, 0.1);
        }

        .book-card h3 {
            color: #8b4964;
            margin-bottom: 8px;
        }

        .book-card p {
            color: #765b66;
            margin-bottom: 6px;
        }

        .want-btn {
            margin-top: 12px;
            padding: 9px 18px;
            border: none;
            border-radius: 8px;
            background: #f0b5ca;
            color: #5c3b49;
            cursor: pointer;
            font-weight: bold;
        }

        .want-btn:hover {
            background: #df91ae;
        }

        .success-message {
            background: #e7f8ec;
            color: #27643b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #b9e6c5;
        }

        .error-message {
            background: #fff0f0;
            color: #b83232;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .login-message {
            background: #fff0f5;
            color: #8b4964;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .login-message a {
            color: #c95780;
            font-weight: bold;
        }

        footer {
            margin-top: 70px;
            background: #f7c9d9;
            text-align: center;
            padding: 20px;
            color: #5c3b49;
        }

        @media (max-width: 700px) {
            .exchange-box {
                padding: 22px;
            }

            .heading h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="container">

        <div class="heading">
            <h1>Exchange Your Books 📖</h1>
            <p>Give your old books a new home and discover something new to read.</p>
        </div>

        <div class="exchange-box">

            <h2>List a Book for Exchange</h2>

            @if(session('success'))
                <div class="success-message">
                    ♻ {{ session('success') }}
                    <br>
                    You can check your request status from My Exchanges.
                </div>
            @endif

            @if(session('error'))
                <div class="error-message">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    <strong>Please correct the following:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @guest
                <div class="login-message">
                    Please <a href="{{ route('login') }}">log in</a>
                    or <a href="{{ route('register') }}">create an account</a>
                    before submitting an exchange request.
                </div>
            @endguest

            <form id="exchangeForm"
                  action="{{ route('exchange.request') }}"
                  method="POST">

                @csrf

                <div class="form-group">
                    <label>Your Name *</label>
                    <input type="text" name="name" id="userName"
                           placeholder="Enter your name"
                           value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label>Your WhatsApp Number *</label>
                    <input type="tel" name="phone" id="userPhone"
                           placeholder="98XXXXXXXX"
                           value="{{ old('phone') }}" required>
                </div>

                <div class="form-group">
                    <label>Book Name *</label>
                    <input type="text" name="book" id="bookName"
                           placeholder="Enter book name"
                           value="{{ old('book') }}" required>
                </div>

                <div class="form-group">
                    <label>Author *</label>
                    <input type="text" name="author" id="author"
                           placeholder="Enter author's name"
                           value="{{ old('author') }}" required>
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" id="category" required>
                        <option value="">Select Category</option>
                        <option value="Nepali Novels & Literature"
                            {{ old('category') == 'Nepali Novels & Literature' ? 'selected' : '' }}>
                            Nepali Novels & Literature
                        </option>
                        <option value="English Self-Help"
                            {{ old('category') == 'English Self-Help' ? 'selected' : '' }}>
                            English Self-Help
                        </option>
                        <option value="Hindi Novels"
                            {{ old('category') == 'Hindi Novels' ? 'selected' : '' }}>
                            Hindi Novels
                        </option>
                        <option value="Other"
                            {{ old('category') == 'Other' ? 'selected' : '' }}>
                            Other
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Book Condition *</label>
                    <select name="condition" id="condition" required>
                        <option value="">Select Condition</option>
                        <option value="Like New"
                            {{ old('condition') == 'Like New' ? 'selected' : '' }}>
                            Like New
                        </option>
                        <option value="Good"
                            {{ old('condition') == 'Good' ? 'selected' : '' }}>
                            Good
                        </option>
                        <option value="Used"
                            {{ old('condition') == 'Used' ? 'selected' : '' }}>
                            Used
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>What book do you want in exchange? *</label>
                    <input type="text" name="wanted_book" id="wantedBook"
                           placeholder="Example: Summer Love"
                           value="{{ old('wanted_book') }}" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="description"
                              placeholder="Tell something about your book...">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="exchange-submit-btn">
                    ♻ Submit Exchange Request
                </button>

            </form>
        </div>

        <div class="available">

            <h2>Books Available for Exchange</h2>

            <div class="books">

                <div class="book-card">
                    <h3>Summer Love</h3>
                    <p><strong>Author:</strong> Subin Bhattarai</p>
                    <p><strong>Condition:</strong> Good</p>
                    <p>Looking for: Saaya</p>
                    <button type="button" class="want-btn"
                        onclick="requestExchange('Summer Love', 'Subin Bhattarai', 'Saaya')">
                        Request Exchange
                    </button>
                </div>

                <div class="book-card">
                    <h3>Karnali Blues</h3>
                    <p><strong>Author:</strong> Buddhisagar</p>
                    <p><strong>Condition:</strong> Like New</p>
                    <p>Looking for: Phirphire</p>
                    <button type="button" class="want-btn"
                        onclick="requestExchange('Karnali Blues', 'Buddhisagar', 'Phirphire')">
                        Request Exchange
                    </button>
                </div>

                <div class="book-card">
                    <h3>Atomic Habits</h3>
                    <p><strong>Author:</strong> James Clear</p>
                    <p><strong>Condition:</strong> Good</p>
                    <p>Looking for: Deep Work</p>
                    <button type="button" class="want-btn"
                        onclick="requestExchange('Atomic Habits', 'James Clear', 'Deep Work')">
                        Request Exchange
                    </button>
                </div>

                <div class="book-card">
                    <h3>Godan</h3>
                    <p><strong>Author:</strong> Munshi Premchand</p>
                    <p><strong>Condition:</strong> Used</p>
                    <p>Looking for: Gaban</p>
                    <button type="button" class="want-btn"
                        onclick="requestExchange('Godan', 'Munshi Premchand', 'Gaban')">
                        Request Exchange
                    </button>
                </div>

            </div>
        </div>
    </div>

    <footer>
        © {{ date('Y') }} BookBridge | Connect • Exchange • Read
    </footer>

    <script>
        function requestExchange(book, author, wantedBook) {

            document.getElementById('bookName').value = book;
            document.getElementById('author').value = author;
            document.getElementById('wantedBook').value = wantedBook;

            document.getElementById('exchangeForm').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    </script>

</body>
</html>

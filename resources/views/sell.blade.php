
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell a Book | BookBridge</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff5f7;
            font-family: 'Poppins', sans-serif;
            color: #59434d;
        }

        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #e8cbd3;
        }

        header h2 {
            color: #c75b7a;
            font-family: 'Playfair Display', serif;
            margin: 0;
        }

        header a {
            color: #c75b7a;
            text-decoration: none;
            font-weight: 600;
        }

        .container {
            max-width: 650px;
            margin: 45px auto;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px #ead5dc;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            color: #c75b7a;
        }

        .subtitle {
            text-align: center;
            color: #927b85;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 17px 0 7px;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #e7cbd4;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            outline-color: #c75b7a;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #c75b7a;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #a94261;
        }

        @media(max-width: 600px) {
            .container {
                margin: 20px;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>BookBridge 📚</h2>
    <a href="{{ url('/browse') }}">← Back to Browse</a>
</header>

<div class="container">

    <h1>Sell Your Book</h1>
    <p class="subtitle">
        Give your pre-loved books a new home.
    </p>

    <form id="sellBookForm">

        <label>Book Title *</label>
        <input type="text" name="title" placeholder="Enter book title" required>

        <label>Author Name *</label>
        <input type="text" name="author" placeholder="Enter author name" required>

        <label>Description</label>
        <textarea name="description" placeholder="Tell us about your book..."></textarea>

        <label>Price (NPR) *</label>
        <input type="number" name="price" min="1" placeholder="Enter your selling price" required>

        <label>Book Condition *</label>
        <select name="condition" required>
            <option value="">Select condition</option>
            <option>Like New</option>
            <option>Very Good</option>
            <option>Good</option>
            <option>Acceptable</option>
        </select>

        <label>Book Cover Image</label>
        <input type="file" name="cover_image" accept="image/*">

        <button type="submit">Submit Book 📚</button>

    </form>

</div>

<script>
    document.getElementById('sellBookForm').addEventListener('submit', function(event) {
        event.preventDefault();
        alert('Your form design is ready! Database connection will be added next.');
    });
</script>

</body>
</html>

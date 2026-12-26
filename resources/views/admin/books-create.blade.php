
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book | BookBridge</title>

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
            max-width: 750px;
            margin: 40px auto;
            padding: 20px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(180, 110, 135, 0.12);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #b76e87;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #94727e;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #efd3dd;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            color: #6d4654;
            background: #fffafd;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #d98da6;
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .error {
            color: #c03952;
            font-size: 12px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        button, .back-btn {
            border: none;
            padding: 13px 22px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .save-btn {
            background: #d98da6;
            color: white;
        }

        .save-btn:hover {
            background: #bf718e;
        }

        .back-btn {
            background: #f9dce6;
            color: #98536c;
        }

        @media(max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 12px;
            }

            .form-card {
                padding: 22px;
            }

            h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="form-card">

        <h1>Add New Book 📚</h1>

        <p class="subtitle">
            Add a new book to your BookBridge collection.
        </p>

        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Book Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter book title" required>
                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Author *</label>
                <input type="text" name="author" value="{{ old('author') }}" placeholder="Enter author name" required>
                @error('author')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Category *</label>
                <select name="category" required>
                    <option value="">Select category</option>
                    <option value="Nepali" {{ old('category') == 'Nepali' ? 'selected' : '' }}>Nepali</option>
                    <option value="Self-Help" {{ old('category') == 'Self-Help' ? 'selected' : '' }}>Self-Help</option>
                    <option value="Hindi" {{ old('category') == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                    <option value="English" {{ old('category') == 'English' ? 'selected' : '' }}>English</option>
                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Price (Rs.) *</label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" placeholder="Enter price" required>
                @error('price')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Write a short description about the book...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Book Cover Image</label>
                <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
                <p style="font-size:12px; color:#94727e; margin-top:6px;">
                    JPG, PNG or WEBP. Maximum size: 2 MB.
                </p>
                @error('cover_image')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="buttons">

                <button type="submit" class="save-btn">
                    Save Book
                </button>

                <a href="{{ route('admin.books') }}" class="back-btn">
                    Back to Books
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>

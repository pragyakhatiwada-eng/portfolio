
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>BookBridge | Welcome</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fff0f5, #fce4ec, #fff7f9);
            color: #59434d;
        }

        .guest-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 18px;
        }

        .guest-card {
            width: 100%;
            max-width: 460px;
            background: white;
            padding: 38px;
            border-radius: 22px;
            box-shadow: 0 12px 40px rgba(190, 100, 130, 0.13);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #c75b7a;
            margin: 0;
        }

        .brand p {
            color: #927783;
            font-size: 13px;
            margin-top: 7px;
        }

        .guest-card input {
            border: 1px solid #ead5dd !important;
            border-radius: 10px !important;
            width: 100%;
            padding: 10px 12px;
        }

        .guest-card input:focus {
            border-color: #d87998 !important;
            outline: none;
            box-shadow: 0 0 0 3px rgba(216, 121, 152, 0.12);
        }

        .guest-card label {
            color: #745866;
            font-weight: 500;
        }

        .guest-card button {
            background: linear-gradient(135deg, #e88da9, #c75b7a);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 11px 24px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            cursor: pointer;
        }

        .guest-card a {
            color: #c75b7a;
        }

        .home-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    @include('partials.navbar')
    <div class="guest-page">
        
        <div class="guest-card">

            <div class="brand">
                <h1>📚 BookBridge</h1>
                <p>Where stories find new homes.</p>
            </div>

            {{ $slot }}

            <a href="{{ url('/') }}" class="home-link">
                ← Back to Home
            </a>

        </div>
    </div>
</body>
</html>

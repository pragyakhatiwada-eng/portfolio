
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Exchanges | BookBridge</title>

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
            color: #4a3540;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
            min-height: 60vh;
        }

        .heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #8b4964;
            margin-bottom: 10px;
        }

        .heading p {
            color: #765b66;
        }

        .exchange-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 20px;
            box-shadow: 0 5px 18px rgba(120, 70, 90, 0.10);
        }

        .exchange-card h2 {
            color: #8b4964;
            margin-bottom: 15px;
            font-size: 22px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .details p {
            color: #765b66;
            font-size: 14px;
        }

        .details strong {
            color: #5c3b49;
        }

        .status {
            display: inline-block;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .pending {
            background: #fff1d6;
            color: #a66a00;
        }

        .approved {
            background: #e3f5e7;
            color: #287a3d;
        }

        .rejected {
            background: #ffe4e4;
            color: #b83232;
        }

        .completed {
            background: #e5e5ff;
            color: #5151a0;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(120, 70, 90, 0.10);
        }

        .empty h2 {
            color: #8b4964;
            margin-bottom: 12px;
        }

        .empty p {
            color: #765b66;
            margin-bottom: 20px;
        }

        .browse-btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(135deg, #e88eae, #d96b91);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
        }

        footer {
            margin-top: 70px;
            background: #f7c9d9;
            text-align: center;
            padding: 20px;
            color: #5c3b49;
        }

        @media(max-width: 600px) {
            .heading h1 {
                font-size: 29px;
            }

            .exchange-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="container">

        <div class="heading">
            <h1>My Exchanges ♻</h1>
            <p>Track and manage all your book exchange requests.</p>
        </div>

        @if($exchanges->count() > 0)

            @foreach($exchanges as $exchange)

                <div class="exchange-card">

                    <h2>{{ $exchange->book }}</h2>

                    <div class="details">

                        <p><strong>Author:</strong> {{ $exchange->author }}</p>

                        <p><strong>Category:</strong> {{ $exchange->category }}</p>

                        <p><strong>Condition:</strong> {{ $exchange->condition }}</p>

                        <p><strong>Wanted Book:</strong> {{ $exchange->wanted_book }}</p>

                        <p><strong>Contact:</strong> {{ $exchange->phone }}</p>

                        <p><strong>Submitted:</strong> {{ $exchange->created_at->format('d M Y') }}</p>

                    </div>

                    @if($exchange->description)
                        <p style="margin-bottom: 15px; color: #765b66;">
                            <strong>Description:</strong>
                            {{ $exchange->description }}
                        </p>
                    @endif

                    <p style="margin-bottom: 8px;">
                        <strong>Request Status:</strong>
                    </p>

                    <span class="status {{ strtolower($exchange->status) }}">
                        {{ $exchange->status }}
                    </span>

                </div>

            @endforeach

        @else

            <div class="empty">
                <h2>No Exchange Requests Yet 📚</h2>

                <p>You haven't submitted any book exchange requests.</p>

                <a href="{{ url('/exchange') }}" class="browse-btn">
                    Submit an Exchange Request
                </a>
            </div>

        @endif

    </div>

    <footer>
        © {{ date('Y') }} BookBridge | Connect • Exchange • Read
    </footer>

</body>
</html>

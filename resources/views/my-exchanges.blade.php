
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
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff7fa;
            color: #4b3540;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 45px auto;
            min-height: 60vh;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #c75b7a;
            font-size: 35px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #927d87;
            margin-bottom: 30px;
        }

        .exchange-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            margin-bottom: 22px;
            box-shadow: 0 5px 20px rgba(190, 100, 135, 0.08);
            border: 1px solid #f8e3ec;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .card-header h2 {
            font-family: 'Playfair Display', serif;
            color: #bd4d79;
            font-size: 23px;
        }

        .status {
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .pending {
            background: #fff0cc;
            color: #9b6900;
        }

        .approved {
            background: #e3f4ff;
            color: #2373a5;
        }

        .rejected {
            background: #ffe4e4;
            color: #bd3535;
        }

        .completed {
            background: #e2f7e9;
            color: #238047;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .detail {
            font-size: 14px;
            color: #75636c;
            overflow-wrap: anywhere;
        }

        .detail strong {
            display: block;
            color: #4b3540;
            margin-bottom: 5px;
        }

        .description {
            margin-top: 20px;
            background: #fff6f9;
            padding: 15px;
            border-radius: 10px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .description strong {
            display: block;
            margin-bottom: 5px;
        }

        .empty {
            background: white;
            padding: 55px 20px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(190, 100, 135, 0.06);
        }

        .empty h2 {
            color: #bd4d79;
            font-family: 'Playfair Display', serif;
            margin-bottom: 10px;
        }

        .exchange-btn {
            display: inline-block;
            margin-top: 20px;
            background: #c75b7a;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .exchange-btn:hover {
            background: #a94462;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #9b8790;
            font-size: 13px;
        }

        @media(max-width: 650px) {
            .details {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 29px;
            }

            .exchange-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <main class="container">

        <h1>My Exchanges 💗</h1>

        <p class="subtitle">
            Track your book exchange requests and their current status.
        </p>

        @if($exchanges->count() > 0)

            @foreach($exchanges as $exchange)

                <div class="exchange-card">

                    <div class="card-header">

                        <h2>{{ $exchange->book }}</h2>

                        <span class="status {{ strtolower($exchange->status) }}">
                            {{ $exchange->status }}
                        </span>

                    </div>

                    <div class="details">

                        <div class="detail">
                            <strong>Author</strong>
                            {{ $exchange->author }}
                        </div>

                        <div class="detail">
                            <strong>Category</strong>
                            {{ $exchange->category }}
                        </div>

                        <div class="detail">
                            <strong>Book Condition</strong>
                            {{ $exchange->condition }}
                        </div>

                        <div class="detail">
                            <strong>Wanted Book</strong>
                            {{ $exchange->wanted_book }}
                        </div>

                        <div class="detail">
                            <strong>Contact Number</strong>
                            {{ $exchange->phone }}
                        </div>

                        <div class="detail">
                            <strong>Request Date</strong>
                            {{ $exchange->created_at->format('d M Y') }}
                        </div>

                    </div>

                    <div class="description">
                        <strong>Additional Description</strong>

                        {{ $exchange->description ?: 'No additional description provided.' }}
                    </div>

                </div>

            @endforeach

        @else

            <div class="empty">

                <h2>No Exchange Requests Yet</h2>

                <p>You haven't submitted any book exchange requests.</p>

                <a href="{{ url('/exchange') }}" class="exchange-btn">
                    Request an Exchange
                </a>

            </div>

        @endif

    </main>

    <footer class="footer">
        © {{ date('Y') }} BookBridge. All rights reserved.
    </footer>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Exchanges | BookBridge</title>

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

        .header {
            background: #ffffff;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            color: #d85b8a;
            font-weight: 700;
        }

        .header a {
            text-decoration: none;
            color: #d85b8a;
            font-weight: 600;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 45px auto;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #c94f80;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #8c7780;
            margin-bottom: 28px;
        }

        .alert {
            background: #e7f8ed;
            color: #247a43;
            padding: 13px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .exchange-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 5px 20px rgba(190, 100, 135, 0.08);
            border: 1px solid #f8e3ec;
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .card-top h2 {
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
            gap: 15px 25px;
            margin-bottom: 20px;
        }

        .detail {
            font-size: 14px;
            color: #75636c;
            overflow-wrap: anywhere;
        }

        .detail strong {
            color: #4b3540;
            display: block;
            margin-bottom: 4px;
        }

        .description {
            background: #fff6f9;
            padding: 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
        }

        .description strong {
            display: block;
            margin-bottom: 5px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .actions select {
            padding: 10px;
            border: 1px solid #efc8d8;
            border-radius: 8px;
            font-family: inherit;
            background: white;
        }

        .btn {
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .update-btn {
            background: #d85b8a;
            color: white;
        }

        .update-btn:hover {
            background: #bd4775;
        }

        .empty {
            background: white;
            padding: 55px 20px;
            text-align: center;
            border-radius: 15px;
            color: #927e87;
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
                font-size: 28px;
            }

            .container {
                width: 92%;
            }

            .exchange-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="logo">BookBridge</div>
    <a href="{{ route('admin.orders') }}">← Back to Admin Orders</a>
</header>

<main class="container">

    <h1>Exchange Requests</h1>
    <p class="subtitle">
        Manage book exchange requests submitted by your customers.
    </p>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($exchanges->count() > 0)

        @foreach($exchanges as $exchange)

            <div class="exchange-card">

                <div class="card-top">
                    <h2>{{ $exchange->book }}</h2>

                    <span class="status {{ strtolower($exchange->status) }}">
                        {{ $exchange->status }}
                    </span>
                </div>

                <div class="details">

                    <div class="detail">
                        <strong>Customer Name</strong>
                        {{ $exchange->name }}
                    </div>

                    <div class="detail">
                        <strong>Phone Number</strong>
                        {{ $exchange->phone }}
                    </div>

                    <div class="detail">
                        <strong>Customer Account</strong>
                        {{ $exchange->user->email ?? 'Account unavailable' }}
                    </div>

                    <div class="detail">
                        <strong>Book Author</strong>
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
                        <strong>Wants in Exchange</strong>
                        {{ $exchange->wanted_book }}
                    </div>

                    <div class="detail">
                        <strong>Request Submitted</strong>
                        {{ $exchange->created_at->format('d M Y, h:i A') }}
                    </div>

                </div>

                <div class="description">
                    <strong>Additional Description</strong>

                    {{ $exchange->description ?: 'No additional description provided.' }}
                </div>

                <div class="actions">

                    <form action="{{ route('admin.exchanges.update', $exchange->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <select name="status" required>
                            <option value="Pending"
                                {{ $exchange->status == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="Approved"
                                {{ $exchange->status == 'Approved' ? 'selected' : '' }}>
                                Approved
                            </option>

                            <option value="Rejected"
                                {{ $exchange->status == 'Rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>

                            <option value="Completed"
                                {{ $exchange->status == 'Completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                        </select>

                        <button type="submit" class="btn update-btn">
                            Update Status
                        </button>

                    </form>

                </div>

            </div>

        @endforeach

    @else

        <div class="empty">
            <h2>No Exchange Requests Yet</h2>
            <p>Customer exchange requests will appear here.</p>
        </div>

    @endif

</main>

<footer class="footer">
    © {{ date('Y') }} BookBridge. All rights reserved.
</footer>

</body>
</html>

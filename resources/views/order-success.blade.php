
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Confirmed | BookBridge</title>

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
            color: #444;
        }

        .success-container {
            max-width: 750px;
            margin: 65px auto;
            padding: 20px;
        }

        .success-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(200, 100, 140, 0.12);
            text-align: center;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            background: #fce4ec;
            color: #d45d86;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin: 0 auto 20px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: #b94f78;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .order-details {
            background: #fff7fa;
            border-radius: 14px;
            padding: 25px;
            text-align: left;
            margin: 25px 0;
        }

        .order-details h2 {
            font-family: 'Playfair Display', serif;
            color: #b94f78;
            margin-bottom: 18px;
            font-size: 21px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #f2dce5;
            font-size: 13px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span:first-child {
            color: #777;
        }

        .detail-row strong {
            color: #444;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .notice {
            background: #fff0f5;
            border-left: 4px solid #d45d86;
            padding: 15px;
            border-radius: 8px;
            text-align: left;
            font-size: 13px;
            line-height: 1.7;
            margin: 20px 0;
        }

        .browse-btn {
            display: inline-block;
            background: #d45d86;
            color: white;
            text-decoration: none;
            padding: 13px 30px;
            border-radius: 30px;
            margin-top: 15px;
            font-size: 14px;
            transition: 0.3s;
        }

        .browse-btn:hover {
            background: #b94f78;
        }

        @media (max-width: 500px) {
            .success-container {
                margin: 25px auto;
            }

            .success-card {
                padding: 30px 18px;
            }

            h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

@include('partials.navbar')

<div class="success-container">
    <div class="success-card">

        <div class="success-icon">✓</div>

        <h1>Order Placed Successfully!</h1>

        <p class="subtitle">
            Thank you for choosing BookBridge. Your order has been received.
        </p>

        <div class="order-details">

            <h2>Order Details</h2>

            <div class="detail-row">
                <span>Order ID</span>
                <strong>#{{ $order->id }}</strong>
            </div>

            <div class="detail-row">
                <span>Book Title</span>
                <strong>{{ $order->book_title }}</strong>
            </div>

            <div class="detail-row">
                <span>Author</span>
                <strong>{{ $order->author ?? 'Not specified' }}</strong>
            </div>

            <div class="detail-row">
                <span>Price</span>
                <strong>
                    Rs. {{ number_format((float) $order->price, 2) }}
                </strong>
            </div>

            <div class="detail-row">
                <span>Payment Method</span>
                <strong>{{ $order->payment_method }}</strong>
            </div>

            <div class="detail-row">
                <span>Payment Status</span>
                <strong>{{ $order->payment_status }}</strong>
            </div>

            @if($order->transaction_id)
                <div class="detail-row">
                    <span>Transaction ID</span>
                    <strong>{{ $order->transaction_id }}</strong>
                </div>
            @endif

            <div class="detail-row">
                <span>Order Status</span>
                <strong>{{ $order->status }}</strong>
            </div>

        </div>

        @if($order->payment_method === 'eSewa')

            <div class="notice">
                <strong>eSewa Payment:</strong><br>
                Your transaction ID has been submitted.
                Your payment is awaiting manual verification by our admin.
                Your order is not marked as paid yet.
            </div>

        @else

            <div class="notice">
                <strong>Cash on Delivery:</strong><br>
                Your order has been received. Please pay when your book is delivered.
            </div>

        @endif

        <p style="font-size: 13px; color: #777;">
            We appreciate your support. Happy reading! 📚
        </p>

        <a href="{{ url('/browse') }}" class="browse-btn">
            Continue Browsing
        </a>

    </div>
</div>

</body>
</html>

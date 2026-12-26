
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>BookBridge Order Update</title>
</head>

<body style="font-family:Arial,sans-serif;background:#fff7fa;padding:30px;color:#444;">

    <div style="max-width:600px;margin:auto;background:white;padding:30px;border-radius:15px;">

        <h1 style="color:#b94f78;text-align:center;">BookBridge 📚</h1>

        <h2>Hello {{ $order->customer_name }}!</h2>

        <p>Your BookBridge order has been updated.</p>

        <div style="background:#fff0f5;padding:20px;border-radius:10px;">

            <h3 style="color:#b94f78;">Order Update</h3>

            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p><strong>Book:</strong> {{ $order->book_title }}</p>
            <p><strong>Price:</strong> Rs. {{ number_format((float)$order->price, 2) }}</p>
            <p><strong>Current Status:</strong> {{ $order->status }}</p>

        </div>

        @if($order->status === 'Confirmed')
            <p>Great news! Your order has been confirmed. We are preparing your book.</p>
        @elseif($order->status === 'Shipped')
            <p>Your book is on its way!</p>
        @elseif($order->status === 'Delivered')
            <p>Your book has been delivered. We hope you enjoy reading it! 💗</p>
        @elseif($order->status === 'Cancelled')
            <p>Your order has been cancelled. Please contact us if you have questions.</p>
        @else
            <p>Your order status has been updated to {{ $order->status }}.</p>
        @endif

        <p>Thank you for choosing BookBridge!</p>

        <hr style="border:1px solid #f2dce5;">

        <p style="text-align:center;color:#999;font-size:12px;">
            BookBridge | Connecting Readers Through Books
        </p>

    </div>

</body>
</html>

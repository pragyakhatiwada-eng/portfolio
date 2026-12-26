
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>BookBridge Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background:#fff7fa; padding:30px; color:#444;">

    <div style="max-width:600px; margin:auto; background:white; padding:30px; border-radius:15px;">

        <h1 style="color:#b94f78; text-align:center;">BookBridge 📚</h1>

        <h2 style="color:#444;">Your Order Has Been Received!</h2>

        <p>Hello {{ $order->customer_name }},</p>

        <p>Thank you for choosing BookBridge! Your order has been successfully placed.</p>

        <h3 style="color:#b94f78;">Order Details</h3>

        <p><strong>Order ID:</strong> #{{ $order->id }}</p>
        <p><strong>Book:</strong> {{ $order->book_title }}</p>
        <p><strong>Author:</strong> {{ $order->author }}</p>
        <p><strong>Price:</strong> Rs. {{ number_format((float) $order->price, 2) }}</p>
        <p><strong>Payment Method:</strong> {{ $order->payment_method }}</p>
        <p><strong>Payment Status:</strong> {{ $order->payment_status }}</p>
        <p><strong>Order Status:</strong> {{ $order->status }}</p>

        @if($order->payment_method === 'eSewa')
            <p style="background:#fff0f5; padding:15px; border-radius:8px;">
                Your eSewa transaction ID has been submitted.
                Payment is awaiting manual verification by our admin.
            </p>
        @else
            <p style="background:#fff0f5; padding:15px; border-radius:8px;">
                Please pay when your book is delivered.
            </p>
        @endif

        <p>Thank you for supporting BookBridge. Happy reading! 💗</p>

        <hr style="border:1px solid #f2dce5;">

        <p style="text-align:center; color:#999; font-size:12px;">
            BookBridge | Connecting Readers Through Books
        </p>

    </div>

</body>
</html>

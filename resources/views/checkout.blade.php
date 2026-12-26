
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | BookBridge</title>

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

        .checkout-container {
            max-width: 1050px;
            margin: 55px auto;
            padding: 20px;
        }

        .page-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            color: #bd6688;
            font-size: 38px;
        }

        .page-heading p {
            color: #888;
            margin-top: 8px;
            font-size: 14px;
        }

        .checkout-content {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 25px;
        }

        .checkout-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(190, 110, 140, 0.08);
        }

        .checkout-card h2 {
            font-family: 'Playfair Display', serif;
            color: #bd6688;
            font-size: 23px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #f0d4df;
            border-radius: 9px;
            outline: none;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            background: #fffafd;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #d98baa;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #d33;
            font-size: 12px;
            margin-top: 5px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1px solid #f0d4df;
            border-radius: 10px;
            margin-bottom: 12px;
            cursor: pointer;
            background: #fffafd;
        }

        .payment-option input {
            accent-color: #bd6688;
            width: 17px;
            height: 17px;
        }

        .payment-option strong {
            color: #bd6688;
            font-size: 14px;
        }

        .payment-option small {
            display: block;
            color: #888;
            font-size: 11px;
            margin-top: 3px;
        }

        .payment-details {
            display: none;
            background: #fff7fa;
            padding: 18px;
            border-radius: 10px;
            margin: 15px 0 20px;
            line-height: 1.8;
            font-size: 12px;
        }

        .payment-details h3 {
            color: #bd6688;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .qr-placeholder {
            border: 2px dashed #d98baa;
            background: white;
            border-radius: 10px;
            padding: 25px 12px;
            text-align: center;
            margin: 12px 0;
            color: #a45d78;
        }

        .book-summary {
            background: #fff7fa;
            padding: 20px;
            border-radius: 12px;
        }

        .book-summary h3 {
            font-family: 'Playfair Display', serif;
            color: #bd6688;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
            font-size: 13px;
        }

        .summary-row span:first-child {
            color: #888;
        }

        .summary-row span:last-child {
            font-weight: 600;
            text-align: right;
        }

        .total {
            border-top: 1px solid #eed6df;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 17px;
            color: #bd6688;
        }

        .place-order {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #d98baa;
            color: white;
            border: none;
            border-radius: 9px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .place-order:hover {
            background: #bd6688;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #bd6688;
            text-decoration: none;
            font-size: 13px;
        }

        .notice {
            background: #fff2f6;
            color: #a45d78;
            padding: 13px;
            border-radius: 9px;
            font-size: 12px;
            margin-top: 20px;
            line-height: 1.7;
        }

        @media(max-width: 750px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 30px;
            }

            .checkout-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="checkout-container">

        <div class="page-heading">
            <h1>Complete Your Order</h1>
            <p>Just a few details and your book will be one step closer to you.</p>
        </div>

        <div class="checkout-content">

            <div class="checkout-card">

                <h2>Delivery Information</h2>

                <form method="POST"
                    action="{{ route('books.checkout.store', ['book' => request()->route('book')]) }}">

                    @csrf

                    <div class="form-group">
                        <label for="customer_name">Full Name</label>

                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            value="{{ old('customer_name', auth()->user()->name) }}"
                            placeholder="Enter your full name"
                            required
                        >

                        @error('customer_name')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                            required
                        >

                        @error('phone')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="delivery_address">Delivery Address</label>

                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            placeholder="Enter your complete delivery address"
                            required
                        >{{ old('delivery_address') }}</textarea>

                        @error('delivery_address')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <h2>Choose Payment Method</h2>

                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment_method"
                            value="eSewa"
                            {{ old('payment_method') == 'eSewa' ? 'checked' : '' }}
                            required
                        >

                        <span>
                            <strong>eSewa Online Payment</strong>
                            <small>Pay securely through the eSewa payment gateway.</small>
                        </span>

                    </label>

                    <label class="payment-option">

                        <input
                            type="radio"
                            name="payment_method"
                            value="Cash on Delivery"
                            {{ old('payment_method') == 'Cash on Delivery' ? 'checked' : '' }}
                            required
                        >

                        <span>
                            <strong>Cash on Delivery</strong>
                            <small>Pay when your book is delivered.</small>
                        </span>

                    </label>

                    @error('payment_method')
                        <p class="error">{{ $message }}</p>
                    @enderror

                    <div class="payment-details" id="esewa-details">

                        <h3>Pay using eSewa 💚</h3>

                        <p>
                            After placing your order, you will be redirected
                            to the eSewa Sandbox payment gateway.
                        </p>

                        <div class="qr-placeholder">
                            <strong>Secure eSewa Gateway</strong>

                            <p>
                                Complete your payment on the official
                                eSewa test payment page.
                            </p>
                        </div>

                        <p>
                            Your order will remain Pending until eSewa
                            confirms your payment.
                        </p>

                        <p>
                            <strong>Note:</strong> This is a test payment.
                            No real money will be deducted.
                        </p>

                    </div>

                    <div class="payment-details" id="cod-details">

                        <h3>Cash on Delivery</h3>

                        <p>
                            You can pay in cash when your book arrives
                            at your delivery address.
                        </p>

                        <p>No advance payment is required.</p>

                    </div>

                    <button type="submit" class="place-order" id="submitButton">
                        Place Order
                    </button>

                </form>

                <a href="{{ url('/browse') }}" class="back-link">
                    ← Continue Browsing
                </a>

            </div>

            <div class="checkout-card">

                <h2>Order Summary</h2>

                <div class="book-summary">

                    <h3>{{ $selectedBook->title }}</h3>

                    <div class="summary-row">
                        <span>Author</span>
                        <span>{{ $selectedBook->author ?? 'Not specified' }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Quantity</span>
                        <span>1 Book</span>
                    </div>

                    <div class="summary-row total">
                        <span>Total Amount</span>
                        <span>Rs. {{ number_format($selectedBook->price, 2) }}</span>
                    </div>

                </div>

                <div class="notice">
                    ♡ Your order will be saved in BookBridge.

                    You will receive an email confirmation after placing
                    your order.
                </div>

            </div>

        </div>

    </div>

    <script>

        const paymentOptions = document.querySelectorAll(
            'input[name="payment_method"]'
        );

        const esewaDetails = document.getElementById('esewa-details');

        const codDetails = document.getElementById('cod-details');

        const submitButton = document.getElementById('submitButton');

        function updatePaymentDetails() {

            const selected = document.querySelector(
                'input[name="payment_method"]:checked'
            );

            esewaDetails.style.display = 'none';

            codDetails.style.display = 'none';

            submitButton.textContent = 'Place Order';

            if (selected && selected.value === 'eSewa') {

                esewaDetails.style.display = 'block';

                submitButton.textContent = 'Place Order & Pay with eSewa';

            }

            if (selected && selected.value === 'Cash on Delivery') {

                codDetails.style.display = 'block';

                submitButton.textContent = 'Place Order';

            }

        }

        paymentOptions.forEach(option => {

            option.addEventListener('change', updatePaymentDetails);

        });

        updatePaymentDetails();

    </script>

</body>
</html>

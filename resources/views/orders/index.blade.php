```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | BookBridge</title>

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

        .orders-container {
            width: 85%;
            max-width: 1100px;
            margin: 50px auto;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #8b4965;
            margin-bottom: 10px;
        }

        .page-description {
            color: #886b79;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .filter-section {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-section label {
            color: #8b4965;
            font-size: 13px;
            font-weight: 600;
        }

        .filter-select {
            padding: 11px 18px;
            border: 1px solid #efc6d7;
            border-radius: 25px;
            background: #fff;
            color: #8b4965;
            font-size: 13px;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            min-width: 170px;
        }

        .orders-card {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(139, 73, 101, 0.08);
            border: 1px solid #f5dce6;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid #f4dce5;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }

        .order-header h3 {
            font-family: 'Playfair Display', serif;
            color: #8b4965;
            font-size: 23px;
        }

        .order-status {
            padding: 7px 16px;
            border-radius: 20px;
            background: #fff0f5;
            color: #a34f73;
            font-size: 12px;
            font-weight: 600;
        }

        .order-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .detail-box {
            background: #fff8fa;
            padding: 15px;
            border-radius: 12px;
            overflow-wrap: anywhere;
        }

        .detail-box small {
            display: block;
            color: #a17c8d;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .detail-box strong {
            color: #604252;
            font-size: 14px;
        }

        .tracking-section {
            background: #fff8fa;
            padding: 22px;
            border-radius: 14px;
            margin-top: 15px;
        }

        .tracking-section h4 {
            color: #8b4965;
            margin-bottom: 25px;
            font-size: 16px;
        }

        .tracking-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            gap: 10px;
        }

        .tracking-steps::before {
            content: '';
            position: absolute;
            top: 17px;
            left: 10%;
            width: 80%;
            height: 3px;
            background: #ead4dd;
        }

        .tracking-step {
            text-align: center;
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .step-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #ead4dd;
            color: #8b4965;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .step-circle.completed {
            background: #d98eae;
            color: white;
        }

        .step-label {
            font-size: 11px;
            color: #a17c8d;
        }

        .step-label.active {
            color: #8b4965;
            font-weight: 700;
        }

        .cancelled-status {
            background: #ffe8e8;
            color: #b83232;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
        }

        .cancel-btn {
            background: #ffe1e1;
            color: #b83232;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            margin-top: 20px;
        }

        .cancel-btn:hover {
            background: #ffcaca;
        }

        .empty-orders {
            background: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 18px;
        }

        .empty-orders .icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty-orders h2 {
            font-family: 'Playfair Display', serif;
            color: #8b4965;
            margin-bottom: 10px;
        }

        .empty-orders p {
            color: #886b79;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .browse-btn {
            display: inline-block;
            background: #d98eae;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
        }

        .alert-success {
            background: #e8f8ed;
            color: #267642;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #ffe8e8;
            color: #b83232;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .no-filter-results {
            display: none;
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 18px;
            color: #886b79;
        }

        .no-filter-results h3 {
            font-family: 'Playfair Display', serif;
            color: #8b4965;
            margin-bottom: 8px;
        }

        @media (max-width: 600px) {
            .orders-container {
                width: 92%;
                margin: 30px auto;
            }

            .page-title {
                font-size: 29px;
            }

            .order-details {
                grid-template-columns: 1fr;
            }

            .orders-card {
                padding: 18px;
            }

            .tracking-section {
                padding: 15px 10px;
            }

            .step-label {
                font-size: 9px;
            }

            .step-circle {
                width: 30px;
                height: 30px;
                font-size: 11px;
            }

            .tracking-steps::before {
                top: 14px;
            }

            .filter-section {
                justify-content: flex-start;
            }

            .filter-select {
                width: 100%;
            }
        }
    </style>
</head>

<body>

@include('partials.navbar')

<div class="orders-container">

    <h1 class="page-title">My Orders 📚</h1>

    <p class="page-description">
        Keep track of your favourite books and their delivery status.
    </p>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($orders->count() > 0)

        <div class="filter-section">
            <label for="orderFilter">Filter Orders:</label>

            <select id="orderFilter" class="filter-select">
                <option value="all">📚 All Orders</option>
                <option value="Pending">🟠 Pending</option>
                <option value="Confirmed">🔵 Confirmed</option>
                <option value="Shipped">🟣 Shipped</option>
                <option value="Delivered">🟢 Delivered</option>
                <option value="Cancelled">🔴 Cancelled</option>
            </select>
        </div>

        @foreach($orders as $order)

            <div class="orders-card" data-status="{{ $order->status }}">

                <div class="order-header">
                    <h3>📖 {{ $order->book_title }}</h3>

                    <span class="order-status">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="order-details">

                    <div class="detail-box">
                        <small>Book Title</small>
                        <strong>{{ $order->book_title }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Author</small>
                        <strong>{{ $order->author ?? 'Not specified' }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Price</small>
                        <strong>Rs. {{ number_format((float) $order->price, 2) }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Order Date</small>
                        <strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Payment Method</small>
                        <strong>{{ $order->payment_method ?? 'Not specified' }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Payment Status</small>
                        <strong>{{ $order->payment_status ?? 'Pending' }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Customer Name</small>
                        <strong>{{ $order->customer_name ?? 'Not specified' }}</strong>
                    </div>

                    <div class="detail-box">
                        <small>Phone Number</small>
                        <strong>{{ $order->phone ?? 'Not specified' }}</strong>
                    </div>

                    <div class="detail-box" style="grid-column: 1 / -1;">
                        <small>Delivery Address</small>
                        <strong>{{ $order->delivery_address ?? 'Not specified' }}</strong>
                    </div>

                    @if($order->transaction_id)
                        <div class="detail-box">
                            <small>Transaction ID</small>
                            <strong>{{ $order->transaction_id }}</strong>
                        </div>
                    @endif

                    @if($order->esewa_reference_code)
                        <div class="detail-box">
                            <small>eSewa Reference Code</small>
                            <strong>{{ $order->esewa_reference_code }}</strong>
                        </div>
                    @endif

                </div>

                <div class="tracking-section">

                    <h4>📦 Order Tracking</h4>

                    @if($order->status == 'Cancelled')

                        <div class="cancelled-status">
                            ❌ This order has been cancelled.
                        </div>

                    @else

                        @php
                            $steps = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];
                            $currentStep = array_search($order->status, $steps);
                        @endphp

                        <div class="tracking-steps">

                            @foreach($steps as $index => $step)

                                <div class="tracking-step">

                                    <div class="step-circle {{ $currentStep !== false && $index <= $currentStep ? 'completed' : '' }}">
                                        @if($currentStep !== false && $index <= $currentStep)
                                            ✓
                                        @else
                                            {{ $index + 1 }}
                                        @endif
                                    </div>

                                    <div class="step-label {{ $currentStep === $index ? 'active' : '' }}">
                                        {{ $step }}
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @endif

                    @if($order->status == 'Pending')

                        <form action="{{ route('orders.cancel', $order->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to cancel this order?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit" class="cancel-btn">
                                Cancel Order
                            </button>

                        </form>

                    @endif

                </div>

            </div>

        @endforeach

        <div class="no-filter-results" id="noFilterResults">
            <div class="icon">🔍</div>
            <h3>No Orders Found</h3>
            <p>There are no orders with this status.</p>
        </div>

    @else

        <div class="empty-orders">
            <div class="icon">📖</div>
            <h2>No Orders Yet!</h2>
            <p>You haven't placed any orders yet. Discover your next favourite book.</p>
            <a href="{{ url('/browse') }}" class="browse-btn">Browse Books</a>
        </div>

    @endif

</div>

<script>
    const orderFilter = document.getElementById('orderFilter');

    if (orderFilter) {
        orderFilter.addEventListener('change', function () {

            const selectedStatus = this.value;
            const orderCards = document.querySelectorAll('.orders-card');

            let visibleOrders = 0;

            orderCards.forEach(function (card) {
                const orderStatus = card.dataset.status;

                if (selectedStatus === 'all' || orderStatus === selectedStatus) {
                    card.style.display = 'block';
                    visibleOrders++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('noFilterResults').style.display =
                visibleOrders === 0 ? 'block' : 'none';
        });
    }
</script>

</body>
</html>
```
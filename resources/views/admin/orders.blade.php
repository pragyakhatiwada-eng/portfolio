
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | BookBridge</title>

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

        a {
            text-decoration: none;
        }

        /* TOP HEADER */

        .topbar {
            background: #fbd5e4;
            padding: 17px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #efc0d3;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            font-size: 34px;
        }

        .brand h2 {
            color: #8d4965;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
        }

        .brand p {
            color: #a66b83;
            font-size: 10px;
            margin-top: 2px;
        }

        .admin-label {
            background: white;
            border: 1px solid #e9a9c4;
            color: #963e66;
            border-radius: 30px;
            padding: 9px 17px;
            font-size: 12px;
            font-weight: 600;
        }

        /* MAIN CONTENT */

        .content {
            padding: 32px 5%;
            max-width: 1700px;
            margin: auto;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .dashboard-header h1 {
            font-family: 'Playfair Display', serif;
            color: #8d4965;
            font-size: 34px;
        }

        .subtitle {
            color: #987786;
            font-size: 13px;
            margin-top: 7px;
        }

        .header-link {
            background: #d982a5;
            color: white;
            padding: 11px 19px;
            border-radius: 25px;
            font-size: 12px;
        }

        .header-link:hover {
            background: #bd6489;
        }

        /* MESSAGES */

        .success, .error {
            padding: 13px 17px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .success {
            background: #e5f7e9;
            color: #287a43;
        }

        .error {
            background: #ffe4e4;
            color: #a33;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 27px;
        }

        .stat-card {
            padding: 20px 17px;
            border-radius: 15px;
            border: 1px solid transparent;
            min-width: 0;
        }

        .stat-card p {
            font-size: 12px;
            margin-bottom: 9px;
        }

        .stat-card h2 {
            font-size: 25px;
            color: #57243e;
            overflow-wrap: anywhere;
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .pink-card {
            background: #fce0ed;
            border-color: #f4c2d7;
        }

        .orange-card {
            background: #ffeadf;
            border-color: #f6d0bd;
        }

        .purple-card {
            background: #f0e1f7;
            border-color: #e1c6ef;
        }

        .green-card {
            background: #e1f3e9;
            border-color: #c4e4d1;
        }

        .rose-card {
            background: #ffe0eb;
            border-color: #f4bfd3;
        }

        /* PANELS */

        .panel {
            background: white;
            border: 1px solid #f3dce6;
            border-radius: 17px;
            box-shadow: 0 4px 15px rgba(120,70,90,0.05);
            padding: 22px;
            margin-bottom: 22px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 19px;
        }

        .panel-heading h2 {
            color: #8d4965;
            font-family: 'Playfair Display', serif;
            font-size: 22px;
        }

        .order-count {
            color: #a34d70;
            background: #ffe4ed;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
        }

        /* SEARCH */

        .search-input {
            padding: 11px 15px;
            border: 1px solid #ead1dc;
            border-radius: 25px;
            outline: none;
            width: 290px;
            max-width: 100%;
            font-size: 11px;
        }

        .search-input:focus {
            border-color: #d982a5;
        }

        /* ORDERS TABLE */

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            min-width: 1150px;
            border-collapse: collapse;
            font-size: 11px;
        }

        thead {
            background: #fbd5e4;
        }

        th {
            color: #57243e;
            padding: 15px 12px;
            text-align: left;
            white-space: nowrap;
            font-weight: 600;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f3e5eb;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fff9fb;
        }

        .book-name {
            color: #573247;
            font-weight: 600;
        }

        .muted {
            color: #987786;
            font-size: 10px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pending {
            background: #fff0d9;
            color: #98651e;
        }

        .confirmed {
            background: #eee1fa;
            color: #75479a;
        }

        .shipped {
            background: #e0edff;
            color: #315f9b;
        }

        .delivered, .paid {
            background: #e0f5e7;
            color: #287a43;
        }

        .cancelled {
            background: #eee8ed;
            color: #655260;
        }

        .unpaid {
            background: #fff0d9;
            color: #98651e;
        }

        .failed {
            background: #ffe4e4;
            color: #a33;
        }

        .payment-info {
            min-width: 135px;
        }

        /* UPDATE FORMS */

        .update-forms {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 190px;
        }

        .update-forms form {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        select {
            width: 100%;
            min-width: 0;
            padding: 8px;
            border: 1px solid #e7b7c9;
            border-radius: 7px;
            background: white;
            color: #684958;
            font-size: 10px;
            outline: none;
        }

        button {
            background: #d982a5;
            color: white;
            border: none;
            padding: 9px 12px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 10px;
            white-space: nowrap;
        }

        button:hover {
            background: #bd6489;
        }

        .payment-note {
            color: #987786;
            font-size: 10px;
            line-height: 1.5;
            margin-top: 7px;
            max-width: 170px;
        }

        /* BOTTOM PANELS */

        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .quick-action {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px 10px;
            border-radius: 13px;
            font-size: 12px;
            font-weight: 600;
            min-height: 115px;
            transition: 0.2s;
        }

        .quick-action:hover {
            transform: translateY(-3px);
        }

        .quick-action span {
            font-size: 27px;
            margin-bottom: 9px;
        }

        .action-pink {
            background: #fce0ed;
            color: #963e66;
        }

        .action-purple {
            background: #f0e1f7;
            color: #75479a;
        }

        .action-green {
            background: #e1f3e9;
            color: #287a43;
        }

        .activity-item {
            border-left: 2px solid #e9a9c4;
            padding: 0 0 17px 15px;
            margin-left: 7px;
            position: relative;
            font-size: 11px;
            line-height: 1.6;
        }

        .activity-item:last-child {
            padding-bottom: 0;
        }

        .activity-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 3px;
            height: 10px;
            width: 10px;
            border-radius: 50%;
            background: #d982a5;
        }

        .activity-date {
            color: #987786;
            display: block;
            font-size: 10px;
            margin-top: 3px;
        }

        /* EMPTY STATE */

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #987786;
            font-size: 12px;
        }

        .empty h3 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 8px;
            color: #8d4965;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 20px;
            color: #a77b8e;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media(max-width: 1150px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .topbar {
                padding: 14px 5%;
            }

            .brand h2 {
                font-size: 21px;
            }

            .brand-icon {
                font-size: 28px;
            }

            .admin-label {
                font-size: 10px;
                padding: 8px 11px;
            }

            .content {
                padding: 22px 4%;
            }

            .dashboard-header h1 {
                font-size: 26px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 15px 12px;
            }

            .stat-card h2 {
                font-size: 20px;
            }

            .panel {
                padding: 15px;
            }

            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }

            .search-input {
                width: 100%;
            }

            .header-link {
                padding: 10px 15px;
            }
        }

        @media(max-width: 380px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- TOP HEADER -->

    <header class="topbar">

        <div class="brand">
            <div class="brand-icon">📖</div>

            <div>
                <h2>BookBridge</h2>
                <p>Read · Exchange · Grow</p>
            </div>
        </div>

        <span class="admin-label">👑 Admin Panel</span>

    </header>

    <!-- MAIN CONTENT -->

    <main class="content">

        <!-- DASHBOARD HEADER -->

        <div class="dashboard-header">

            <div>
                <h1>Admin Dashboard ♡</h1>

                <p class="subtitle">
                    Manage orders, payments and keep BookBridge running smoothly.
                </p>
            </div>

            <a href="{{ url('/') }}" class="header-link">
                View Website ↗
            </a>

        </div>

        <!-- MESSAGES -->

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- STATISTICS -->

        <div class="stats-grid">

            <div class="stat-card pink-card">
                <div class="stat-icon">🛍️</div>
                <p>Total Orders</p>
                <h2>{{ $totalOrders }}</h2>
            </div>

            <div class="stat-card orange-card">
                <div class="stat-icon">🕒</div>
                <p>Pending Orders</p>
                <h2>{{ $pendingOrders }}</h2>
            </div>

            <div class="stat-card purple-card">
                <div class="stat-icon">✔️</div>
                <p>Confirmed Orders</p>
                <h2>{{ $confirmedOrders }}</h2>
            </div>

            <div class="stat-card green-card">
                <div class="stat-icon">🚚</div>
                <p>Delivered Orders</p>
                <h2>{{ $deliveredOrders }}</h2>
            </div>

            <div class="stat-card rose-card">
                <div class="stat-icon">💰</div>
                <p>Total Order Value</p>
                <h2 style="font-size:20px;">
                    Rs. {{ number_format($totalOrderValue, 0) }}
                </h2>
            </div>

        </div>

        <!-- ALL ORDERS -->

        <section class="panel">

            <div class="panel-heading">

                <h2>📋 All Orders</h2>

                <input
                    type="text"
                    id="orderSearch"
                    class="search-input"
                    placeholder="Search customer, book or order ID..."
                >

                <span class="order-count">
                    {{ $orders->count() }} Orders
                </span>

            </div>

            @if($orders->count())

                <div class="table-wrapper">

                    <table id="ordersTable">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Book Details</th>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Price</th>
                                <th>Order Date</th>
                                <th>Order Status</th>
                                <th>Payment Details</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($orders as $order)

                                @php
                                    $deliveryClass = match($order->status) {
                                        'Pending' => 'pending',
                                        'Confirmed' => 'confirmed',
                                        'Shipped' => 'shipped',
                                        'Delivered' => 'delivered',
                                        'Cancelled' => 'cancelled',
                                        default => 'pending'
                                    };

                                    $paymentStatus = $order->payment_status ?? 'Pending';

                                    $paymentClass = match($paymentStatus) {
                                        'Paid' => 'paid',
                                        'Unpaid' => 'unpaid',
                                        'Failed' => 'failed',
                                        default => 'pending'
                                    };
                                @endphp

                                <tr class="order-row">

                                    <td>#{{ $order->id }}</td>

                                    <td>
                                        <div class="book-name">
                                            {{ $order->book_title }}
                                        </div>

                                        <div class="muted">
                                            {{ $order->author ?? 'Author unavailable' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $order->customer_name ?? ($order->user->name ?? 'N/A') }}

                                        <div class="muted">
                                            {{ $order->user->email ?? 'N/A' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $order->phone ?? 'Not provided' }}
                                    </td>

                                    <td>
                                        Rs. {{ number_format((float)$order->price, 0) }}
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        <span class="status {{ $deliveryClass }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>

                                    <td class="payment-info">

                                        <strong>
                                            {{ $order->payment_method ?? 'Not specified' }}
                                        </strong>

                                        <div style="margin-top:6px;">
                                            <span class="status {{ $paymentClass }}">
                                                {{ $paymentStatus }}
                                            </span>
                                        </div>

                                        <div class="muted">
                                            Transaction:
                                            {{ $order->transaction_id ?? 'N/A' }}
                                        </div>

                                    </td>

                                    <!-- COMBINED ORDER AND PAYMENT UPDATE -->

                                    <td>

                                        <div class="update-forms">

                                            <form
                                                action="{{ route('admin.orders.updateBoth', $order->id) }}"
                                                method="POST"
                                            >

                                                @csrf
                                                @method('PATCH')

                                                <!-- ORDER STATUS -->

                                                <select name="status" required>
                                                    <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>

                                                    <option value="Confirmed" {{ $order->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>

                                                    <option value="Shipped" {{ $order->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>

                                                    <option value="Delivered" {{ $order->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>

                                                    <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>

                                                <!-- PAYMENT STATUS -->

                                                <select name="payment_status" required>
                                                    <option value="Pending" {{ $paymentStatus == 'Pending' ? 'selected' : '' }}>Pending</option>

                                                    <option value="Unpaid" {{ $paymentStatus == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>

                                                    <option value="Paid" {{ $paymentStatus == 'Paid' ? 'selected' : '' }}>Paid</option>

                                                    <option value="Failed" {{ $paymentStatus == 'Failed' ? 'selected' : '' }}>Failed</option>
                                                </select>

                                                <!-- ONE UPDATE BUTTON -->

                                                <button type="submit">
                                                    Update
                                                </button>

                                            </form>

                                        </div>

                                        @if($order->payment_method === 'eSewa')
                                            <p class="payment-note">
                                                Verify the eSewa transaction before marking Paid.
                                            </p>
                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty">
                    <h3>No Orders Yet! 📚</h3>
                    Customer orders will appear here when someone places an order.
                </div>

            @endif

        </section>

        <!-- QUICK ACTIONS AND RECENT ORDERS -->

        <div class="bottom-grid">

            <section class="panel">

                <div class="panel-heading">
                    <h2>📊 Quick Actions</h2>
                </div>

                <div class="quick-actions">

                    <a href="{{ url('/admin/books/create') }}" class="quick-action action-pink">
                        <span>📖</span>
                        Add New Book
                    </a>

                    <a href="{{ url('/admin/books') }}" class="quick-action action-purple">
                        <span>📚</span>
                        Manage Books
                    </a>

                    <a href="{{ url('/exchange') }}" class="quick-action action-green">
                        <span>🔄</span>
                        View Exchanges
                    </a>

                </div>

            </section>

            <section class="panel">

                <div class="panel-heading">
                    <h2>🔔 Recent Orders</h2>
                </div>

                @forelse($orders->take(4) as $recentOrder)

                    <div class="activity-item">

                        <strong>Order #{{ $recentOrder->id }}</strong>
                        received for {{ $recentOrder->book_title }}.

                        <span class="activity-date">
                            {{ $recentOrder->created_at->format('d M Y, h:i A') }}
                            · {{ $recentOrder->status }}
                        </span>

                    </div>

                @empty

                    <div class="empty">
                        No recent orders to display.
                    </div>

                @endforelse

            </section>

        </div>

    </main>

    <footer class="footer">
        BookBridge Admin Panel · Read · Exchange · Grow ♡
    </footer>

    <!-- ORDER SEARCH -->

    <script>
        const searchInput = document.getElementById('orderSearch');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const searchValue = this.value.toLowerCase();

                document.querySelectorAll('.order-row').forEach(function (row) {
                    const rowText = row.innerText.toLowerCase();

                    row.style.display = rowText.includes(searchValue) ? '' : 'none';
                });
            });
        }
    </script>

</body>
</html>

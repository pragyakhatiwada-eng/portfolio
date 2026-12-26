
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
    .bb-navbar,
    .bb-navbar * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    .bb-navbar {
        width: 100%;
        padding: 18px 7%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        position: relative;
        z-index: 100;
    }

    .bb-navbar .bb-logo {
        font-size: 28px;
        font-weight: 700;
        color: #c75b7a;
        text-decoration: none;
    }

    .bb-navbar .bb-logo span {
        color: #6d4654;
    }

    .bb-navbar ul {
        list-style: none;
        display: flex;
        align-items: center;
        gap: 25px;
        margin: 0;
        padding: 0;
    }

    .bb-navbar ul li a {
        text-decoration: none;
        color: #4b3440;
        font-size: 14px;
        font-weight: 500;
        transition: 0.3s;
    }

    .bb-navbar ul li a:hover {
        color: #c75b7a;
    }

    .bb-navbar .bb-auth-link {
        border: 1px solid #d98aa1;
        padding: 9px 19px;
        border-radius: 25px;
    }

    .bb-navbar .bb-register-link {
        background: #c75b7a;
        color: white;
        padding: 10px 19px;
        border-radius: 25px;
    }

    .bb-navbar .bb-register-link:hover {
        background: #a94462;
        color: white;
    }

    .bb-account {
        position: relative;
    }

    .bb-account summary {
        list-style: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 9px;
        color: #4b3440;
        font-size: 14px;
        font-weight: 600;
    }

    .bb-account summary::-webkit-details-marker {
        display: none;
    }

    .bb-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #fce5ed;
        color: #a94462;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 700;
    }

    .bb-arrow {
        font-size: 12px;
        transition: 0.2s;
    }

    .bb-account[open] .bb-arrow {
        transform: rotate(180deg);
    }

    .bb-dropdown {
        position: absolute;
        top: 50px;
        right: 0;
        width: 240px;
        background: white;
        border: 1px solid #f0dce3;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        padding: 12px;
    }

    .bb-user-info {
        padding: 12px;
        border-bottom: 1px solid #f0dce3;
        margin-bottom: 8px;
        overflow-wrap: anywhere;
    }

    .bb-user-info strong {
        display: block;
        color: #6d4654;
        font-size: 14px;
    }

    .bb-user-info small {
        color: #947c86;
        font-size: 12px;
    }

    .bb-logout-btn {
        width: 100%;
        border: none;
        background: transparent;
        color: #c03955;
        padding: 11px 12px;
        text-align: left;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
    }

    .bb-logout-btn:hover {
        background: #fff0f3;
    }

    @media (max-width: 900px) {
        .bb-navbar {
            flex-direction: column;
            gap: 18px;
        }

        .bb-navbar ul {
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        .bb-dropdown {
            right: -10px;
        }
    }

    /* PAGE LOADER */
    #bb-page-loader {
        position: fixed;
        inset: 0;
        z-index: 999999;
        background: #fff7fa;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity .3s ease, visibility .3s ease;
    }

    #bb-page-loader.bb-loader-active {
        opacity: 1;
        visibility: visible;
    }

    .bb-loader-content {
        padding: 30px;
        font-family: 'Poppins', sans-serif;
    }

    .bb-loader-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        color: #c75b7a;
        margin: 15px 0 5px;
    }

    .bb-loader-content h2 span {
        color: #6d4654;
        font-family: 'Playfair Display', serif;
    }

    .bb-loader-content p {
        color: #806a73;
        font-size: 13px;
        margin-bottom: 22px;
    }

    /* OPEN BOOK */
    .bb-open-book {
        position: relative;
        width: 110px;
        height: 72px;
        margin: 0 auto 20px;
        display: flex;
        perspective: 600px;
        filter: drop-shadow(0 7px 8px rgba(190, 110, 145, .15));
    }

    .bb-book-left,
    .bb-book-right {
        position: relative;
        width: 50%;
        height: 72px;
        background: #f4bfd2;
        border: 2px solid #df91b0;
    }

    .bb-book-left {
        border-radius: 8px 2px 2px 8px;
        transform-origin: right center;
        animation: bbLeftPage 2s ease-in-out infinite;
    }

    .bb-book-right {
        border-radius: 2px 8px 8px 2px;
        transform-origin: left center;
        animation: bbRightPage 2s ease-in-out infinite;
    }

    .bb-book-left::after,
    .bb-book-right::after {
        content: "";
        position: absolute;
        top: 17px;
        width: 65%;
        height: 2px;
        background: rgba(255,255,255,.9);
        box-shadow:
            0 10px 0 rgba(255,255,255,.9),
            0 20px 0 rgba(255,255,255,.9),
            0 30px 0 rgba(255,255,255,.9);
    }

    .bb-book-left::after {
        right: 7px;
    }

    .bb-book-right::after {
        left: 7px;
    }

    .bb-book-spine {
        position: absolute;
        left: 53px;
        top: 0;
        width: 4px;
        height: 72px;
        background: #c66d94;
        border-radius: 3px;
        z-index: 3;
    }

    @keyframes bbLeftPage {
        0%, 100% {
            transform: rotateY(0deg);
        }
        50% {
            transform: rotateY(16deg);
        }
    }

    @keyframes bbRightPage {
        0%, 100% {
            transform: rotateY(0deg);
        }
        50% {
            transform: rotateY(-16deg);
        }
    }

    /* LOADING BAR */
    .bb-loader-bar {
        width: 170px;
        height: 4px;
        background: #f3d8e1;
        border-radius: 20px;
        overflow: hidden;
        margin: auto auto 13px;
    }

    .bb-loader-progress {
        width: 40%;
        height: 100%;
        background: #c75b7a;
        border-radius: 20px;
        animation: bbLoading 1.3s ease-in-out infinite;
    }

    .bb-loader-content small {
        color: #a57d8b;
        font-size: 11px;
    }

    @keyframes bbLoading {
        0% {
            transform: translateX(-110%);
        }
        100% {
            transform: translateX(280%);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .bb-book-left,
        .bb-book-right,
        .bb-loader-progress {
            animation: none;
        }
    }
</style>

<nav class="bb-navbar">

    <a href="{{ url('/') }}" class="bb-logo">
        Book<span>Bridge</span>
    </a>

    <ul>
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><a href="{{ url('/browse') }}">Browse</a></li>
        <li><a href="{{ url('/exchange') }}">Exchange</a></li>
        <li><a href="{{ url('/about') }}">About</a></li>

        @guest
            <li>
                <a href="{{ route('login') }}" class="bb-auth-link">Login</a>
            </li>
            <li>
                <a href="{{ route('register') }}" class="bb-register-link">Register</a>
            </li>
        @endguest

        @auth
            <li>
                <details class="bb-account">
                    <summary>
                        <span class="bb-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        {{ auth()->user()->name }}
                        <span class="bb-arrow">▼</span>
                    </summary>

                    <div class="bb-dropdown">
                        <div class="bb-user-info">
                            <strong>{{ auth()->user()->name }}</strong>
                            <small>{{ auth()->user()->email }}</small>
                        </div>

                        <a href="{{ url('/profile') }}" style="display:block; padding:12px; color:#6d4654; text-decoration:none; font-size:14px;">
                            👤 My Profile
                        </a>

                        <a href="{{ route('orders.index') }}" style="display:block; padding:12px; color:#6d4654; text-decoration:none; font-size:14px;">
                            📚 My Orders
                        </a>

                        <a href="{{ route('exchanges.my') }}" style="display:block; padding:12px; color:#6d4654; text-decoration:none; font-size:14px;">
                            🔄 My Exchanges
                        </a>

                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.orders') }}" style="display:block; padding:12px; color:#6d4654; text-decoration:none; font-size:14px;">
                                👑 Admin Dashboard
                            </a>

                            <a href="{{ route('admin.books') }}" style="display:block; padding:12px; color:#6d4654; text-decoration:none; font-size:14px;">
                                📖 Manage Books
                            </a>

                            <a href="{{ route('admin.exchanges') }}" style="display:block; padding:12px; color:#6d4654; text-decoration:none; font-size:14px;">
                                💗 Manage Exchanges
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bb-logout-btn">
                                ↪ Logout
                            </button>
                        </form>
                    </div>
                </details>
            </li>
        @endauth
    </ul>
</nav>

<!-- BOOKBRIDGE LOADING SCREEN -->
<div id="bb-page-loader">
    <div class="bb-loader-content">

        <div class="bb-open-book">
            <div class="bb-book-left"></div>
            <div class="bb-book-right"></div>
            <div class="bb-book-spine"></div>
        </div>

        <h2>Book<span>Bridge</span></h2>

        <p>Turning a new page...</p>

        <div class="bb-loader-bar">
            <div class="bb-loader-progress"></div>
        </div>

        <small>Just a little moment ♡</small>
    </div>
</div>

<script>
(function () {

    const loader = document.getElementById('bb-page-loader');

    if (!loader) return;

    // Show loader when navigating to another internal page
    document.addEventListener('click', function (event) {

        const link = event.target.closest('a[href]');

        if (!link) return;

        if (
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey ||
            event.metaKey ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }

        const destination = new URL(link.href, window.location.href);

        if (
            destination.origin !== window.location.origin ||
            destination.href === window.location.href ||
            link.getAttribute('href').startsWith('#')
        ) {
            return;
        }

        loader.classList.add('bb-loader-active');
    });

    // Show loader when submitting forms
    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (
            form.method.toLowerCase() === 'get' ||
            form.target === '_blank'
        ) {
            return;
        }

        loader.classList.add('bb-loader-active');
    });

    // Hide loader when returning through browser history
    window.addEventListener('pageshow', function () {
        loader.classList.remove('bb-loader-active');
    });

})();
</script>

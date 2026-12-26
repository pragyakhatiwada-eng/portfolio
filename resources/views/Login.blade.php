
<x-guest-layout>

    <style>
        .login-container {
            min-height: calc(100vh - 90px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-box {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 40px;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(120, 70, 90, 0.15);
        }

        .book-icon {
            text-align: center;
            font-size: 48px;
            margin-bottom: 10px;
        }

        .login-box h1 {
            text-align: center;
            color: #8b4964;
            margin-bottom: 8px;
            font-family: 'Playfair Display', Georgia, serif;
        }

        .welcome {
            text-align: center;
            color: #765b66;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .login-box label {
            display: block;
            margin-bottom: 8px;
            color: #5c3b49;
            font-weight: 600;
        }

        .login-box input[type="email"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #e5b8c9;
            border-radius: 10px;
            background: #fffafa;
            outline: none;
            font-size: 15px;
        }

        .login-box input:focus {
            border-color: #c97897;
            box-shadow: 0 0 5px rgba(201, 120, 151, 0.2);
        }

        .password-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .password-row label {
            margin-bottom: 0;
        }

        .forgot {
            font-size: 13px;
            color: #b45f7e;
            text-decoration: none;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 5px 0 20px;
            color: #765b66;
            font-size: 14px;
        }

        .remember-row input {
            accent-color: #c97897;
        }

        .remember-row label {
            margin: 0;
            font-weight: normal;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #c97897;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #a95777;
        }

        .error-message {
            color: #c0395b;
            font-size: 13px;
            margin-top: 6px;
        }

        .session-message {
            background: #fce5ed;
            color: #8b4964;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 25px 0;
            color: #aa8995;
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #ead0da;
        }

        .register-text {
            text-align: center;
            color: #765b66;
        }

        .register-text a {
            color: #b45f7e;
            font-weight: bold;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 30px 25px;
            }
        }
    </style>

    <div class="login-container">

        <div class="login-box">

            <div class="book-icon">📖</div>

            <h1>Welcome Back!</h1>

            <p class="welcome">
                Login to continue your BookBridge journey.
            </p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="session-message">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Password -->
                <div class="form-group">

                    <div class="password-row">

                        <label for="password">Password</label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot">
                                Forgot Password?
                            </a>
                        @endif

                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>

                <!-- Remember Me -->
                <div class="remember-row">

                    <input
                        type="checkbox"
                        id="remember_me"
                        name="remember"
                    >

                    <label for="remember_me">
                        Remember me
                    </label>

                </div>

                <!-- Login Button -->
                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>

            <div class="divider">OR</div>

            <!-- Register -->
            <p class="register-text">

                Don't have an account?

                <a href="{{ route('register') }}">
                    Create an account
                </a>

            </p>

        </div>

    </div>

</x-guest-layout>

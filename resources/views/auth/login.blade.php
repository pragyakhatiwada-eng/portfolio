
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | BookBridge</title>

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
            color: #3d2630;
        }

        .login-container {
            min-height: 75vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.07);
            border: 1px solid #f0dce3;
        }

        .login-card h1 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-card .subtitle {
            text-align: center;
            color: #806a73;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .login-card label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .login-card input[type="email"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #efd5de;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
        }

        .login-card input:focus {
            border-color: #c75b7a;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #806a73;
        }

        .remember label {
            margin: 0;
        }

        .login-btn {
            width: 100%;
            background: #c75b7a;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 22px;
        }

        .login-btn:hover {
            background: #a94462;
        }

        .error {
            color: #c03955;
            font-size: 12px;
            margin-top: 5px;
        }

        .register-text {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #806a73;
        }

        .register-text a {
            color: #c75b7a;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot {
            text-align: right;
            font-size: 12px;
            margin-top: 10px;
        }

        .forgot a {
            color: #c75b7a;
            text-decoration: none;
        }

        footer {
            background: #3d2630;
            color: white;
            text-align: center;
            padding: 25px;
        }

        footer p {
            color: #d9c5cc;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            .login-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <section class="login-container">
        <div class="login-card">

            <h1>Welcome Back</h1>

            <p class="subtitle">
                Log in to continue your BookBridge journey.
            </p>

            @if (session('status'))
                <p class="error">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="remember">
                    <input id="remember" type="checkbox" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                @if (Route::has('password.request'))
                    <div class="forgot">
                        <a href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                    </div>
                @endif

                <button type="submit" class="login-btn">
                    Log In
                </button>
            </form>

            <div class="register-text">
                Don't have an account?
                <a href="{{ route('register') }}">Create an account</a>
            </div>

        </div>
    </section>

    <footer>
        <p>© {{ date('Y') }} BookBridge. All rights reserved.</p>
        <p>Exchange. Discover. Read.</p>
    </footer>

</body>
</html>

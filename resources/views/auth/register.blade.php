
<x-guest-layout>

    <style>
        .register-form label {
            color: #5c3b49;
            font-weight: 600;
        }

        .register-form input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5b8c9;
            border-radius: 10px;
            background: #fffafa;
            outline: none;
            font-size: 15px;
        }

        .register-form input:focus {
            border-color: #c97897;
            box-shadow: 0 0 5px rgba(201, 120, 151, 0.2);
        }

        .register-form .field {
            margin-top: 18px;
        }

        .register-form .field:first-child {
            margin-top: 0;
        }

        .register-form .message {
            font-size: 13px;
            margin-top: 7px;
        }

        .register-form .success {
            color: green;
        }

        .register-form .error {
            color: red;
        }

        .register-form button {
            background: #c97897;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-form button:hover {
            background: #a95777;
        }

        .register-form .bottom-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .register-form a {
            color: #b45f7e;
            text-decoration: none;
            font-size: 14px;
        }
    </style>

    <div class="register-form">

        <div style="text-align:center; margin-bottom:25px;">
            <div style="font-size:45px;">📚</div>

            <h2 style="font-size:27px; color:#8b4964; font-weight:bold;">
                Create Your Account
            </h2>

            <p style="color:#765b66; font-size:14px;">
                Join BookBridge and discover new stories.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Name -->
            <div class="field">
                <label for="name">Name</label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your name"
                    required
                    autofocus
                    autocomplete="name"
                >

                <x-input-error :messages="$errors->get('name')" />
            </div>

            <!-- Email -->
            <div class="field">
                <label for="email">Email Address</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autocomplete="username"
                >

                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="field">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Create a password"
                    required
                    autocomplete="new-password"
                >

                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Confirm Password -->
            <div class="field">
                <label for="password_confirmation">Confirm Password</label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    required
                    autocomplete="new-password"
                >

                <p id="passwordMessage" class="message"></p>

                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>

            <!-- Buttons -->
            <div class="bottom-links">

                <a href="{{ route('login') }}">
                    Already registered? Login
                </a>

                <button type="submit" id="registerButton">
                    Register
                </button>

            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('password_confirmation');
            const message = document.getElementById('passwordMessage');
            const form = document.getElementById('registerForm');

            function checkPassword() {

                if (confirmPassword.value === '') {
                    message.textContent = '';
                    message.className = 'message';
                    return false;
                }

                if (password.value === confirmPassword.value) {
                    message.textContent = '✓ Passwords match!';
                    message.className = 'message success';
                    return true;
                } else {
                    message.textContent = '✗ Passwords do not match!';
                    message.className = 'message error';
                    return false;
                }
            }

            password.addEventListener('input', checkPassword);
            confirmPassword.addEventListener('input', checkPassword);

            form.addEventListener('submit', function (event) {

                if (password.value !== confirmPassword.value) {
                    event.preventDefault();
                    checkPassword();
                    confirmPassword.focus();
                }

            });

        });
    </script>

</x-guest-layout>

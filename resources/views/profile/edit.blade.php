
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - BookBridge</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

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

        .profile-container {
            width: 90%;
            max-width: 1100px;
            margin: 45px auto;
        }

        .profile-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .profile-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: #8b4964;
            margin-bottom: 8px;
        }

        .profile-heading p {
            color: #765b66;
        }

        .profile-banner {
            background: linear-gradient(135deg, #f7c9d9, #fce5ed);
            padding: 30px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 75px;
            height: 75px;
            background: white;
            color: #c75b7a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 700;
        }

        .profile-banner h2 {
            color: #754358;
            font-size: 23px;
        }

        .profile-banner p {
            color: #765b66;
            font-size: 14px;
        }

        .profile-section {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(120, 70, 90, 0.08);
            margin-bottom: 25px;
        }

        .profile-section h2 {
            color: #9b5270;
            font-size: 21px;
            margin-bottom: 10px;
        }

        .profile-section p {
            color: #947c86;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .profile-section form {
            max-width: 650px;
        }

        .profile-section input {
            width: 100%;
            padding: 13px;
            border: 1px solid #e5b8c9;
            border-radius: 10px;
            background: #fffafa;
            font-size: 14px;
            margin-top: 7px;
            margin-bottom: 15px;
            outline: none;
        }

        .profile-section input:focus {
            border-color: #c97897;
        }

        .profile-section label {
            color: #5c3b49;
            font-size: 14px;
            font-weight: 600;
        }

        .pink-btn {
            background: #c75b7a;
            color: white;
            border: none;
            padding: 11px 23px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .pink-btn:hover {
            background: #a94462;
        }

        .delete-section {
            border: 1px solid #f1d0d9;
        }

        .delete-btn {
            background: #b9445b;
            color: white;
            border: none;
            padding: 11px 23px;
            border-radius: 25px;
            cursor: pointer;
        }

        .status-message {
            color: #39845a;
            font-size: 13px;
            margin-top: 12px;
        }

        footer {
            background: #f7c9d9;
            padding: 20px;
            text-align: center;
            color: #5c3b49;
            margin-top: 60px;
        }

        @media(max-width: 600px) {
            .profile-heading h1 {
                font-size: 30px;
            }

            .profile-section {
                padding: 20px;
            }

            .profile-banner {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    @include('partials.navbar')

    <div class="profile-container">

        <div class="profile-heading">
            <h1>My Account 🌸</h1>
            <p>Manage your personal information and account settings.</p>
        </div>

        <div class="profile-banner">

            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <h2>{{ auth()->user()->name }}</h2>
                <p>{{ auth()->user()->email }}</p>
                <p>Welcome to your BookBridge account!</p>
            </div>

        </div>

        <div class="profile-section">

            <h2>Personal Information</h2>
            <p>Update your name and email address.</p>

            @include('profile.partials.update-profile-information-form')

        </div>

        <div class="profile-section">

            <h2>Change Password 🔐</h2>
            <p>Keep your account secure with a strong password.</p>

            @include('profile.partials.update-password-form')

        </div>

        <div class="profile-section delete-section">

            <h2>Delete Account</h2>
            <p>Permanently delete your BookBridge account and its data.</p>

            @include('profile.partials.delete-user-form')

        </div>

    </div>

    <footer>
        © {{ date('Y') }} BookBridge | Connect • Exchange • Read
    </footer>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to eSewa | BookBridge</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff5f8;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 45px 30px;
            border-radius: 20px;
            text-align: center;
            max-width: 430px;
            width: 100%;
            box-shadow: 0 8px 30px rgba(0,0,0,0.07);
        }

        h2 {
            color: #d65b83;
            margin-bottom: 15px;
        }

        p {
            color: #666;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        button {
            background: #60b84d;
            color: white;
            border: none;
            padding: 13px 30px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
        }

        button:hover {
            background: #4b9e3b;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Redirecting to eSewa 💚</h2>

        <p>
            Please wait while we connect you to the secure
            eSewa Sandbox payment page.
        </p>

        <form id="esewaForm" method="POST" action="{{ $formUrl }}">

            @foreach ($paymentData as $key => $value)
                <input
                    type="hidden"
                    name="{{ $key }}"
                    value="{{ $value }}"
                >
            @endforeach

            <button type="submit">
                Continue to eSewa
            </button>

        </form>

    </div>

    <script>
        document.getElementById('esewaForm').submit();
    </script>

</body>
</html>

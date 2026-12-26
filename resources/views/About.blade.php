
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About BookBridge</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #4a3540;
        }

        /* Main */
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
        }

        .hero {
            text-align: center;
            margin-bottom: 45px;
        }

        .hero h1 {
            font-size: 42px;
            color: #8b4964;
            margin-bottom: 15px;
        }

        .hero p {
            max-width: 700px;
            margin: auto;
            line-height: 1.7;
            color: #765b66;
            font-size: 17px;
        }

        /* About Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 45px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 7px 22px rgba(120, 70, 90, 0.1);
        }

        .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #9b5270;
            margin-bottom: 12px;
        }

        .card p {
            color: #765b66;
            line-height: 1.6;
        }

        /* How it works */
        .how {
            background: #f9dce7;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
        }

        .how h2 {
            color: #8b4964;
            margin-bottom: 25px;
            font-size: 30px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step {
            background: white;
            padding: 25px;
            border-radius: 15px;
        }

        .step-number {
            width: 40px;
            height: 40px;
            line-height: 40px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background: #c97897;
            color: white;
            font-weight: bold;
        }

        .step h3 {
            color: #8b4964;
            margin-bottom: 8px;
        }

        .step p {
            color: #765b66;
            line-height: 1.5;
        }

        /* Mission */
        .mission {
            margin-top: 45px;
            background: white;
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 7px 22px rgba(120, 70, 90, 0.1);
        }

        .mission h2 {
            color: #8b4964;
            margin-bottom: 15px;
        }

        .mission p {
            max-width: 750px;
            margin: auto;
            line-height: 1.7;
            color: #765b66;
        }

        /* Footer */
        footer {
            margin-top: 60px;
            background: #f7c9d9;
            text-align: center;
            padding: 20px;
            color: #5c3b49;
        }

        /* Responsive */
        @media (max-width: 750px) {
            .cards,
            .steps {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 34px;
            }

            .how {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    {{-- Shared Navbar --}}
    @include('partials.navbar')

    <!-- Main Content -->
    <div class="container">

        <!-- Introduction -->
        <section class="hero">

            <h1>About BookBridge 📖</h1>

            <p>
                BookBridge is a second-hand book platform designed to connect
                readers and help them discover new books. Readers can explore
                affordable pre-loved books, purchase their favourite reads,
                and exchange books with other readers.
            </p>

        </section>

        <!-- Three Cards -->
        <section class="cards">

            <div class="card">
                <div class="icon">📚</div>
                <h2>Discover</h2>

                <p>
                    Explore a collection of Nepali, Hindi and English books
                    and discover your next favourite read.
                </p>
            </div>

            <div class="card">
                <div class="icon">🔄</div>
                <h2>Exchange</h2>

                <p>
                    Exchange books you have already read with books
                    that you would love to read next.
                </p>
            </div>

            <div class="card">
                <div class="icon">🤝</div>
                <h2>Connect</h2>

                <p>
                    Connect with fellow readers and build a community
                    around the love of books and reading.
                </p>
            </div>

        </section>

        <!-- How It Works -->
        <section class="how">

            <h2>How BookBridge Works</h2>

            <div class="steps">

                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Browse</h3>

                    <p>
                        Search and explore second-hand books available
                        on BookBridge.
                    </p>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Choose</h3>

                    <p>
                        Find a book you want to buy or exchange
                        and check its details.
                    </p>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Connect</h3>

                    <p>
                        Contact BookBridge or connect with another reader
                        through WhatsApp.
                    </p>
                </div>

            </div>

        </section>

        <!-- Mission -->
        <section class="mission">

            <h2>Our Mission 🌸</h2>

            <p>
                Our mission is to make reading more accessible and
                encourage people to give their unused books a new life.
                BookBridge aims to create a simple and friendly space
                where readers can discover, buy and exchange books.
            </p>

        </section>

    </div>

    <!-- Footer -->
    <footer>
        © 2026 BookBridge | Connect • Exchange • Read
    </footer>

</body>
</html>

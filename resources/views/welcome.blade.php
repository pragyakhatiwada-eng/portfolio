
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookBridge | Exchange. Discover. Read.</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #fff7fa;
            color: #3d2630;
        }

        /* HERO */
        .hero {
            min-height: 650px;
            padding: 70px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            background: linear-gradient(135deg, #fff7fa, #fce5ed);
        }

        .hero-content {
            max-width: 580px;
        }

        .small-title {
            color: #c75b7a;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 62px;
            line-height: 1.1;
            margin-bottom: 22px;
            color: #3d2630;
        }

        .hero h1 span {
            color: #c75b7a;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #725c65;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .primary-btn {
            display: inline-block;
            text-decoration: none;
            background: #c75b7a;
            color: white;
            padding: 15px 28px;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .primary-btn:hover {
            background: #a94462;
            transform: translateY(-2px);
        }

        .secondary-btn {
            display: inline-block;
            text-decoration: none;
            border: 1px solid #c75b7a;
            color: #c75b7a;
            padding: 15px 28px;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .secondary-btn:hover {
            background: #c75b7a;
            color: white;
        }

        /* BOOK IMAGE AREA */
        .hero-image {
            width: 440px;
            height: 480px;
            background: #f4c8d5;
            border-radius: 50% 50% 10% 10%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
        }

        .book-stack {
            position: relative;
            width: 280px;
            height: 300px;
        }

        .book {
            position: absolute;
            width: 230px;
            height: 65px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Georgia, serif;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .book1 {
            background: #d97996;
            color: white;
            transform: rotate(-8deg);
            top: 60px;
            left: 20px;
        }

        .book2 {
            background: #ffffff;
            color: #7d4b5b;
            transform: rotate(6deg);
            top: 120px;
            left: 35px;
        }

        .book3 {
            background: #b85b78;
            color: white;
            transform: rotate(-3deg);
            top: 180px;
            left: 10px;
        }

        /* HOW IT WORKS */
        .section {
            padding: 80px 7%;
            text-align: center;
            background: white;
        }

        .section h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: #806a73;
            margin-bottom: 50px;
        }

        .steps {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .step {
            width: 280px;
            padding: 30px 25px;
            background: #fff7fa;
            border-radius: 18px;
            border: 1px solid #f4dce4;
            transition: 0.3s;
        }

        .step:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(199, 91, 122, 0.12);
        }

        .step-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .step h3 {
            margin-bottom: 10px;
            color: #c75b7a;
        }

        .step p {
            color: #765f68;
            line-height: 1.6;
        }

        /* CTA */
        .cta {
            margin: 70px 7%;
            padding: 65px 30px;
            text-align: center;
            border-radius: 25px;
            background: #f4c8d5;
        }

        .cta h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 40px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #684d58;
            margin-bottom: 25px;
        }

        /* FOOTER */
        footer {
            background: #3d2630;
            color: white;
            text-align: center;
            padding: 30px;
        }

        footer h3 {
            font-family: 'Playfair Display', Georgia, serif;
            margin-bottom: 8px;
        }

        footer p {
            color: #d9c5cc;
            font-size: 14px;
            margin-top: 5px;
        }

        /* MOBILE */
        @media (max-width: 900px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding-top: 50px;
            }

            .hero h1 {
                font-size: 45px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image {
                width: 330px;
                height: 380px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding-left: 5%;
                padding-right: 5%;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero p {
                font-size: 15px;
            }

            .hero-image {
                width: 290px;
                height: 340px;
            }

            .book {
                width: 200px;
            }

            .section h2 {
                font-size: 30px;
            }

            .cta {
                margin: 40px 5%;
                padding: 45px 20px;
            }

            .cta h2 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <!-- SHARED NAVIGATION BAR -->
    @include('partials.navbar')

    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">

            <div class="small-title">
                WELCOME TO BOOKBRIDGE
            </div>

            <h1>
                Give Books a <span>New Story.</span>
            </h1>

            <p>
                Discover your next favorite book, buy affordable
                second-hand novels, exchange stories with fellow
                readers, and give the books you love a chance
                to be loved again.
            </p>

            <div class="hero-buttons">

                <a href="{{ url('/browse') }}" class="primary-btn">
                    Browse Books
                </a>

                <a href="{{ url('/exchange') }}" class="secondary-btn">
                    Exchange a Book
                </a>

            </div>

        </div>

        <!-- BOOK DESIGN -->
        <div class="hero-image">

            <div class="book-stack">
                <div class="book book1">BOOKS</div>
                <div class="book book2">STORIES</div>
                <div class="book book3">BOOKBRIDGE</div>
            </div>

        </div>

    </section>

    <!-- HOW IT WORKS -->
    <section class="section" id="how-it-works">

        <h2>How BookBridge Works</h2>

        <p class="section-subtitle">
            Three simple steps to discover and exchange books.
        </p>

        <div class="steps">

            <div class="step">
                <div class="step-icon">📖</div>

                <h3>Discover Books</h3>

                <p>
                    Explore our collection of affordable
                    second-hand books and novels.
                </p>
            </div>

            <div class="step">
                <div class="step-icon">🤝</div>

                <h3>Exchange Books</h3>

                <p>
                    Request a book exchange and connect
                    with fellow readers through WhatsApp.
                </p>
            </div>

            <div class="step">
                <div class="step-icon">💌</div>

                <h3>Read & Share</h3>

                <p>
                    Give pre-loved books a new home
                    and discover wonderful stories.
                </p>
            </div>

        </div>

    </section>

    <!-- CALL TO ACTION -->
    <section class="cta">

        <h2>Ready to Discover Your Next Story?</h2>

        <p>
            Explore affordable second-hand books
            and find your next favorite read.
        </p>

        <a href="{{ url('/browse') }}" class="primary-btn">
            Explore Books
        </a>

    </section>

    <!-- FOOTER -->
    <footer>

        <h3>BookBridge</h3>

        <p>Exchange. Discover. Read.</p>

        <p>© {{ date('Y') }} BookBridge. All rights reserved.</p>

    </footer>

</body>
</html>

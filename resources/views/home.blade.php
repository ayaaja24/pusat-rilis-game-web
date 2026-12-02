<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Rilis Game</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #F9DCEB;
            color: #51404A;
        }

        /* NAVBAR */
        .navbar {
            background: #F8D5E7;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #D99ABF;
        }

        .logo {
            color: #AD3978;
            font-size: 22px;
            font-weight: bold;
        }

        .nav-menu {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: #AD3978;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-menu a:hover {
            color: #D94C91;
        }

        .login-button {
            background: #D94C91;
            color: white !important;
            padding: 10px 20px;
            border-radius: 8px;
        }

        /* HERO */
        .hero {
            padding: 65px 7% 35px;
            text-align: center;
        }

        .hero h1 {
            color: #AD3978;
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #77717A;
            font-size: 16px;
            line-height: 1.7;
            max-width: 650px;
            margin: auto;
        }

        .hero-button {
            display: inline-block;
            margin-top: 25px;
            background: #D94C91;
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: bold;
        }

        .hero-button:hover {
            background: #AD3978;
        }

        /* GAME IMAGE */
        .game-banner {
            max-width: 1100px;
            height: 300px;
            margin: 35px auto;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(
                to bottom,
                #8ED8F5 0%,
                #D8F3FF 55%,
                #7FCB89 56%,
                #348B55 100%
            );
            border: 3px solid white;
        }

        .sun {
            width: 75px;
            height: 75px;
            background: #FFE89A;
            border-radius: 50%;
            position: absolute;
            top: 35px;
            right: 100px;
        }

        .mountain {
            position: absolute;
            bottom: 70px;
            width: 0;
            height: 0;
            border-left: 180px solid transparent;
            border-right: 180px solid transparent;
            border-bottom: 220px solid #69AFC8;
        }

        .mountain.one {
            left: 10%;
        }

        .mountain.two {
            left: 38%;
            border-bottom-color: #4F91B5;
            border-bottom-width: 260px;
        }

        .mountain.three {
            right: 5%;
            border-bottom-color: #82C5D9;
            border-bottom-width: 190px;
        }

        .snow {
            position: absolute;
            bottom: 0;
            left: -90px;
            width: 0;
            height: 0;
            border-left: 90px solid transparent;
            border-right: 90px solid transparent;
            border-bottom: 105px solid #FFFFFF;
        }

        .trees {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 95px;
            background: repeating-linear-gradient(
                90deg,
                #1C6845 0px,
                #1C6845 22px,
                #287C4D 22px,
                #287C4D 45px,
                transparent 45px,
                transparent 60px
            );
            clip-path: polygon(
                0 100%, 0 35%, 5% 75%, 10% 15%, 15% 80%,
                20% 30%, 25% 85%, 30% 20%, 35% 90%, 40% 30%,
                45% 85%, 50% 10%, 55% 80%, 60% 25%, 65% 90%,
                70% 30%, 75% 85%, 80% 20%, 85% 80%, 90% 35%,
                95% 85%, 100% 25%, 100% 100%
            );
        }

        /* GAME FEATURE */
        .featured {
            padding: 30px 7% 70px;
        }

        .section-title {
            text-align: center;
            font-size: 30px;
            color: #AD3978;
            margin-bottom: 10px;
        }

        .section-subtitle {
            text-align: center;
            color: #77717A;
            margin-bottom: 35px;
        }

        .game-card {
            max-width: 850px;
            margin: auto;
            background: white;
            border: 1px solid #D99ABF;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 5px 18px rgba(173, 57, 120, 0.10);
        }

        .card-image {
            width: 50%;
            min-height: 270px;
            background: linear-gradient(
                to bottom,
                #A9E3F7,
                #DFF6FF 50%,
                #82CB94 51%,
                #3E9358
            );
            position: relative;
            overflow: hidden;
        }

        .card-image .mountain {
            bottom: 40px;
            border-bottom-width: 190px;
        }

        .card-image .mountain.one {
            left: -20px;
        }

        .card-image .mountain.two {
            left: 100px;
            border-bottom-color: #397FA4;
        }

        .card-image .trees {
            height: 80px;
        }

        .card-content {
            width: 50%;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .game-category {
            display: inline-block;
            background: #FCE5F1;
            color: #AD3978;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            width: fit-content;
        }

        .card-content h3 {
            color: #AD3978;
            font-size: 25px;
            margin: 15px 0;
        }

        .card-content p {
            font-size: 14px;
            line-height: 1.7;
            color: #77717A;
        }

        .detail-button {
            display: inline-block;
            margin-top: 20px;
            text-align: center;
            background: #D94C91;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .detail-button:hover {
            background: #AD3978;
        }

        /* FOOTER */
        footer {
            background: #F8D5E7;
            color: #AD3978;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        /* RESPONSIVE HP */
        @media (max-width: 700px) {

            .navbar {
                padding: 16px 5%;
            }

            .logo {
                font-size: 16px;
            }

            .nav-menu {
                gap: 12px;
            }

            .nav-menu a {
                font-size: 11px;
            }

            .login-button {
                padding: 8px 10px;
            }

            .hero {
                padding: 45px 5% 20px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .hero p {
                font-size: 14px;
            }

            .game-banner {
                height: 200px;
                margin: 25px 5%;
            }

            .mountain {
                border-left-width: 100px;
                border-right-width: 100px;
                border-bottom-width: 140px;
            }

            .mountain.two {
                border-bottom-width: 180px;
            }

            .featured {
                padding: 25px 5% 45px;
            }

            .section-title {
                font-size: 24px;
            }

            .game-card {
                flex-direction: column;
            }

            .card-image {
                width: 100%;
                min-height: 190px;
            }

            .card-content {
                width: 100%;
                padding: 22px;
            }

            .card-content h3 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">🎮 PUSAT RILIS GAME</div>

        <div class="nav-menu">
            <a href="/">HOME</a>
            <a href="/katalog">KATALOG</a>
            <a href="/login" class="login-button">LOGIN</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <h1>Discover Your Next Game</h1>

        <p>
            Temukan berbagai game menarik karya developer kami.
            Jelajahi game favoritmu dan nikmati petualangan baru!
        </p>

        <a href="/katalog" class="hero-button">
            Jelajahi Game
        </a>
    </section>

    <!-- BANNER -->
    <div class="game-banner">
        <div class="sun"></div>

        <div class="mountain one">
            <div class="snow"></div>
        </div>

        <div class="mountain two">
            <div class="snow"></div>
        </div>

        <div class="mountain three"></div>

        <div class="trees"></div>
    </div>

    <!-- GAME UNGGULAN -->
    <section class="featured" id="katalog">

        <h2 class="section-title">Game Unggulan</h2>

        <p class="section-subtitle">
            Game pilihan yang bisa kamu mainkan.
        </p>

        <div class="game-card">

            <div class="card-image">
                <div class="mountain one"></div>
                <div class="mountain two"></div>
                <div class="trees"></div>
            </div>

            <div class="card-content">

                <span class="game-category">Adventure</span>

                <h3>Nature Spirit</h3>

                <p>
                    Nature Spirit adalah game petualangan yang mengajak
                    pemain menjelajahi alam, menemukan hal baru, dan
                    menikmati perjalanan dalam dunia permainan.
                </p>

                <a href="/detail" class="detail-button">
                    Lihat Detail Game
                </a>

            </div>
        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 Pusat Rilis Game. Semua Hak Dilindungi.
    </footer>

</body>
</html>
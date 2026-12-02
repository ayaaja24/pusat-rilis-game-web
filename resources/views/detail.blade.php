
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nature Spirit</title>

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

        nav {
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

        nav a {
            text-decoration: none;
            color: #AD3978;
            font-weight: bold;
        }

        .container {
            max-width: 1000px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .banner {
            height: 300px;
            border-radius: 20px;
            background: linear-gradient(
                to bottom,
                #8ED8F5 0%,
                #D8F3FF 55%,
                #7FCB89 56%,
                #348B55 100%
            );
            position: relative;
            overflow: hidden;
            border: 3px solid white;
        }

        .sun {
            width: 70px;
            height: 70px;
            background: #FFE89A;
            border-radius: 50%;
            position: absolute;
            right: 100px;
            top: 35px;
        }

        .mountain {
            position: absolute;
            bottom: 40px;
            width: 0;
            height: 0;
            border-left: 180px solid transparent;
            border-right: 180px solid transparent;
            border-bottom: 220px solid #69AFC8;
        }

        .one {
            left: 5%;
        }

        .two {
            left: 38%;
            border-bottom-color: #4F91B5;
            border-bottom-width: 260px;
        }

        .three {
            right: 5%;
            border-bottom-color: #82C5D9;
            border-bottom-width: 190px;
        }

        .trees {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 90px;
            background: #246D47;
            clip-path: polygon(
                0 100%, 0 35%, 5% 75%, 10% 15%,
                15% 80%, 20% 30%, 25% 85%, 30% 20%,
                35% 90%, 40% 30%, 45% 85%, 50% 10%,
                55% 80%, 60% 25%, 65% 90%, 70% 30%,
                75% 85%, 80% 20%, 85% 80%, 90% 35%,
                95% 85%, 100% 25%, 100% 100%
            );
        }

        .content {
            background: white;
            padding: 35px;
            border-radius: 18px;
            margin-top: 25px;
            border: 1px solid #D99ABF;
        }

        .category {
            display: inline-block;
            background: #FCE5F1;
            color: #AD3978;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        h1 {
            color: #AD3978;
            margin: 18px 0;
            font-size: 32px;
        }

        .description {
            color: #77717A;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .info-box {
            background: #FFF2F8;
            padding: 18px;
            border-radius: 12px;
        }

        .info-box h3 {
            color: #AD3978;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .info-box p {
            color: #77717A;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            background: #D94C91;
            color: white;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        footer {
            background: #F8D5E7;
            color: #AD3978;
            text-align: center;
            padding: 22px;
            margin-top: 40px;
        }

        @media(max-width: 600px) {
            .banner {
                height: 210px;
            }

            .content {
                padding: 22px;
            }

            h1 {
                font-size: 26px;
            }

            .info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">🎮 PUSAT RILIS GAME</div>
        <a href="/katalog">KEMBALI KE KATALOG</a>
    </nav>

    <div class="container">

        <div class="banner">
            <div class="sun"></div>
            <div class="mountain one"></div>
            <div class="mountain two"></div>
            <div class="mountain three"></div>
            <div class="trees"></div>
        </div>

        <div class="content">

            <span class="category">Adventure</span>

            <h1>Nature Spirit</h1>

            <p class="description">
                Nature Spirit merupakan game petualangan yang mengajak
                pemain menjelajahi alam, menemukan berbagai hal baru,
                dan menikmati perjalanan dalam dunia permainan.
                Pemain dapat merasakan suasana alam dan petualangan
                yang menarik.
            </p>

            <div class="info">

                <div class="info-box">
                    <h3>Nama Game</h3>
                    <p>Nature Spirit</p>
                </div>

                <div class="info-box">
                    <h3>Kategori</h3>
                    <p>Adventure</p>
                </div>

                <div class="info-box">
                    <h3>Developer</h3>
                    <p>Nature Spirit Team</p>
                </div>

                <div class="info-box">
                    <h3>Platform</h3>
                    <p>PC</p>
                </div>

            </div>

            <a href="/katalog" class="back-button">
                Kembali ke Katalog
            </a>

        </div>
    </div>

    <footer>
        &copy; 2026 Pusat Rilis Game. Semua Hak Dilindungi.
    </footer>

</body>
</html>

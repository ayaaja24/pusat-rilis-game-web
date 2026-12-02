<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Game - Pusat Rilis Game</title>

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

        .login-button {
            background: #D94C91;
            color: white !important;
            padding: 10px 20px;
            border-radius: 8px;
        }

        .header {
            text-align: center;
            padding: 60px 20px 30px;
        }

        .header h1 {
            color: #AD3978;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .header p {
            color: #77717A;
            line-height: 1.7;
        }

        .search-box {
            max-width: 600px;
            margin: 25px auto;
            display: flex;
            gap: 10px;
            padding: 0 20px;
        }

        .search-box input {
            flex: 1;
            padding: 14px;
            border: 1px solid #D99ABF;
            border-radius: 10px;
            outline: none;
        }

        .search-box button {
            border: none;
            background: #D94C91;
            color: white;
            padding: 14px 22px;
            border-radius: 10px;
            cursor: pointer;
        }

        .categories {
            text-align: center;
            margin: 20px 0 35px;
        }

        .categories button {
            background: #FCE5F1;
            border: 1px solid #D99ABF;
            color: #AD3978;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 20px;
            cursor: pointer;
        }

        .categories button:hover {
            background: #D94C91;
            color: white;
        }

        .game-list {
            max-width: 1000px;
            margin: auto;
            padding: 0 25px 60px;
        }

        .game-card {
            background: white;
            border: 1px solid #D99ABF;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(173, 57, 120, 0.10);
        }

        .game-image {
            width: 40%;
            min-height: 260px;
            position: relative;
            background: linear-gradient(
                to bottom,
                #A9E3F7,
                #DFF6FF 50%,
                #82CB94 51%,
                #3E9358
            );
            overflow: hidden;
        }

        .mountain {
            position: absolute;
            bottom: 45px;
            width: 0;
            height: 0;
            border-left: 130px solid transparent;
            border-right: 130px solid transparent;
            border-bottom: 180px solid #69AFC8;
        }

        .mountain.one {
            left: -30px;
        }

        .mountain.two {
            left: 100px;
            border-bottom-color: #397FA4;
            border-bottom-width: 210px;
        }

        .trees {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 75px;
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
                0 100%, 0 35%, 5% 75%, 10% 15%,
                15% 80%, 20% 30%, 25% 85%, 30% 20%,
                35% 90%, 40% 30%, 45% 85%, 50% 10%,
                55% 80%, 60% 25%, 65% 90%, 70% 30%,
                75% 85%, 80% 20%, 85% 80%, 90% 35%,
                95% 85%, 100% 25%, 100% 100%
            );
        }

        .game-content {
            width: 60%;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .category {
            background: #FCE5F1;
            color: #AD3978;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            width: fit-content;
        }

        .game-content h2 {
            color: #AD3978;
            margin: 15px 0;
        }

        .game-content p {
            color: #77717A;
            line-height: 1.7;
            font-size: 14px;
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

        footer {
            background: #F8D5E7;
            color: #AD3978;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 15px 5%;
            }

            .logo {
                font-size: 15px;
            }

            .nav-menu {
                gap: 12px;
            }

            .nav-menu a {
                font-size: 11px;
            }

            .header h1 {
                font-size: 28px;
            }

            .game-card {
                flex-direction: column;
            }

            .game-image {
                width: 100%;
                min-height: 200px;
            }

            .game-content {
                width: 100%;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">🎮 PUSAT RILIS GAME</div>

        <div class="nav-menu">
            <a href="/">HOME</a>
            <a href="/katalog">KATALOG</a>
            <a href="/login" class="login-button">LOGIN</a>
        </div>
    </nav>

    <section class="header">
        <h1>Katalog Game</h1>
        <p>Temukan berbagai game menarik dan pilih petualangan favoritmu.</p>
    </section>

    <div class="search-box">
        <input type="text" placeholder="Cari nama game...">
        <button>Cari</button>
    </div>

    <div class="categories">
        <button>Semua Game</button>
        <button>Adventure</button>
        <button>Action</button>
        <button>Casual</button>
    </div>

    <section class="game-list">

        <div class="game-card">

            <div class="game-image">
                <div class="mountain one"></div>
                <div class="mountain two"></div>
                <div class="trees"></div>
            </div>

            <div class="game-content">
                <span class="category">Adventure</span>

                <h2>Nature Spirit</h2>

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

    <footer>
        &copy; 2026 Pusat Rilis Game. Semua Hak Dilindungi.
    </footer>

</body>
</html>
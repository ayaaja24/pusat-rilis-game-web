<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pusat Rilis Game</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F9DCEB;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            width: 400px;
            padding: 35px;
            border-radius: 18px;
            border: 1px solid #D99ABF;
            box-shadow: 0 5px 20px rgba(173, 57, 120, 0.12);
        }

        .logo {
            text-align: center;
            color: #AD3978;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        h1 {
            text-align: center;
            color: #AD3978;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #77717A;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            color: #51404A;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #D99ABF;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #D94C91;
        }

        .register-button {
            width: 100%;
            padding: 13px;
            border: none;
            background: #D94C91;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 5px;
        }

        .register-button:hover {
            background: #AD3978;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #77717A;
        }

        .login-link a {
            color: #AD3978;
            text-decoration: none;
            font-weight: bold;
        }

        .back-button {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #AD3978;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="logo">🎮 PUSAT RILIS GAME</div>

        <h1>Daftar Akun</h1>

        <p class="description">
            Buat akun baru untuk bergabung.
        </p>

        <form>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" placeholder="Masukkan username">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" placeholder="Masukkan email">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" placeholder="Masukkan password">
            </div>

            <button type="button" class="register-button">
                Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="/login">Login</a>
        </div>

        <a href="/" class="back-button">← Kembali ke Home</a>

    </div>

</body>
</html>

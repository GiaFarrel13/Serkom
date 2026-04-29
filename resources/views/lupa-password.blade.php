<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: url('{{ asset('assets/bg pku.jpg') }}') no-repeat center center/cover;
            min-height: 100vh;
        }

        .overlay {
            background: rgba(0, 102, 204, 0.35);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            position: relative;
        }

        .logo-box {
            position: absolute;
            top: 40px;
            left: 40px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            font-weight: bold;
            font-size: 28px;
            line-height: 1.2;
        }

        .logo-box img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .login-card {
            width: 100%;
            max-width: 580px;
            background: rgba(174, 194, 221, 0.82);
            border-radius: 28px;
            padding: 50px 48px;
            text-align: center;
            backdrop-filter: blur(4px);
        }

        .login-card h2 {
            color: white;
            font-size: 34px;
            margin: 0 0 12px;
        }

        .login-card p {
            color: white;
            font-size: 18px;
            margin-bottom: 28px;
        }

        .input-box {
            width: 100%;
            height: 70px;
            border: none;
            border-radius: 18px;
            padding: 0 22px;
            font-size: 18px;
            margin-bottom: 20px;
            outline: none;
        }

        .btn-masuk {
            width: 100%;
            height: 72px;
            border: none;
            border-radius: 18px;
            background: #1677f2;
            color: white;
            font-size: 22px;
            cursor: pointer;
        }

        .btn-masuk:hover {
            background: #0f67d8;
        }

        @media (max-width: 768px) {
            .logo-box {
                position: static;
                margin-bottom: 24px;
                justify-content: center;
                font-size: 20px;
                text-align: left;
                width: 100%;
            }

            .overlay {
                flex-direction: column;
                justify-content: flex-start;
                padding-top: 24px;
            }

            .login-card {
                padding: 35px 24px;
            }

            .login-card h2 {
                font-size: 28px;
            }

            .input-box,
            .btn-masuk {
                height: 62px;
            }
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="logo-box">
            <img src="{{ asset('assets/logo pku.png') }}" alt="Logo PKU">
            <div>RS PKU<br>MUHAMMADIYAH<br>WONOSOBO</div>
        </div>

        <div class="login-card">
            <h2>Lupa Password</h2>
            <p>Masukkan password baru</p>

            <form action="{{ route('login') }}" method="GET">
                <input type="password" class="input-box" placeholder="Masukkan password baru" name="password_baru">
                <button type="submit" class="btn-masuk">Konfirmasi</button>
            </form>
        </div>
    </div>
</body>
</html>
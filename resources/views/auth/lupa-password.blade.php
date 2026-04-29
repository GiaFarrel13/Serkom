<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="overlay">
            <div class="header">
                <img src="{{ asset('assets/logo pku.png') }}" alt="Logo PKU">
                <span>RS PKU<br>MUHAMMADIYAH<br>WONOSOBO</span>
            </div>

            <div class="login-box">
                <h2>Lupa Password</h2>
                <p>Masukkan password baru</p>

               <form action="{{ route('login') }}" method="GET">
                    <input type="password" placeholder="Masukkan password baru" required>
                    <input type="password" placeholder="Konfirmasi password baru" required>
                    <button type="submit">Konfirmasi</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
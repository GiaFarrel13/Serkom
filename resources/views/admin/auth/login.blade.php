<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - RS PKU Muhammadiyah Wonosobo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0b4b8a, #2a95ef);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            width: 100%;
            max-width: 460px;
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(0,0,0,.18);
        }
        .login-header {
            background: #ffffff;
            text-align: center;
            padding: 28px 24px 16px;
        }
        .login-header img {
            width: 78px;
            margin-bottom: 10px;
        }
        .login-title {
            font-weight: 700;
            color: #003c73;
            margin-bottom: 4px;
        }
        .login-subtitle {
            color: #5f6c7b;
            font-size: 14px;
            margin-bottom: 0;
        }
        .login-body {
            background: #f8fbff;
            padding: 24px;
        }
        .btn-login {
            background: #003c73;
            border: none;
            font-weight: 600;
            padding: 11px 16px;
        }
        .btn-login:hover {
            background: #002d56;
        }
        .btn-kembali {
            color: #003c73;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">
            <img src="{{ asset('assets/logo pku.png') }}" alt="Logo RS PKU">
            <h1 class="h4 login-title">Login Admin</h1>
            <p class="login-subtitle">Masuk ke dashboard admin RS PKU Muhammadiyah Wonosobo</p>
        </div>
        <div class="login-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->has('akses'))
                <div class="alert alert-warning">{{ $errors->first('akses') }}</div>
            @endif

            @if ($errors->has('login'))
                <div class="alert alert-danger">{{ $errors->first('login') }}</div>
            @endif

            <form action="{{ route('admin.login.proses') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email Admin</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan email admin" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-login">Masuk ke Dashboard</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('landing') }}" class="btn-kembali">Kembali ke halaman utama</a>
            </div>

            <hr>
            <small class="text-muted d-block text-center">
                Akun demo admin: <strong>admin@rspku.test</strong> / <strong>admin12345</strong>
            </small>
        </div>
    </div>
</body>
</html>

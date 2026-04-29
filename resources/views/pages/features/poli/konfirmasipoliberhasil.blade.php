<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Pendaftaran Berhasil</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: rgba(0,0,0,0.8);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .success-card {
            background-color: #fff;
            border-radius: 20px;
            text-align: center;
            padding: 32px 28px;
            width: 90%;
            max-width: 380px;
            animation: scaleIn 0.3s ease-in-out;
        }

        .success-card img {
            width: 80px;
            margin-bottom: 16px;
        }

        .success-text {
            color: #1a73e8;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .sub-text {
            font-size: 14px;
            color: #666;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<div class="success-card">
    <img src="{{ asset('assets/logo berhasil.png') }}" alt="Berhasil">
    <div class="success-text">Pendaftaran Berhasil</div>
    <div class="sub-text">Anda akan diarahkan ke halaman antrian poli</div>
</div>

<script>
    // auto redirect ke antrian poli
    setTimeout(function () {
        window.location.href = "{{ route('antrian.poli') }}";
    }, 2000); // 2 detik
</script>

</body>
</html>

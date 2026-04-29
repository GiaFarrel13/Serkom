<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Medical Check-Up</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .page-container {
            max-width: 1980px;
            margin: 24px auto 48px;
            padding: 0 12px;
        }

        .main-card {
            background: #fff;
            border-radius: 18px;
            padding: 24px 24px 32px;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
        }

        .back-link {
            color: #1976d2;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-bottom: 12px;
        }

        .back-link i {
            font-size: 18px;
            margin-right: 6px;
        }

        .page-title {
            text-align: center;
            margin-bottom: 24px;
        }

        .page-title h5 {
            font-weight: 700;
            color: #1976d2;
        }

        .kategori-title {
            font-weight: 600;
            margin-bottom: 16px;
        }

        .kategori-item {
            text-align: center;
            cursor: pointer;
        }

        .kategori-item img {
            width: 72px;
            height: 72px;
            padding: 12px;
            border-radius: 18px;
            background: #e8f2fb;
            margin-bottom: 8px;
            transition: .2s;
        }

        .kategori-item:hover img {
            transform: scale(1.05);
        }

        .kategori-item div {
            font-size: 13px;
        }
    </style>
</head>

<body>

@include('partials.header')

<div class="page-container">
    <div class="main-card">

        {{-- BACK --}}
        <a href="{{ route('home') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        {{-- TITLE --}}
        <div class="page-title">
            <h5>Layanan Medical Check-Up</h5>
            <small>Pilih paket pemeriksaan kesehatan</small>
        </div>

        {{-- GRID --}}
        <div class="kategori-title">Pilih Kategori</div>

        <div class="row justify-content-center text-center">
            @php
                $kategori = [
                    ['nama'=>'Skrining Umum','icon'=>'skrining umum.png','route'=>'paket.layanan.mcu'],
                    ['nama'=>'Skrining Jantung','icon'=>'skrining jantung.png'],
                    ['nama'=>'Skrining Ginjal','icon'=>'skrining ginjal.png'],
                    ['nama'=>'Skrining Stroke','icon'=>'skrining stroke.png'],
                    ['nama'=>'Skrining Kanker','icon'=>'skrining kanker.png'],
                    ['nama'=>'Genomik Testing','icon'=>'genomik testing.png'],
                    ['nama'=>'Penawaran Spesial','icon'=>'penawaran spesial.png'],
                    ['nama'=>'Lainnya','icon'=>'lainnya.png'],
                ];
            @endphp

            @foreach ($kategori as $item)
            <div class="col-6 col-sm-4 col-md-3 col-lg-3 mb-4">
                <a href="{{ isset($item['route']) ? route($item['route']) : '#' }}" style="text-decoration:none; color:inherit;">
                    <div class="kategori-item">
                        <img src="{{ asset('assets/'.$item['icon']) }}">
                        <div>{{ $item['nama'] }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

    </div>
</div>

@include('partials.footer')

</body>
</html>

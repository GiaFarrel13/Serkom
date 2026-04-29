<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Paket MCU</title>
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

        .badge-populer {
            position: absolute;
            top: -12px;
            right: 16px;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .harga {
            font-size: 20px;
            font-weight: bold;
            color: #1976d2;
        }

        #detailPaket {
            max-width: 420px;
            margin: auto;
        }

        @media (min-width: 992px) {
            #detailPaket {
                max-width: 560px;
            }
        }
    </style>
</head>

<body>

@include('partials.header')

<div class="page-container">
    <div class="main-card">

        {{-- BACK --}}
        <a href="{{ route('pendaftaran.mcu') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        {{-- DETAIL --}}
        <div id="detailPaket">

            <div class="card border-0 shadow-sm text-center position-relative mt-3">
                <span class="badge badge-primary badge-populer">Terpopuler</span>

                <div class="card-body">
                    <h6 class="font-weight-bold mb-1">Paket Mulai Sadar</h6>
                    <div class="text-muted small">Skrining Umum</div>
                    <div class="small mb-2">17 Tes</div>

                    <div class="harga mb-3">Rp1.700.000</div>

                    <a href="{{ route('detail.paket.layanan.mcu') }}"
                       class="btn btn-primary rounded-pill px-4">
                        Lihat Detail
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

@include('partials.footer')

</body>
</html>

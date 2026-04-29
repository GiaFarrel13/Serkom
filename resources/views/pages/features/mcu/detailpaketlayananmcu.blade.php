<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Paket Skrining Umum</title>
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
            max-width: 1280px;
            margin: 24px auto 48px;
            padding: 0 16px;
        }

        .paket-card {
            background: #fff;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 10px 28px rgba(0,0,0,.08);
        }

        .paket-img {
            max-width: 220px;
        }

        .badge-paket {
            background: #1976d2;
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 12px;
        }

        .harga {
            font-size: 26px;
            font-weight: 700;
            color: #1976d2;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .list-check li {
            margin-bottom: 6px;
        }

        .list-check i {
            color: #1976d2;
            margin-right: 8px;
        }

        .btn-order {
            background: #ff6f00;
            color: #fff;
            font-weight: 600;
            border-radius: 30px;
            padding: 12px 28px;
        }

        .btn-order:hover {
            background: #e86200;
            color: #fff;
        }

        .btn-back {
            border-radius: 30px;
            padding: 12px 28px;
            font-weight: 600;
        }
    </style>
</head>

<body>

@include('partials.header')

<div class="page-container">

    <div class="paket-card">

        {{-- BACK --}}
        <a href="{{ route('paket.layanan.mcu') }}" class="text-primary font-weight-bold mb-3 d-inline-flex align-items-center">
            <i class="bi bi-arrow-left mr-2"></i> Kembali
        </a>

        <div class="row align-items-center mt-3">

            {{-- LEFT : IMAGE --}}
            <div class="col-md-4 text-center mb-4 mb-md-0">
                <img src="{{ asset('assets/gambar dokter kartun.jpeg') }}"
                     class="img-fluid paket-img"
                     alt="Paket Skrining Umum">
            </div>

            {{-- RIGHT : DETAIL --}}
            <div class="col-md-8">

                <span class="badge-paket">Skrining Umum</span>

                <h3 class="font-weight-bold mb-1">
                    Paket Mulai Sadar
                </h3>

                <p class="text-muted mb-3">
                    Pemeriksaan kesehatan dasar untuk deteksi dini
                </p>

                <div class="harga mb-4">
                    Rp1.700.000
                </div>

                {{-- ISI PAKET --}}
                <h6 class="section-title">Isi Paket (17 Tes)</h6>
                <ul class="list-unstyled list-check">
                    <li><i class="bi bi-check-circle-fill"></i> Hematologi Lengkap</li>
                    <li><i class="bi bi-check-circle-fill"></i> Urinalisis</li>
                    <li><i class="bi bi-check-circle-fill"></i> Glukosa Puasa</li>
                    <li><i class="bi bi-check-circle-fill"></i> Profil Lipid</li>
                    <li><i class="bi bi-check-circle-fill"></i> Asam Urat</li>
                    <li><i class="bi bi-check-circle-fill"></i> Fungsi Ginjal</li>
                    <li><i class="bi bi-check-circle-fill"></i> Fungsi Hati</li>
                    <li><i class="bi bi-check-circle-fill"></i> Elektrolit</li>
                    <li><i class="bi bi-check-circle-fill"></i> EKG & pemeriksaan pendukung</li>
                </ul>

                {{-- MANFAAT --}}
                <h6 class="section-title mt-4">Manfaat</h6>
                <p class="text-muted">
                    Membantu mendeteksi kondisi kesehatan umum dan faktor risiko penyakit sejak dini.
                </p>

                {{-- SYARAT --}}
                <h6 class="section-title mt-4">Syarat & Ketentuan</h6>
                <p class="text-muted mb-4">
                    Pasien diwajibkan puasa minimal 10 jam sebelum pemeriksaan.
                </p>

                {{-- ACTION --}}
                <div class="d-flex flex-wrap">
                    <a href="{{ url()->previous() }}"
                       class="btn btn-outline-primary btn-back mr-3 mb-2">
                        Kembali
                    </a>

                    <a href="{{ route('metode.pembayaran') }}"
                       class="btn btn-order mb-2">
                        Pesan Sekarang
                    </a>
                </div>

            </div>
        </div>

    </div>

</div>

@include('partials.footer')

</body>
</html>

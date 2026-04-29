<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Antrian</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            background: #f3f2f2;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .icon-row {
            display: flex;
            align-items: center;
            background: #f3f2f2;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .icon-row i {
            color: #1976d2;
            font-size: 18px;
            margin-right: 10px;
        }

        .page-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 0;
            margin-bottom: 10px;
        }

        .logo-kembali {
            position: absolute;
            left: 15px;
            width: 38px;
            height: 38px;
            cursor: pointer;
            margin-top: 80px;
        }

        .queue-box {
            background: #f3f2f2;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }

        .queue-number {
            font-size: 46px;
            font-weight: bold;
            color: #1976d2;
            margin-top: 5px;
        }
    </style>
</head>
<body>

{{-- HEADER --}}
@include('partials.header')
<div class="page-header">
  <a href="{{ route('home') }}"
     class="d-inline-flex align-items-center text-primary font-weight-bold logo-kembali"
     style="text-decoration:none;">
      <i class="bi bi-arrow-left mr-2"></i> Kembali
  </a>
</div>

<div class="container my-4" style="max-width: 420px;">

    <div class="card shadow-sm border-0 rounded-lg overflow-hidden">

        <div class="text-white text-center py-3 font-weight-bold"
             style="background: linear-gradient(to right, #0056b3, #1976d2);">
            Informasi Antrian
        </div>

        <div class="card-body">

            @if($pendaftaran)
                <h4 class="text-center font-weight-bold mb-4">
                    {{ $pendaftaran->user->name ?? 'Pengguna' }}
                </h4>

                <div class="info-row">
                    <span>No. RM</span>
                    <span>{{ $pendaftaran->profilPengguna->nomor_rekam_medis ?? '-' }}</span>
                </div>

                <div class="info-row">
                    <span>Poli Tujuan</span>
                    <span>{{ $pendaftaran->poliklinik->nama_poli ?? '-' }}</span>
                </div>

                <div class="info-row">
                    <span>Dokter</span>
                    <span>{{ $pendaftaran->dokter->nama_dokter ?? '-' }}</span>
                </div>

                <div class="icon-row">
                    <i class="bi bi-calendar-event"></i>
                    <span>
                        {{ $pendaftaran->tanggal_kunjungan ? \Carbon\Carbon::parse($pendaftaran->tanggal_kunjungan)->format('Y-m-d') : '-' }}
                    </span>
                </div>

                <div class="icon-row">
                    <i class="bi bi-clock"></i>
                    <span>{{ $pendaftaran->jam_kunjungan ?? '-' }}</span>
                </div>

                @if(!empty($pendaftaran->keluhan))
                    <div class="icon-row">
                        <i class="bi bi-pencil"></i>
                        <span>{{ $pendaftaran->keluhan }}</span>
                    </div>
                @endif

                <div class="queue-box mt-4">
                    <div class="text-muted">Nomor Antrian Anda</div>
                    <div class="queue-number">{{ $pendaftaran->nomor_antrian ?? '-' }}</div>
                </div>
            @else
                <div class="alert alert-info text-center mb-0">
                    Belum ada data antrian poli.
                </div>
            @endif

        </div>
    </div>

    <button class="btn btn-primary btn-block mt-4 rounded-pill shadow"
            onclick="window.location.href='{{ route('daftar.antrian.poli') }}'">
        Lihat Daftar Antrian
    </button>

</div>

{{-- FOOTER --}}
@include('partials.footer')

</body>
</html>
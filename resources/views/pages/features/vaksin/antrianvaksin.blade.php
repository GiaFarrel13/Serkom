<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrian Vaksinasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body class="bg-light">

@include('partials.header')

{{-- BACK BUTTON --}}
<div class="container-fluid mt-3">
    <a href="{{ route('home') }}"
       class="d-inline-flex align-items-center text-primary font-weight-bold"
       style="text-decoration:none;">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

{{-- CONTENT --}}
<div class="container d-flex justify-content-center my-4">
    <div class="card border-0 shadow rounded-lg w-100" style="max-width:420px;">

        {{-- HEADER CARD --}}
        <div class="card-body text-center rounded-top"
             style="background: linear-gradient(135deg, #e8f2ff, #f6f9ff);">
            <p class="font-weight-bold mb-0">
                Anda akan mengikuti vaksinasi di
                <br>
                <span class="text-primary">RS PKU Muhammadiyah Wonosobo</span>
            </p>
        </div>

        {{-- INFO --}}
        <div class="card-body">

            <div class="bg-light rounded p-3 mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="font-weight-bold">Tanggal</span>
                    <span id="tanggal">-</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="font-weight-bold">Jenis Vaksin</span>
                    <span id="jenisVaksin">-</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="font-weight-bold">Nomor Antrian</span>
                    <span class="badge badge-primary px-3 py-2" id="nomorAntrian">-</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="font-weight-bold">Perkiraan Waktu</span>
                    <span><span id="waktu">-</span> WIB</span>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="font-weight-bold">Lokasi</span>
                    <span>Poli Vaksinasi Lt. 2</span>
                </div>
            </div>

            {{-- NOTE --}}
            <div class="d-flex align-items-start rounded p-3">
                <i class="bi bi-clock text-secondary mr-2"></i>
                <small class="text-secondary">
                    Harap datang <strong>15 menit lebih awal</strong> sebelum jadwal
                    untuk proses verifikasi data.
                </small>
            </div>

        </div>
    </div>
</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const jenisVaksin = localStorage.getItem('jenisVaksin') || '-';
    const tanggalRaw = localStorage.getItem('tanggal') || '';
    const waktu = localStorage.getItem('waktu') || '-';

    function formatTanggal(tgl) {
        const bulanIndo = ["Januari","Februari","Maret","April","Mei","Juni",
                           "Juli","Agustus","September","Oktober","November","Desember"];
        const hariIndo = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];

        const dateObj = new Date(tgl);
        if (isNaN(dateObj)) return '-';

        return `${hariIndo[dateObj.getDay()]}, ${dateObj.getDate()} ${bulanIndo[dateObj.getMonth()]} ${dateObj.getFullYear()}`;
    }

    function generateNomorAntrian() {
        const angka = Math.floor(Math.random() * 900) + 100;
        return `V-${angka}`;
    }

    document.getElementById('jenisVaksin').textContent = jenisVaksin;
    document.getElementById('tanggal').textContent = formatTanggal(tanggalRaw);
    document.getElementById('waktu').textContent = waktu;
    document.getElementById('nomorAntrian').textContent = generateNomorAntrian();
</script>

</body>
</html>

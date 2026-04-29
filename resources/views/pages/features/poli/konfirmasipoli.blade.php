<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Konfirmasi Pendaftaran</title>

  <!-- Bootstrap v4 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    /* ======================
       RESET & BODY
       ====================== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #f8f9fa;
      padding-bottom: 40px;
    }

    /* ======================
       PAGE HEADER
       ====================== */
    .page-header {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 14px 0;
      margin-bottom: 10px;
    }

    .logo-kembali {
      position: absolute;
      left: 15px;
      width: 38px;
      height: 38px;
      cursor: pointer;
    }

    .page-title {
      font-size: 22px;
      font-weight: 700;
      color: #2589E6;
    }

    /* ======================
       CONTAINER
       ====================== */
    .form-container {
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      padding: 22px;
      max-width: 460px;
      margin: auto;
    }

    label {
      font-weight: 600;
      color: #444;
      margin-bottom: 6px;
    }

    /* ======================
       INFO CARD
       ====================== */
    .info-card {
      border: 1px solid #e0e0e0;
      border-radius: 14px;
      padding: 12px 14px;
      background: #fafafa;
      margin-bottom: 16px;
    }

    .info-row {
      display: flex;
      align-items: center;
    }

    .info-row img {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 12px;
    }

    .info-row strong {
      font-size: 15px;
    }

    .info-row div {
      font-size: 14px;
      color: #555;
    }

    /* ======================
       TEXTAREA
       ====================== */
    textarea.form-control {
      border-radius: 12px;
      resize: none;
    }

    /* ======================
       BUTTON
       ====================== */
    .btn-submit {
      background: linear-gradient(to right, #003C73, #2589E6);
      color: white;
      font-weight: 700;
      padding: 14px;
      border-radius: 14px;
      width: 100%;
      border: none;
      font-size: 16px;
      margin-top: 10px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-submit:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body>

{{-- HEADER UTAMA --}}
@include('partials.header')

<!-- PAGE HEADER -->
<div class="page-header">
  <img src="{{ asset('assets/logo kembali.png') }}"
       alt="Kembali"
       class="logo-kembali"
       onclick="window.history.back();">
  <div class="page-title">Konfirmasi Pendaftaran</div>
</div>

<!-- CONTENT -->
<div class="form-container">

  <label>Poli Tujuan</label>
  <div class="info-card" id="poliTujuan">-</div>

  <label>Dokter</label>
  <div class="info-card">
    <div class="info-row">
      <img src="{{ asset('assets/dokter.png') }}" alt="Dokter">
      <div>
        <strong>dr. Doom Sujatmiko</strong><br>
        Senin & Kamis<br>
        08.00 - 16.00
      </div>
    </div>
  </div>

  <label>Tanggal Kunjungan</label>
  <div class="info-card" id="tanggalPilih">-</div>

  <label>Jam Kunjungan</label>
  <div class="info-card" id="jamPilih">-</div>

  <label>Data Pasien</label>
  <div class="info-card">
    <div class="info-row">
      <img src="{{ asset('assets/pasien.jpeg') }}" alt="Pasien">
      <div>
        <strong>Augia Farrel</strong><br>
        NIK : 123452211103093<br>
        No. RM : 1770131234
      </div>
    </div>
  </div>

  <label>Catatan Tambahan <span class="text-muted">(Opsional)</span></label>
  <textarea id="catatan"
            class="form-control"
            rows="3"
            placeholder="Tulis catatan tambahan untuk petugas..."></textarea>

  <button class="btn-submit" onclick="simpanCatatan()">
    Konfirmasi & Daftar
  </button>

</div>

{{-- FOOTER --}}
@include('partials.footer')

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.getElementById('poliTujuan').innerText =
    localStorage.getItem('poli') || '-';

  document.getElementById('tanggalPilih').innerText =
    localStorage.getItem('tanggal') || '-';

  document.getElementById('jamPilih').innerText =
    localStorage.getItem('jam') || '-';

  function simpanCatatan() {
    localStorage.setItem(
      'catatan',
      document.getElementById('catatan').value
    );

    window.location.href = "{{ route('konfirmasi.poli.berhasil') }}";
  }
</script>

</body>
</html>

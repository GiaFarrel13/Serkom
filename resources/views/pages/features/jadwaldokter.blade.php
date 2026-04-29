<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Dokter</title>

  {{-- Bootstrap --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <style>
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
       PAGE TITLE
       ====================== */
    .page-title {
      font-size: 22px;
      font-weight: 700;
      color: #2589E6;
      text-align: center;
      margin-bottom: 12px;
    }

    /* ======================
       FORM CONTAINER
       ====================== */
    .form-container {
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      padding: 22px;
      max-width: 420px;
      margin: 0 auto;
    }

    .date-input,
    .select-poli {
      text-align: center;
      border-radius: 12px;
    }

    label {
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
    }

    /* ======================
       DOKTER CARD
       ====================== */
    #dokter-container {
      margin-top: 22px;
      animation: fadeIn 0.3s ease;
    }

    .dokter-card {
      display: flex;
      align-items: center;
      border-radius: 16px;
      padding: 14px;
      background: #fdfefe;
      box-shadow: 0 4px 14px rgba(0,0,0,0.07);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dokter-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .dokter-img {
      width: 64px;
      height: 64px;
      border-radius: 12px;
      object-fit: cover;
      margin-right: 15px;
      background: #e9f2ff;
      padding: 6px;
    }

    .dokter-nama {
      font-weight: 700;
      margin-bottom: 2px;
      color: #003C73;
    }

    .dokter-jadwal {
      font-size: 14px;
      color: #555;
    }

    .dokter-jam {
      font-weight: 600;
      color: #2589E6;
      margin-top: 2px;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(6px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>

{{-- HEADER --}}
@include('partials.header')

{{-- TOMBOL KEMBALI --}}
<div class="container my-3" style="max-width:1980px;">
  <a href="{{ url()->previous() }}"
     class="d-inline-flex align-items-center text-primary font-weight-bold"
     style="text-decoration:none;">
      <i class="bi bi-arrow-left mr-2"></i> Kembali
  </a>
</div>

{{-- JUDUL --}}
<div class="container">
  <div class="page-title">Jadwal Dokter</div>
</div>

{{-- CONTENT --}}
<div class="form-container">

  {{-- TANGGAL --}}
  <div class="form-group">
    <input type="date" class="form-control date-input">
  </div>

  {{-- POLI --}}
  <div class="form-group text-center">
    <label for="poli">Poli Tujuan</label>
    <select id="poli" class="form-control select-poli">
      <option value="">Pilih Poli</option>
      <option value="umum">Poli Umum</option>
      <option value="gigi">Poli Gigi</option>
      <option value="anak">Poli Anak</option>
      <option value="kandungan">Poli Kandungan</option>
    </select>
  </div>

  {{-- DOKTER --}}
  <div id="dokter-container" style="display:none;">
    <div class="dokter-card">
      <img src="{{ asset('assets/dokter.png') }}" class="dokter-img">
      <div>
        <div class="dokter-nama">dr. Doom Sujatmiko</div>
        <div class="dokter-jadwal">Senin – Kamis</div>
        <div class="dokter-jam">08.00 – 16.00</div>
      </div>
    </div>
  </div>

</div>

{{-- FOOTER --}}
@include('partials.footer')

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const selectPoli = document.getElementById('poli');
  const dokterContainer = document.getElementById('dokter-container');

  selectPoli.addEventListener('change', function () {
    dokterContainer.style.display =
      this.value === 'umum' ? 'block' : 'none';
  });
</script>

</body>
</html>

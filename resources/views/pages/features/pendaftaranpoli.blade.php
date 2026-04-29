<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Pendaftaran Poli</title>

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
      width: auto;
      height: auto;
      cursor: pointer;
    }

    .page-title {
      font-size: 22px;
      font-weight: 700;
      color: #2589E6;
    }

    .form-container {
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.06);
      padding: 22px;
      max-width: 420px;
      margin: 10px auto;
    }

    label {
      font-weight: 600;
      color: #333;
    }

    .form-control {
      border-radius: 12px;
    }

    .penjamin-container {
      border: 1px solid #e0e0e0;
      border-radius: 14px;
      padding: 14px;
      background: #fafafa;
    }

    .penjamin-item {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }

    .penjamin-item:last-child {
      margin-bottom: 0;
    }

    .penjamin-item input {
      margin-right: 10px;
    }

    #bpjs-info {
      font-size: 14px;
      margin-top: 10px;
      animation: fadeIn 0.3s ease;
    }

    .btn-submit {
      background: linear-gradient(to right, #003C73, #2589E6);
      color: white;
      font-weight: 700;
      padding: 12px;
      border-radius: 14px;
      width: 100%;
      border: none;
      margin-top: 20px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-submit:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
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

@include('partials.header')

<div class="page-header">
  <a href="{{ url()->previous() }}"
     class="d-inline-flex align-items-center text-primary font-weight-bold logo-kembali"
     style="text-decoration:none;">
      <i class="bi bi-arrow-left mr-2"></i> Kembali
  </a>
  <div class="page-title">Pendaftaran Poli</div>
</div>

<div class="form-container">

  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0 pl-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('pendaftaran.poli.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label for="poliklinik_id">Poli Tujuan</label>
      <select name="poliklinik_id" id="poliklinik_id" class="form-control" required>
        <option value="">Pilih Poli</option>
        @foreach ($poliklinik as $poli)
          <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="dokter_id">Dokter</label>
      <select name="dokter_id" id="dokter_id" class="form-control" required>
        <option value="">Pilih Dokter</option>
        @foreach ($dokter as $item)
          <option value="{{ $item->id }}">{{ $item->nama_dokter }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
      <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="jam_kunjungan">Jam Kunjungan</label>
      <input type="time" name="jam_kunjungan" id="jam_kunjungan" class="form-control" required>
    </div>

    <div class="form-group">
      <label for="keluhan">Keluhan</label>
      <textarea name="keluhan" id="keluhan" class="form-control" rows="3" placeholder="Tulis keluhan singkat"></textarea>
    </div>

    <div class="form-group">
      <label>Pilih Penjamin</label>
      <div class="penjamin-container">
        <div class="penjamin-item">
          <input type="radio" name="penjamin" value="Umum" id="penjamin-umum" checked>
          <label for="penjamin-umum" class="mb-0">Umum</label>
        </div>
        <div class="penjamin-item">
          <input type="radio" name="penjamin" value="BPJS" id="penjamin-bpjs">
          <label for="penjamin-bpjs" class="mb-0">BPJS Kesehatan</label>
        </div>
      </div>

      <small id="bpjs-info" class="text-muted" style="display:none;">
        Pasien <b>BPJS</b> silakan mendaftar melalui aplikasi
        <a href="https://play.google.com/store/apps/details?id=app.bpjs.mobile" target="_blank">M-JKN</a>.
      </small>
    </div>

    <button type="submit" id="btn-daftar" class="btn-submit">
      Daftar Sekarang
    </button>
  </form>
</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const bpjsInfo = document.getElementById('bpjs-info');

  document.querySelectorAll('input[name="penjamin"]').forEach((radio) => {
    radio.addEventListener('change', function () {
      if (this.value === "BPJS") {
        bpjsInfo.style.display = "block";
      } else {
        bpjsInfo.style.display = "none";
      }
    });
  });
</script>

</body>
</html>
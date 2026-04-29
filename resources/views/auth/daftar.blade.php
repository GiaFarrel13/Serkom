@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="container">
  <div class="overlay">

    {{-- HEADER --}}
    <div class="header">
      <img src="{{ asset('assets/logo pku.png') }}" alt="Logo PKU">
      <span>RS PKU<br>MUHAMMADIYAH<br>WONOSOBO</span>
    </div>

    {{-- FORM --}}
    <div class="form-card">
      <h2>Form Pendaftaran</h2>

      <form id="daftarForm">
        <label>Nama Lengkap</label>
        <input type="text" required>

        <label>Tanggal Lahir</label>
        <input type="date" required>

        <label>Jenis Kelamin</label>
        <select required>
          <option value="">Pilih</option>
          <option>Laki-laki</option>
          <option>Perempuan</option>
        </select>

        <label>Email</label>
        <input type="email" required>

        <label>Nomor Telepon</label>
        <input type="tel" required>

        <label>Nomor Rekam Medis</label>
        <input type="text" placeholder="Masukkan nomor rekam medis">

        <div class="checkbox-group">
          <input type="checkbox" id="confirm" required>
          <label for="confirm">
            Saya memastikan informasi yang saya isi sudah tepat, lengkap, dan terbaru.
          </label>
        </div>

        <button type="submit" class="btn-daftar">Daftar</button>
      </form>
    </div>

  </div>
</div>

{{-- POPUP --}}
<div class="popup" id="popup">
  <div class="popup-content">
    <p>Berhasil mendaftar,<br>silakan masuk</p>
    <button onclick="window.location='{{ route('login') }}'" class="btn-daftar">
      Masuk
    </button>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('daftarForm').addEventListener('submit', function(e) {
  e.preventDefault();
  document.getElementById('popup').style.display = 'flex';
});
</script>
@endpush
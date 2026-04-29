<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Home RS PKU</title>

  <!-- Bootstrap v4 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <style>
    /* Fitur Icons */
    .feature-icon {
      display: inline-block;
      width: 80px;
      height: 80px;
      overflow: hidden;
    }

    .feature-icon img {
      width: 100%;
      height: 100%;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      display: block;
    }

    .feature-label {
      font-size: 1rem;
      margin-top: 10px;
    }

    .feature-block {
      text-align: center;
      padding: 5px;
    }

    .feature-link {
      text-decoration: none;
      color: inherit;
      display: inline-block;
    }

    .feature-link:hover .feature-icon img {
      transform: scale(1.05) translateY(-5px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .feature-link:active .feature-icon img {
      transform: scale(0.95);
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    /* Loader */
    #page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: bold;
      color: #003C73;
      z-index: 9999;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
    }

    #page-loader.show {
      opacity: 1;
      pointer-events: auto;
    }

    /* Banner Carousel */
    .banner-wrapper {
      max-width: 95%;
      margin: 0 auto;
    }

    #bannerCarousel {
      border-radius: 12px;
      overflow: hidden;
    }

    #bannerCarousel img {
      height: 580px;
      object-fit: cover;
      object-position: top;
    }

    /* Panah carousel */
    .carousel-control-prev,
    .carousel-control-next {
      width: 8%;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(0, 0, 0, 0.4);
      border-radius: 50%;
      padding: 15px;
      background-size: 60% 60%;
    }

    /* Tombol Sidebar Profil */
    .btn-sidebar-profil {
      position: fixed;
      top: 120px;
      left: -2px;
      z-index: 1060;
      width: 34px;
      height: 64px;
      padding: 0;
      border: none;
      border-radius: 0 18px 18px 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      font-size: 22px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
    }

    .btn-sidebar-profil:hover {
      left: 0;
      width: 38px;
    }

    /* Sidebar Profil */
    .offcanvas-custom {
      position: fixed;
      top: 0;
      right: -350px;
      width: 320px;
      height: 100%;
      background: #ffffff;
      z-index: 2000;
      box-shadow: -4px 0 20px rgba(0,0,0,0.15);
      transition: right 0.3s ease-in-out;
      border-top-left-radius: 20px;
      border-bottom-left-radius: 20px;
      overflow-y: auto;
    }

    .offcanvas-custom.show {
      right: 0;
    }

    .offcanvas-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0,0,0,0.35);
      z-index: 1999;
      display: none;
    }

    .offcanvas-overlay.show {
      display: block;
    }

    .sidebar-header {
      padding: 20px;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .sidebar-body {
      padding: 20px;
    }

    .profil-avatar {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: #007bff;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      font-weight: bold;
      margin: 0 auto 12px auto;
    }

    .sidebar-menu a,
    .sidebar-menu button {
      display: block;
      width: 100%;
      text-align: left;
      margin-bottom: 10px;
      border-radius: 12px;
      padding: 12px 14px;
    }

    /* Popup logout */
    .logout-modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.45);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 3000;
    }

    .logout-modal-overlay.show {
      display: flex;
    }

    .logout-modal-box {
      background: white;
      width: 90%;
      max-width: 380px;
      border-radius: 18px;
      padding: 24px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .logout-modal-box h5 {
      margin-bottom: 10px;
      font-weight: 700;
    }

    .logout-modal-box p {
      margin-bottom: 20px;
      color: #555;
    }

    .logout-modal-actions {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    .logout-modal-actions button {
      min-width: 110px;
      border-radius: 12px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      #bannerCarousel img {
        height: 180px;
      }

      .offcanvas-custom {
        width: 280px;
      }

      .btn-sidebar-profil {
        top: 100px;
        left: -2px;
        width: 30px;
        height: 56px;
        font-size: 18px;
        border-radius: 0 14px 14px 0;
      }

      .btn-sidebar-profil:hover {
        left: 0;
        width: 34px;
      }
    }
  </style>
</head>
<body>

@php
  $userProfil = \App\Models\User::with('profilPengguna')->first();
@endphp

<!-- Loader -->
<div id="page-loader">Loading...</div>

{{-- HEADER --}}
@include('partials.header')

<!-- Tombol Profil -->
<button class="btn btn-primary btn-sidebar-profil" onclick="toggleSidebarProfil()">
  >
</button>

<!-- Overlay -->
<div id="sidebarOverlay" class="offcanvas-overlay" onclick="toggleSidebarProfil()"></div>

<!-- Sidebar Profil -->
<div id="sidebarProfil" class="offcanvas-custom">
  <div class="sidebar-header">
    <h5 class="mb-0">Profil Pengguna</h5>
    <button class="btn btn-sm btn-light" onclick="toggleSidebarProfil()">✕</button>
  </div>

  <div class="sidebar-body">
    <div class="text-center mb-4">
      <div class="profil-avatar">
        {{ strtoupper(substr($userProfil->name ?? 'U', 0, 1)) }}
      </div>
      <h6 class="mb-1">{{ $userProfil->name ?? 'Pengguna' }}</h6>
    </div>

    <div class="sidebar-menu">
      <a href="{{ route('profil.saya') }}" class="btn btn-outline-primary">Profil Saya</a>
      <a href="{{ route('profil.edit') }}" class="btn btn-outline-primary">Edit Profil</a>
      <a href="{{ route('profil.jadwal') }}" class="btn btn-outline-primary">Jadwal Saya</a>
      <a href="{{ route('profil.riwayat') }}" class="btn btn-outline-primary">Riwayat Pendaftaran</a>
      <a href="{{ route('profil.pengaturan') }}" class="btn btn-outline-primary">Pengaturan Akun</a>

      <form id="logoutFormHome" action="{{ route('profil.keluar') }}" method="POST">
        @csrf
        <button type="button" class="btn btn-danger" onclick="openLogoutModal('logoutFormHome')">Keluar</button>
      </form>
    </div>
  </div>
</div>

<!-- Popup Logout -->
<div id="logoutModal" class="logout-modal-overlay">
  <div class="logout-modal-box">
    <h5>Konfirmasi Keluar</h5>
    <p>Apakah kamu yakin ingin keluar?</p>

    <div class="logout-modal-actions">
      <button type="button" class="btn btn-secondary" onclick="closeLogoutModal()">Batal</button>
      <button type="button" class="btn btn-danger" onclick="submitLogoutForm()">Keluar</button>
    </div>
  </div>
</div>

<!-- Banner / Carousel -->
<div class="banner-wrapper mt-3">
  <div id="bannerCarousel" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="{{ asset('assets/banner promosi1.png') }}" class="d-block w-100">
      </div>

      <div class="carousel-item">
        <img src="{{ asset('assets/banner promosi2.png') }}" class="d-block w-100">
      </div>

      <div class="carousel-item">
        <img src="{{ asset('assets/banner promosi3.png') }}" class="d-block w-100">
      </div>

    </div>

    <a class="carousel-control-prev" href="#bannerCarousel" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </a>

    <a class="carousel-control-next" href="#bannerCarousel" role="button" data-slide="next">
      <span class="carousel-control-next-icon"></span>
    </a>
  </div>
</div>

<!-- Fitur Icons -->
<div class="container" style="margin-top: 40px;">
  <div class="row text-center">
    <div class="col-4 col-md-2 feature-block">
      <a href="{{ route('jadwal.dokter') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo jadwal dokter.png" alt="Jadwal Dokter">
        </div>
        <div class="feature-label">Jadwal Dokter</div>
      </a>
    </div>

    <div class="col-4 col-md-2 feature-block">
      <a href="{{ route('pendaftaran.poli') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo pendaftaran poli reguler.png" alt="Pendaftaran Poli Reguler">
        </div>
        <div class="feature-label">Pendaftaran Poli</div>
      </a>
    </div>

    <div class="col-4 col-md-2 feature-block">
      <a href="{{ route('pendaftaran.mcu') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo pendaftaran mcu.png" alt="Pendaftaran MCU">
        </div>
        <div class="feature-label">Pendaftaran MCU</div>
      </a>
    </div>

    <div class="col-4 col-md-2 feature-block">
      <a href="{{ route('pendaftaran.vaksin') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo pendaftaran vaksinasi.png" alt="Pendaftaran Vaksinasi">
        </div>
        <div class="feature-label">Pendaftaran Vaksinasi</div>
      </a>
    </div>

    <div class="col-4 col-md-2 feature-block">
      <a href="{{ route('antrian.poli') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo informasi antrian poli.png" alt="Informasi Antrian Poli">
        </div>
        <div class="feature-label">Informasi Antrian Poli</div>
      </a>
    </div>

    <div class="col-4 col-md-2 feature-block">
      <a href="{{ route('info.kamar') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo informasi kamar.png" alt="Informasi Kamar">
        </div>
        <div class="feature-label">Informasi Kamar</div>
      </a>
    </div>

    <div class="col-12 col-md-2 feature-block mt-3">
      <a href="{{ route('antrian.farmasi') }}" class="feature-link" onclick="showLoader(event)">
        <div class="feature-icon">
          <img src="assets/logo antrian farmasi.png" alt="Antrian Farmasi">
        </div>
        <div class="feature-label">Antrian Farmasi</div>
      </a>
    </div>
  </div>
</div>

{{-- FOOTER --}}
@include('partials.footer')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showLoader(event) {
  event.preventDefault();
  document.getElementById("page-loader").classList.add("show");
  setTimeout(() => {
    window.location.href = event.target.closest("a").href;
  }, 800);
}

function toggleSidebarProfil() {
  document.getElementById("sidebarProfil").classList.toggle("show");
  document.getElementById("sidebarOverlay").classList.toggle("show");
}

let activeLogoutFormId = null;

function openLogoutModal(formId) {
  activeLogoutFormId = formId;
  document.getElementById("logoutModal").classList.add("show");
}

function closeLogoutModal() {
  document.getElementById("logoutModal").classList.remove("show");
  activeLogoutFormId = null;
}

function submitLogoutForm() {
  if (activeLogoutFormId) {
    document.getElementById(activeLogoutFormId).submit();
  }
}
</script>

</body>
</html>
<style>
  .app-header {
    background: linear-gradient(to right, #003C73, #2589E6);
    color: white;
    padding: 15px;
    position: relative;
  }

  .app-header .header-left {
    position: absolute;
    top: 15px;
    left: 15px;
    display: flex;
    align-items: center;
  }

  .app-header .header-left img {
    height: 60px;
    margin-right: 10px;
  }

  .app-header .header-left-text {
    font-weight: bold;
    line-height: 1.2;
    font-size: 14px;
  }

  .app-header .header-right {
    position: absolute;
    top: 0px;
    right: 15px;
  }

  .app-header .header-right img {
    height: 100px;
  }

  .app-header .header-center {
    text-align: center;
    padding-bottom: 10px;
  }

  .app-header .header-title {
    font-size: 1.1rem;
    font-weight: 600;
  }

  .app-header .header-subtitle {
    font-size: 0.95rem;
    opacity: 0.95;
  }
</style>

<div class="app-header">
  {{-- KIRI --}}
  <div class="header-left">
    <img src="{{ asset('assets/logo pku.png') }}" alt="RS PKU">
    <div class="header-left-text">
      RS PKU<br>
      MUHAMMADIYAH<br>
      WONOSOBO
    </div>
  </div>

  {{-- TENGAH --}}
  <div class="header-center">
  
    <div class="header-subtitle">Selamat Datang di Aplikasi</div>
    <div class="header-title">RS PKU MUHAMMADIYAH WONOSOBO</div>
  </div>

  {{-- KANAN --}}
  <div class="header-right">
    <a href="{{ route('panggilan.darurat') }}" class="feature-link" onclick="showLoader(event)">
      <img src="{{ asset('assets/logo emergency call.png') }}" alt="Emergency Call">
    </a>
  </div>
</div>

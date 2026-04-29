@extends('layouts.app')

@section('title', 'Berhasil Masuk')

@section('content')
<div class="container">
  <div class="overlay success-overlay">

    <div class="success-card">
      <img src="{{ asset('assets/logo berhasil.png') }}" alt="Berhasil">

      <h2>ANDA BERHASIL MASUK!</h2>
      <p>Anda akan diarahkan ke halaman utama...</p>
    </div>

  </div>
</div>

<script>
  setTimeout(() => {
    window.location.href = "{{ route('home') }}";
  }, 3000);
</script>
@endsection

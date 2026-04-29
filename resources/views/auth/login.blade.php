@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container">
  <div class="overlay">

    <div class="header">
      <img src="{{ asset('assets/logo pku.png') }}" alt="Logo PKU">
      <span>RS PKU<br>MUHAMMADIYAH<br>WONOSOBO</span>
    </div>

    <div class="login-box">
      <img src="{{ asset('assets/logo login.png') }}" alt="Login">

      <h2>Masuk</h2>
      <h3 style="color:white; margin-bottom:20px;">
        Silahkan masuk dengan nomor handphone
      </h3>

      <form action="{{ route('berhasilmasuk') }}" method="get">
        @csrf
        <input
          type="text"
          name="phone"
          placeholder="No. Handphone"
          required
        >
        <input type="password" class="input-box" placeholder="Password" name="password">

        <div class="forgot-password">
            <a href="{{ route('lupa.password') }}">Lupa password?</a>
        </div>

        <button type="submit">Masuk</button>
      </form>

    </div>

  </div>
</div>
@endsection

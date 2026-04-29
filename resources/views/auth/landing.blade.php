@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container">
  <div class="overlay">

    <div class="header">
      <img src="{{ asset('assets/logo pku.png') }}" alt="Logo PKU">
      <span>RS PKU<br>MUHAMMADIYAH<br>WONOSOBO</span>
    </div>

    <h1>Selamat Datang di RS PKU<br>Muhammadiyah Wonosobo</h1>
    <p>Atur jadwal kunjungan & layanan kesehatan Anda dengan mudah</p>

    <div class="buttons">
      <a href="{{ route('login') }}" class="masuk">Masuk</a>
      <a href="{{ route('daftar') }}" class="daftar">Daftar</a>
    </div>

  </div>
</div>
@endsection

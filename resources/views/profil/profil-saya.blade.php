@extends('profil.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Profil Saya</h3>
    <a href="{{ url('/home') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Nama Lengkap</div>
    <div class="col-md-8">{{ $user->name ?? '-' }}</div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Nomor Telepon</div>
    <div class="col-md-8">{{ $profil->nomor_telepon ?? '-' }}</div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">NIK</div>
    <div class="col-md-8">{{ $profil->nik ?? '-' }}</div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Tanggal Lahir</div>
    <div class="col-md-8">
        {{ $profil->tanggal_lahir ? \Carbon\Carbon::parse($profil->tanggal_lahir)->format('d-m-Y') : '-' }}
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Jenis Kelamin</div>
    <div class="col-md-8">{{ $profil->jenis_kelamin ?? '-' }}</div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Alamat</div>
    <div class="col-md-8">{{ $profil->alamat ?? '-' }}</div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Golongan Darah</div>
    <div class="col-md-8">{{ $profil->golongan_darah ?? '-' }}</div>
</div>

<div class="row mb-3">
    <div class="col-md-4 fw-bold">Nomor Rekam Medis</div>
    <div class="col-md-8">{{ $profil->nomor_rekam_medis ?? '-' }}</div>
</div>
@endsection
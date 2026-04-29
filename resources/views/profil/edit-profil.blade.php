@extends('profil.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Edit Profil</h3>
    <a href="{{ route('profil.saya') }}" class="btn btn-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('profil.update') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor Telepon</label>
        <input type="text" name="nomor_telepon" class="form-control" value="{{ old('nomor_telepon', $profil->nomor_telepon ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">NIK</label>
        <input type="text" name="nik" class="form-control" value="{{ old('nik', $profil->nik ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input
            type="date"
            name="tanggal_lahir"
            class="form-control"
            value="{{ old('tanggal_lahir', $profil && $profil->tanggal_lahir ? \Carbon\Carbon::parse($profil->tanggal_lahir)->format('Y-m-d') : '') }}"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control">
            <option value="">Pilih</option>
            <option value="Laki-laki" {{ old('jenis_kelamin', $profil->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin', $profil->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Golongan Darah</label>
        <input type="text" name="golongan_darah" class="form-control" value="{{ old('golongan_darah', $profil->golongan_darah ?? '') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor Rekam Medis</label>
        <input type="text" name="nomor_rekam_medis" class="form-control" value="{{ old('nomor_rekam_medis', $profil->nomor_rekam_medis ?? '') }}">
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
</form>
@endsection
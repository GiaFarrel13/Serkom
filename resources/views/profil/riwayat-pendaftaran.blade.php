@extends('profil.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Riwayat Pendaftaran</h3>
    <a href="{{ url('/home') }}" class="btn btn-secondary">Kembali</a>
</div>

@if($pendaftaran->count() > 0)
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal Daftar</th>
                    <th>Poliklinik</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Nomor Antrian</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftaran as $item)
                    <tr>
                        <td>{{ $item->created_at ? $item->created_at->format('d-m-Y') : '-' }}</td>
                        <td>{{ $item->poliklinik->nama ?? '-' }}</td>
                        <td>{{ $item->dokter->nama ?? '-' }}</td>
                        <td>{{ $item->keluhan ?? '-' }}</td>
                        <td>{{ $item->nomor_antrian ?? '-' }}</td>
                        <td>{{ $item->status ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Belum ada riwayat pendaftaran.</p>
@endif
@endsection
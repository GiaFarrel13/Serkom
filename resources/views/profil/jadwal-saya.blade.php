@extends('profil.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Jadwal Saya</h3>
    <a href="{{ url('/home') }}" class="btn btn-secondary">Kembali</a>
</div>

@if($pendaftaran->count() > 0)
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Poliklinik</th>
                    <th>Dokter</th>
                    <th>Jam</th>
                    <th>Nomor Antrian</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftaran as $item)
                    <tr>
                        <td>{{ $item->tanggal_kunjungan ? \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $item->poliklinik->nama ?? '-' }}</td>
                        <td>{{ $item->dokter->nama ?? '-' }}</td>
                        <td>{{ $item->jam_kunjungan ?? '-' }}</td>
                        <td>{{ $item->nomor_antrian ?? '-' }}</td>
                        <td>{{ $item->status ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p>Belum ada jadwal.</p>
@endif
@endsection
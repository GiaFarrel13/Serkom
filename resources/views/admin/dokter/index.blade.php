<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f7fb;">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Dokter</h2>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary">+ Tambah Dokter</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            @if($dokter->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Dokter</th>
                                <th>Spesialisasi</th>
                                <th>No. STR</th>
                                <th>Poliklinik</th>
                                <th>Status</th>
                                <th width="220">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dokter as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_dokter }}</td>
                                    <td>{{ $item->spesialisasi ?? '-' }}</td>
                                    <td>{{ $item->nomor_str ?? '-' }}</td>
                                    <td>{{ $item->poliklinik->nama_poli ?? '-' }}</td>
                                    <td>
                                        @if($item->aktif)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.dokter.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('admin.dokter.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus data ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">Belum ada data dokter.</div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
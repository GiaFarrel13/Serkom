<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f7fb;">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Dokter</h2>
        <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary">Kembali</a>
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

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <form action="{{ route('admin.dokter.update', $dokter->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Poliklinik</label>
                    <select name="poliklinik_id" class="form-control">
                        <option value="">Pilih Poliklinik</option>
                        @foreach($poliklinik as $poli)
                            <option value="{{ $poli->id }}" {{ old('poliklinik_id', $dokter->poliklinik_id) == $poli->id ? 'selected' : '' }}>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" name="nama_dokter" class="form-control" value="{{ old('nama_dokter', $dokter->nama_dokter) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Spesialisasi</label>
                    <input type="text" name="spesialisasi" class="form-control" value="{{ old('spesialisasi', $dokter->spesialisasi) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor STR</label>
                    <input type="text" name="nomor_str" class="form-control" value="{{ old('nomor_str', $dokter->nomor_str) }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
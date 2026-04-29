<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - RS PKU Muhammadiyah Wonosobo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f4f8fc; }

        .topbar {
            background: linear-gradient(to right, #003c73, #2589e6);
            color: white;
            padding: 18px 0;
        }

        .brand-title {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .brand-subtitle {
            margin-bottom: 0;
            opacity: .95;
        }

        .card-ringkas {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.06);
        }

        .nilai-ringkas {
            font-size: 30px;
            font-weight: 700;
            color: #003c73;
            margin-bottom: 6px;
        }

        .label-ringkas {
            color: #6b7280;
            margin-bottom: 0;
        }

        .menu-card,
        .table-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.06);
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card-link:hover {
            text-decoration: none;
            color: inherit;
        }

        .card-link .card-ringkas {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }

        .card-link:hover .card-ringkas {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,.12);
        }

        .card-link-disabled {
            text-decoration: none;
            color: inherit;
            display: block;
            cursor: not-allowed;
        }

        .card-link-disabled:hover {
            text-decoration: none;
            color: inherit;
        }

        .card-link-disabled .card-ringkas {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            opacity: 0.95;
        }

        .card-link-disabled:hover .card-ringkas {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(0,0,0,.10);
        }

        .tombol-menu-admin {
            min-width: 220px;
            height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
        }

        .grup-tombol-admin {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .badge-status {
            font-size: 12px;
            padding: 8px 10px;
            border-radius: 10px;
        }

        .aksi-box {
            min-width: 230px;
        }

        @media (max-width: 768px) {
            .tombol-menu-admin {
                width: 100%;
                min-width: 100%;
            }

            .grup-tombol-admin {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="topbar mb-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <div class="brand-title">Dashboard Admin RS PKU Muhammadiyah Wonosobo</div>
                <p class="brand-subtitle">Selamat datang, {{ session('admin_nama', 'Admin') }}.</p>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST" class="mt-3 mt-md-0">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">Keluar</button>
            </form>
        </div>
    </div>

    <div class="container pb-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-3 col-6 mb-3">
                <div class="card card-ringkas">
                    <div class="card-body">
                        <div class="nilai-ringkas">{{ $jumlahAdmin }}</div>
                        <p class="label-ringkas">Jumlah Admin</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="card card-ringkas">
                    <div class="card-body">
                        <div class="nilai-ringkas">{{ $jumlahPengguna }}</div>
                        <p class="label-ringkas">Pengguna</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="card card-ringkas">
                    <div class="card-body">
                        <div class="nilai-ringkas">{{ $jumlahPasien }}</div>
                        <p class="label-ringkas">Profil Pasien</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <a href="#pendaftaran-terbaru" class="card-link">
                    <div class="card card-ringkas">
                        <div class="card-body">
                            <div class="nilai-ringkas">{{ $jumlahPendaftaran }}</div>
                            <p class="label-ringkas">Pendaftaran Poli</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('admin.poliklinik.index') }}" class="card-link">
                    <div class="card card-ringkas">
                        <div class="card-body">
                            <div class="nilai-ringkas">{{ $jumlahPoli }}</div>
                            <p class="label-ringkas">Poliklinik</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="{{ route('admin.dokter.index') }}" class="card-link">
                    <div class="card card-ringkas">
                        <div class="card-body">
                            <div class="nilai-ringkas">{{ $jumlahDokter }}</div>
                            <p class="label-ringkas">Dokter</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4 mb-3">
                <a href="javascript:void(0)" class="card-link-disabled" onclick="alert('CRUD Jadwal Dokter belum dibuat ya. Nanti tinggal kita sambungkan ke route admin.jadwal.index.');">
                    <div class="card card-ringkas">
                        <div class="card-body">
                            <div class="nilai-ringkas">{{ $jumlahJadwal }}</div>
                            <p class="label-ringkas">Jadwal Dokter</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-lg-4 mb-4">
                <div class="card menu-card h-100" id="menu-admin">
                    <div class="card-body">
                        <h5 class="font-weight-bold">Menu Admin</h5>
                        <p class="text-muted">Menu ini disiapkan untuk tahap pengembangan berikutnya.</p>

                        <ul class="pl-3 mb-0">
                            <li>Kelola Data Pengguna</li>
                            <li>Kelola Profil Pasien</li>
                            <li>Kelola Poliklinik</li>
                            <li>Kelola Dokter</li>
                            <li>Kelola Jadwal Dokter</li>
                            <li>Monitoring Pendaftaran Poli</li>
                        </ul>

                        <div class="grup-tombol-admin mt-3">
                            <a href="{{ route('admin.poliklinik.index') }}" class="btn btn-primary tombol-menu-admin">
                                Kelola Poliklinik
                            </a>

                            <a href="{{ route('admin.dokter.index') }}" class="btn btn-outline-primary tombol-menu-admin">
                                Kelola Dokter
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 mb-4">
                <div class="card table-card h-100" id="pendaftaran-terbaru">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="font-weight-bold mb-0">Pendaftaran Poli Terbaru</h5>
                            <span class="badge badge-primary">{{ $jumlahPendaftaran }} data</span>
                        </div>

                        @if ($pendaftaranTerbaru->isEmpty())
                            <div class="alert alert-info mb-0">Belum ada data pendaftaran poli.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pengguna</th>
                                            <th>Poli</th>
                                            <th>Dokter</th>
                                            <th>Status</th>
                                            <th class="aksi-box">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendaftaranTerbaru as $index => $pendaftaran)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $pendaftaran->user->name ?? '-' }}</td>
                                                <td>{{ $pendaftaran->poliklinik->nama_poli ?? '-' }}</td>
                                                <td>{{ $pendaftaran->dokter->nama_dokter ?? '-' }}</td>
                                                <td>
                                                    @if ($pendaftaran->status === 'menunggu')
                                                        <span class="badge badge-secondary badge-status">MENUNGGU</span>
                                                    @elseif ($pendaftaran->status === 'dikonfirmasi')
                                                        <span class="badge badge-primary badge-status">DIKONFIRMASI</span>
                                                    @elseif ($pendaftaran->status === 'selesai')
                                                        <span class="badge badge-success badge-status">SELESAI</span>
                                                    @else
                                                        <span class="badge badge-dark badge-status">{{ strtoupper($pendaftaran->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <form action="{{ route('admin.pendaftaran.status', $pendaftaran->id) }}" method="POST" class="mb-2">
                                                        @csrf
                                                        <div class="input-group input-group-sm">
                                                            <select name="status" class="form-control">
                                                                <option value="menunggu" {{ $pendaftaran->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                                <option value="dikonfirmasi" {{ $pendaftaran->status === 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                                                <option value="selesai" {{ $pendaftaran->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                            </select>
                                                            <div class="input-group-append">
                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                            </div>
                                                        </div>
                                                    </form>

                                                    <form action="{{ route('admin.pendaftaran.destroy', $pendaftaran->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data pendaftaran ini?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm btn-block">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
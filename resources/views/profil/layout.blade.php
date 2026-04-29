<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fb;
        }

        .sidebar-card {
            border-radius: 20px;
            border: none;
        }

        .content-card {
            border-radius: 20px;
            border: none;
        }

        .menu-link {
            display: block;
            padding: 12px 16px;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .menu-link:hover {
            background-color: #e9f2ff;
            color: #0d6efd;
        }

        .menu-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .logout-btn {
            width: 100%;
            text-align: left;
            border-radius: 12px;
            padding: 12px 16px;
        }

        .logout-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 3000;
        }

        .logout-modal-overlay.show {
            display: flex;
        }

        .logout-modal-box {
            background: white;
            width: 90%;
            max-width: 380px;
            border-radius: 18px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .logout-modal-box h5 {
            margin-bottom: 10px;
            font-weight: 700;
        }

        .logout-modal-box p {
            margin-bottom: 20px;
            color: #555;
        }

        .logout-modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .logout-modal-actions button {
            min-width: 110px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card shadow-sm sidebar-card">
                <div class="card-body">
                    <h5 class="mb-4">Menu Profil</h5>

                    <a href="{{ route('profil.saya') }}"
                       class="menu-link {{ request()->routeIs('profil.saya') ? 'active' : '' }}">
                        Profil Saya
                    </a>

                    <a href="{{ route('profil.edit') }}"
                       class="menu-link {{ request()->routeIs('profil.edit') ? 'active' : '' }}">
                        Edit Profil
                    </a>

                    <a href="{{ route('profil.jadwal') }}"
                       class="menu-link {{ request()->routeIs('profil.jadwal') ? 'active' : '' }}">
                        Jadwal Saya
                    </a>

                    <a href="{{ route('profil.riwayat') }}"
                       class="menu-link {{ request()->routeIs('profil.riwayat') ? 'active' : '' }}">
                        Riwayat Pendaftaran
                    </a>

                    <a href="{{ route('profil.pengaturan') }}"
                       class="menu-link {{ request()->routeIs('profil.pengaturan') ? 'active' : '' }}">
                        Pengaturan Akun
                    </a>

                    <form id="logoutFormProfil" action="{{ route('profil.keluar') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="button" class="btn btn-danger logout-btn" onclick="openLogoutModal('logoutFormProfil')">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm content-card">
                <div class="card-body p-4">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</div>

<div id="logoutModal" class="logout-modal-overlay">
    <div class="logout-modal-box">
        <h5>Konfirmasi Keluar</h5>
        <p>Apakah kamu yakin ingin keluar?</p>

        <div class="logout-modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeLogoutModal()">Batal</button>
            <button type="button" class="btn btn-danger" onclick="submitLogoutForm()">Keluar</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let activeLogoutFormId = null;

    function openLogoutModal(formId) {
        activeLogoutFormId = formId;
        document.getElementById('logoutModal').classList.add('show');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('show');
        activeLogoutFormId = null;
    }

    function submitLogoutForm() {
        if (activeLogoutFormId) {
            document.getElementById(activeLogoutFormId).submit();
        }
    }
</script>

</body>
</html>
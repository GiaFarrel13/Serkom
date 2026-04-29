<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Kamar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body class="bg-light">

@include('partials.header')

{{-- CONTENT --}}
<div class="container mb-5" style="max-width:1980px;">

    {{-- BACK --}}
    <div class="container my-4" style="max-width:1980px;">
        <a href="{{ url()->previous() }}"
        class="d-inline-flex align-items-center text-primary font-weight-bold"
        style="text-decoration:none;">
            <i class="bi bi-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-lg mb-3">
        <div class="card-body">

            <h5 class="font-weight-bold text-primary mb-3 text-center">
                Informasi Ketersediaan Kamar
            </h5>

            <div class="form-row">
                <div class="col-6 mb-2">
                    <select id="filterKelas" class="form-control rounded-pill">
                        <option>Semua</option>
                        <option>Kelas I</option>
                        <option>Kelas II</option>
                        <option>Kelas III</option>
                    </select>
                </div>
                <div class="col-6 mb-2">
                    <select id="filterGender" class="form-control rounded-pill">
                        <option>Semua</option>
                        <option>Laki-laki</option>
                        <option>Perempuan</option>
                    </select>
                </div>
            </div>

            <button id="btnCari"
                    class="btn btn-primary btn-block rounded-pill mt-2">
                Cari Kamar
            </button>

        </div>
    </div>

    {{-- ROOM LIST --}}
    <div class="room-card card border-0 shadow-sm rounded-lg mb-3"
         data-kelas="Kelas II" data-gender="Perempuan">
        <div class="card-body d-flex align-items-center">
            <i class="bi bi-hospital text-info mr-3" style="font-size:36px;"></i>
            <div>
                <strong>Kelas II</strong><br>
                <span class="text-success font-weight-bold">
                    2 dari 4 Tempat Tidur
                </span><br>
                Jenis Kelamin: Perempuan<br>
                <small class="text-muted">
                    Fasilitas: AC, Kamar Mandi Dalam
                </small>
            </div>
        </div>
    </div>

    <div class="room-card card border-0 shadow-sm rounded-lg mb-3"
         data-kelas="Kelas I" data-gender="Perempuan">
        <div class="card-body d-flex align-items-center">
            <i class="bi bi-hospital text-danger mr-3" style="font-size:36px;"></i>
            <div>
                <strong>Kelas I</strong><br>
                <span class="text-danger font-weight-bold">
                    Penuh
                </span><br>
                Jenis Kelamin: Perempuan<br>
                <small class="text-muted">
                    Fasilitas: AC, Kamar Mandi Dalam
                </small>
            </div>
        </div>
    </div>

    <div class="room-card card border-0 shadow-sm rounded-lg mb-3"
         data-kelas="Kelas II" data-gender="Laki-laki">
        <div class="card-body d-flex align-items-center">
            <i class="bi bi-hospital text-info mr-3" style="font-size:36px;"></i>
            <div>
                <strong>Kelas II</strong><br>
                <span class="text-success font-weight-bold">
                    2 dari 4 Tempat Tidur
                </span><br>
                Jenis Kelamin: Laki-laki<br>
                <small class="text-muted">
                    Fasilitas: AC, Kamar Mandi Dalam
                </small>
            </div>
        </div>
    </div>

    <div class="room-card card border-0 shadow-sm rounded-lg mb-3"
         data-kelas="Kelas III" data-gender="Perempuan">
        <div class="card-body d-flex align-items-center">
            <i class="bi bi-hospital text-danger mr-3" style="font-size:36px;"></i>
            <div>
                <strong>Kelas III</strong><br>
                <span class="text-danger font-weight-bold">
                    Penuh
                </span><br>
                Jenis Kelamin: Perempuan<br>
                <small class="text-muted">
                    Fasilitas: AC, Kamar Mandi Dalam
                </small>
            </div>
        </div>
    </div>

</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById("btnCari").addEventListener("click", function () {
        const filterKelas = document.getElementById("filterKelas").value;
        const filterGender = document.getElementById("filterGender").value;
        const rooms = document.querySelectorAll(".room-card");

        rooms.forEach(room => {
            const kelas = room.getAttribute("data-kelas");
            const gender = room.getAttribute("data-gender");

            const matchKelas = (filterKelas === "Semua" || kelas === filterKelas);
            const matchGender = (filterGender === "Semua" || gender === filterGender);

            room.style.display = (matchKelas && matchGender) ? "block" : "none";
        });
    });
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Vaksinasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body class="bg-light">

@include('partials.header')

{{-- BACK --}}
<div class="container my-4" style="max-width: 1980px;">
    <a href="{{ url()->previous() }}"
       class="d-inline-flex align-items-center text-primary font-weight-bold"
       style="text-decoration:none;">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

    <div class="container my-4" style="max-width: 420px;">

    {{-- CARD --}}
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body">

            <h5 class="text-center font-weight-bold text-primary mb-4">
                Pendaftaran Vaksinasi
            </h5>

            {{-- JENIS VAKSIN --}}
            <div class="form-group">
                <label class="font-weight-bold">Jenis Vaksinasi</label>
                <select id="jenisVaksin" class="form-control">
                    <option value="">-- Pilih Vaksinasi --</option>
                    <option>Influenza</option>
                    <option>Tetanus</option>
                    <option>Difteri</option>
                    <option>Pertusis (Tdap/Td)</option>
                    <option>Cacar Air (Varisela)</option>
                    <option>Campak</option>
                    <option>Gondongan</option>
                    <option>Rubella (MMR)</option>
                    <option>Vaksinasi Covid-19</option>
                </select>
            </div>

            {{-- TANGGAL --}}
            <div class="form-group">
                <label class="font-weight-bold">Pilih Tanggal</label>
                <input type="date" id="tanggal" class="form-control">
            </div>

            {{-- WAKTU --}}
            <div class="form-group">
                <label class="font-weight-bold">Pilih Waktu</label>
                <input type="time" id="waktu" class="form-control">
            </div>

            {{-- SYARAT --}}
            <div class="mt-3">
                <label class="font-weight-bold d-block mb-2">
                    Syarat Pendaftaran
                </label>

                <div class="custom-control custom-checkbox mb-2">
                    <input type="checkbox" class="custom-control-input syarat" id="syarat1">
                    <label class="custom-control-label" for="syarat1">
                        Berusia 18 tahun ke atas
                    </label>
                </div>

                <div class="custom-control custom-checkbox mb-2">
                    <input type="checkbox" class="custom-control-input syarat" id="syarat2">
                    <label class="custom-control-label" for="syarat2">
                        Membawa kartu identitas
                    </label>
                </div>

                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input syarat" id="syarat3">
                    <label class="custom-control-label" for="syarat3">
                        Membawa kartu vaksinasi (jika ada)
                    </label>
                </div>
            </div>

            {{-- BUTTON --}}
            <button id="btnLanjut"
                    class="btn btn-primary btn-block mt-4 rounded-pill"
                    disabled>
                Lanjut
            </button>

        </div>
    </div>
</div>

{{-- POPUP --}}
<div class="modal fade" id="popupBerhasil" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">

            <img src="{{ asset('assets/logo berhasil.png') }}"
                 style="width:80px;"
                 class="mx-auto mb-3">

            <h5 class="font-weight-bold text-primary">
                Pendaftaran Berhasil
            </h5>

            <p class="text-muted mb-4">
                Data vaksinasi Anda telah tersimpan
            </p>

            <a href="{{ route('antrian.vaksin') }}"
               class="btn btn-primary rounded-pill px-4">
                Lihat Antrian Vaksin
            </a>

        </div>
    </div>
</div>

@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const syarat = document.querySelectorAll('.syarat');
    const btnLanjut = document.getElementById('btnLanjut');
    const jenisVaksin = document.getElementById('jenisVaksin');
    const tanggal = document.getElementById('tanggal');
    const waktu = document.getElementById('waktu');

    function validasi() {
        const semuaSyarat = [...syarat].every(cb => cb.checked);
        const lengkap = jenisVaksin.value && tanggal.value && waktu.value;
        btnLanjut.disabled = !(semuaSyarat && lengkap);
    }

    syarat.forEach(cb => cb.addEventListener('change', validasi));
    jenisVaksin.addEventListener('change', validasi);
    tanggal.addEventListener('change', validasi);
    waktu.addEventListener('change', validasi);

    btnLanjut.addEventListener('click', () => {
        // simpan data
        localStorage.setItem('jenisVaksin', jenisVaksin.value);
        localStorage.setItem('tanggal', tanggal.value);
        localStorage.setItem('waktu', waktu.value);

        // tampilkan popup
        $('#popupBerhasil').modal('show');
    });
</script>

</body>
</html>

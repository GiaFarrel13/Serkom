<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panggilan Darurat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #4da3ff, #1e5fa8); min-height: 100vh; display: flex; flex-direction: column;">

    {{-- CONTENT --}}
    <div class="container-fluid flex-grow-1 d-flex align-items-center justify-content-center">

        <div class="container py-5">

            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="p-5 text-center rounded-4 shadow"
                         style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px);">

                        {{-- HEADER --}}
                        <div class="d-flex align-items-center mb-4 text-white">
                            <img src="{{ asset('assets/logo pku.png') }}" width="90" class="me-3">
                            <div class="text-start">
                                <div>RS PKU</div>
                                <div class="fw-bold">MUHAMMADIYAH</div>
                                <div>WONOSOBO</div>
                            </div>
                        </div>

                        {{-- TITLE --}}
                        <h1 class="fw-bold text-white mb-3" style="font-size: 2.8rem;">
                            Butuh Bantuan Darurat?
                        </h1>

                        <p class="text-white mb-4 mx-auto" style="max-width: 700px; font-size: 1.2rem;">
                            Fitur ini ditujukan untuk keadaan gawat darurat.
                            Anda dapat langsung menghubungi layanan darurat
                            RS PKU Muhammadiyah Wonosobo.
                        </p>

                        {{-- ICON --}}
                        <div class="mb-4">
                            <img src="{{ asset('assets/ambulance.png') }}" class="img-fluid" style="max-width: 250px;">
                        </div>

                        {{-- BUTTON --}}
                        <div class="d-flex flex-column flex-md-row justify-content-center gap-3">

                            {{-- CALL --}}
                            <a href="tel:02814444"
                               class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow">
                                📞 Hubungi Sekarang
                            </a>

                            {{-- CANCEL --}}
                            <a href="{{ route('home') }}"
                               class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow">
                                Batal
                            </a>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- FOOTER --}}
    @include('partials.footer')

</body>
</html>

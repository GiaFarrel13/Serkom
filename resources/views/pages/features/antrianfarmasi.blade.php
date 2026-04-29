<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrian Farmasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body class="bg-light">

@include('partials.header')

{{-- BACK --}}
<div class="container my-4" style="max-width:1980px;">
    <a href="{{ url()->previous() }}"
       class="d-inline-flex align-items-center text-primary font-weight-bold"
       style="text-decoration:none;">
        <i class="bi bi-arrow-left mr-2"></i> Kembali
    </a>
</div>

{{-- HEADER --}}
<div class="container text-center mb-4">
    <h3 class="font-weight-bold text-primary">Antrian Farmasi</h3>
    <p class="text-muted mb-0">RS PKU Muhammadiyah Wonosobo</p>
</div>

{{-- MEJA --}}
<div class="container mb-4">
    <div class="row justify-content-center">

        {{-- MEJA 1 --}}
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow-sm rounded-lg meja-card" id="meja1">
                <div class="card-body">
                    <h5 class="font-weight-bold border-bottom pb-2">Meja 1</h5>
                    <div class="mt-3">
                        <small>Sekarang</small>
                        <h2 id="current1">-</h2>
                    </div>
                    <div class="mt-2">
                        <small>Berikutnya</small>
                        <div id="next1"></div>
                    </div>
                    <div class="mt-2">
                        <small class="text-warning">Skipped</small>
                        <div id="skipped1">-</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MEJA 2 --}}
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow-sm rounded-lg meja-card" id="meja2">
                <div class="card-body">
                    <h5 class="font-weight-bold border-bottom pb-2">Meja 2</h5>
                    <div class="mt-3">
                        <small>Sekarang</small>
                        <h2 id="current2">-</h2>
                    </div>
                    <div class="mt-2">
                        <small>Berikutnya</small>
                        <div id="next2"></div>
                    </div>
                    <div class="mt-2">
                        <small class="text-warning">Skipped</small>
                        <div id="skipped2">-</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MEJA 3 --}}
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary shadow-sm rounded-lg meja-card" id="meja3">
                <div class="card-body">
                    <h5 class="font-weight-bold border-bottom pb-2">Meja 3</h5>
                    <div class="mt-3">
                        <small>Sekarang</small>
                        <h2 id="current3">-</h2>
                    </div>
                    <div class="mt-2">
                        <small>Berikutnya</small>
                        <div id="next3"></div>
                    </div>
                    <div class="mt-2">
                        <small class="text-warning">Skipped</small>
                        <div id="skipped3">-</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- REFRESH --}}
    <div class="text-center mt-3">
        <button id="refreshBtn" class="btn btn-primary rounded-pill px-4">
            Refresh
        </button>
        <p class="text-muted mt-2" style="font-size:13px;">
            Lakukan refresh secara berkala untuk mengetahui giliran Anda
        </p>
    </div>
</div>

{{-- POPUP --}}
<div id="popupMessage"
     class="position-fixed text-white px-3 py-2 rounded"
     style="bottom:20px; left:50%; transform:translateX(-50%);
            background:rgba(0,0,0,0.85); display:none;">
</div>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function generateQueue(prefix, count) {
        return Array.from({length: count}, (_, i) =>
            prefix + String(i + 1).padStart(2, '0')
        );
    }

    const mejaQueues = {
        1: { list: generateQueue('A', 10), skipped: [], index: 0 },
        2: { list: generateQueue('B', 10), skipped: [], index: 0 },
        3: { list: generateQueue('C', 10), skipped: [], index: 0 }
    };

    function renderAll() {
        for (let m = 1; m <= 3; m++) {
            const mq = mejaQueues[m];
            document.getElementById(`current${m}`).textContent = mq.list[mq.index] || '-';
            document.getElementById(`next${m}`).innerHTML =
                mq.list.slice(mq.index + 1, mq.index + 4)
                    .map(n => `<span class="badge badge-light mr-1">${n}</span>`)
                    .join('');
            document.getElementById(`skipped${m}`).textContent =
                mq.skipped.length ? mq.skipped.join(', ') : '-';
        }
    }

    function showPopup(msg) {
        const popup = document.getElementById('popupMessage');
        popup.textContent = msg;
        popup.style.display = 'block';
        setTimeout(() => popup.style.display = 'none', 2000);
    }

    document.getElementById('refreshBtn').addEventListener('click', () => {
        const mejaRandom = Math.floor(Math.random() * 3) + 1;
        const mq = mejaQueues[mejaRandom];

        document.querySelectorAll('.meja-card')
            .forEach(el => el.classList.remove('shadow-lg'));

        document.getElementById(`meja${mejaRandom}`)
            .classList.add('shadow-lg');

        if (mq.index < mq.list.length - 1) {
            if (Math.random() < 0.3 && mq.index < mq.list.length - 2) {
                mq.skipped.push(mq.list[mq.index + 1]);
                mq.index += 2;
            } else {
                mq.index++;
            }
        } else {
            showPopup(`Antrian Meja ${mejaRandom} telah habis`);
        }

        renderAll();
    });

    renderAll();
</script>

</body>
</html>

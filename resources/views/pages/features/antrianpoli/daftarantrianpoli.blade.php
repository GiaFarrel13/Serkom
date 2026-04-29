<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monitor Antrian Poli</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        /* ===== PAGE WRAPPER ===== */
        .page {
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px 80px;
        }

        /* ===== CARD ===== */
        .card {
            width: 100%;
            max-width: 720px;
            background: #ffffff;
            border-radius: 20px;
            padding: 36px 28px;
            box-shadow: 0 14px 32px rgba(0,0,0,0.12);
            text-align: center;
        }

        .title {
            font-size: clamp(22px, 4.5vw, 32px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .subtitle {
            font-size: 15px;
            color: #64748b;
            margin-bottom: 28px;
        }

        /* ===== CUSTOM SELECT ===== */
        .custom-select {
            position: relative;
            max-width: 520px;
            margin: 0 auto;
        }

        .select-toggle {
            width: 100%;
            background: #f9fafb;
            border-radius: 999px;
            padding: 18px 22px;
            border: 1px solid #e5e7eb;
            font-size: 17px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .select-toggle:hover {
            background: #f1f5f9;
        }

        .select-toggle span:last-child {
            font-size: 20px;
            color: #475569;
        }

        .options {
            position: absolute;
            top: calc(100% + 12px);
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            padding: 10px;
            list-style: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.18);
            max-height: 300px;
            overflow-y: auto;
            display: none;
            z-index: 10;
        }

        .options.show {
            display: block;
        }

        .options li {
            padding: 14px 16px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .options li:hover {
            background: #e0f2fe;
        }

        .options li.active {
            background: #bae6fd;
            color: #075985;
        }

        /* ===== BACK BUTTON ===== */
        .back {
            position: fixed;
            left: 20px;
            bottom: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .back:hover {
            transform: translateY(-2px);
        }

        .back img {
            width: 28px;
            height: 28px;
        }
    </style>
</head>
<body>

{{-- HEADER --}}
@include('partials.header')

<div class="page">
    <main class="card">
        <div class="title">
            Monitor Antrian Poli
        </div>
        <div class="subtitle">
            Rumah Sakit PKU Muhammadiyah Wonosobo
        </div>

        <div class="custom-select" id="dokterSelect">
            <button class="select-toggle" id="selectToggle" type="button">
                <span id="selectedText">— Pilih Dokter —</span>
                <span>▾</span>
            </button>

            <ul class="options" id="optionsList">
                <li data-value="drdoom">dr. Doom Sujatmiko</li>
                <li data-value="drbruce">dr. Bruce Wiyono</li>
                <li data-value="drstrange">dr. Strange Prawiro</li>
                <li data-value="drxavier">dr. Xavier Waluyo</li>
                <li data-value="drhank">dr. Hank Sutrisno</li>
            </ul>
        </div>
    </main>
</div>

<button class="back" onclick="window.history.back()">
    <img src="{{ asset('assets/logo kembali.png') }}" alt="Kembali">
</button>

{{-- FOOTER --}}
@include('partials.footer')

<script>
(() => {
    const toggle = document.getElementById('selectToggle');
    const options = document.getElementById('optionsList');
    const selectedText = document.getElementById('selectedText');

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        options.classList.toggle('show');
    });

    options.addEventListener('click', (e) => {
        const li = e.target.closest('li');
        if (!li) return;

        selectedText.innerText = li.innerText;
        [...options.children].forEach(x => x.classList.remove('active'));
        li.classList.add('active');

        setTimeout(() => {
            window.location.href =
                "{{ route('antrian.dokter') }}?dokter=" + li.dataset.value;
        }, 250);
    });

    document.addEventListener('click', () => {
        options.classList.remove('show');
    });
})();
</script>

</body>
</html>

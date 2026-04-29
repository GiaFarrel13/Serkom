<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Antrian Dokter</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        /* ===== PAGE ===== */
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
            border-radius: 22px;
            padding: 34px 28px;
            box-shadow: 0 16px 36px rgba(0,0,0,0.14);
            text-align: center;
        }

        .doctor-photo {
            display: flex;
            justify-content: center;
            margin-bottom: 16px;
        }

        .doctor-photo img {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e5e7eb;
        }

        .title {
            font-size: clamp(22px, 5vw, 30px);
            font-weight: 800;
            margin-bottom: 4px;
            color: #0f172a;
        }

        .subtitle {
            font-size: 16px;
            color: #475569;
            margin-bottom: 28px;
        }

        /* ===== QUEUE ===== */
        .queue-section {
            margin-bottom: 22px;
        }

        .queue-section h3 {
            font-size: 15px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 6px;
        }

        .number {
            font-size: 44px;
            font-weight: 800;
            color: #2563eb;
        }

        #next {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        #next span {
            background: #e0f2fe;
            color: #075985;
            padding: 6px 12px;
            border-radius: 10px;
            font-weight: 700;
            min-width: 60px;
        }

        /* ===== REFRESH ===== */
        .refresh-btn {
            margin-top: 10px;
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .refresh-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .refresh-note {
            margin-top: 8px;
            font-size: 13px;
            color: #64748b;
        }

        /* ===== POPUP ===== */
        .popup {
            position: fixed;
            bottom: 90px;
            left: 50%;
            transform: translateX(-50%);
            background: #0f172a;
            color: #fff;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .popup.show {
            opacity: 1;
        }

        /* ===== BACK ===== */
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

        <div class="doctor-photo">
            <img src="{{ asset('assets/dokter.png') }}" alt="Dokter">
        </div>

        <div class="title" id="poliNama">Poli Umum</div>
        <div class="subtitle" id="dokterNama">dr. Doom Sujatmiko</div>

        <div class="queue-section">
            <h3>Pasien Sekarang</h3>
            <div id="current" class="number">-</div>
        </div>

        <div class="queue-section">
            <h3>Pasien Berikutnya</h3>
            <div id="next"></div>
        </div>

        <button class="refresh-btn" id="refreshBtn">Refresh</button>
        <div class="refresh-note">
            Lakukan refresh secara berkala untuk melihat giliran Anda
        </div>

    </main>
</div>

<button class="back" onclick="window.history.back()">
    <img src="{{ asset('assets/logo kembali.png') }}" alt="Kembali">
</button>

<div class="popup" id="popupMessage">Tidak ada antrian</div>

{{-- FOOTER --}}
@include('partials.footer')

<script>
    function formatQueue(number) {
        return 'A' + String(number).padStart(3, '0');
    }

    const queueNumbers = Array.from({ length: 15 }, (_, i) => formatQueue(i + 1));
    let currentIndex = 0;

    function renderQueue() {
        document.getElementById("current").textContent =
            queueNumbers[currentIndex] || "-";

        const nextQueue = queueNumbers.slice(currentIndex + 1, currentIndex + 6);
        document.getElementById("next").innerHTML =
            nextQueue.map(num => `<span>${num}</span>`).join("");
    }

    function showPopup(message) {
        const popup = document.getElementById("popupMessage");
        popup.textContent = message;
        popup.classList.add("show");
        setTimeout(() => popup.classList.remove("show"), 2000);
    }

    document.getElementById("refreshBtn").addEventListener("click", () => {
        if (currentIndex < queueNumbers.length - 1) {
            currentIndex++;
            renderQueue();
        } else {
            showPopup("Tidak ada antrian");
        }
    });

    renderQueue();
</script>

</body>
</html>
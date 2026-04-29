<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Pembayaran</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        h2 {
            color: #0f4c81;
            text-align: center;
            margin-bottom: 24px;
        }

        .payment-wrapper {
            max-width: 420px;
            margin: 24px auto 48px;
            background: #fff;
            padding: 24px;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
        }

        .payment-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 2px solid #e0e0e0;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 14px;
            cursor: pointer;
            transition: .2s ease;
            background: #fff;
        }

        .payment-option.selected {
            border-color: #0f4c81;
            background-color: #eaf2f9;
        }

        .payment-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .payment-option img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .payment-text {
            font-size: 14px;
            line-height: 1.2;
        }

        input[type="radio"] {
            transform: scale(1.3);
            accent-color: #0f4c81;
        }

        .btn-container {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            border: none;
        }

        .btn-back {
            background: #fff;
            border: 2px solid #0f4c81;
            color: #0f4c81;
        }

        .btn-order {
            background: #0f4c81;
            color: #fff;
        }

        /* SUCCESS */
        #success-screen {
            display: none;
            text-align: center;
            padding: 48px 24px;
        }

        #success-screen img {
            width: 80px;
            margin-bottom: 16px;
        }

        #success-screen h2 {
            margin-bottom: 8px;
        }

        .btn-home {
            margin-top: 24px;
            background-color: #0f4c81;
            color: #fff;
            padding: 12px 24px;
            border-radius: 14px;
            font-size: 15px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

@include('partials.header')

{{-- PILIH METODE --}}
<div id="payment-screen" class="payment-wrapper">
    <h2>Pilih Metode Pembayaran</h2>

    <label class="payment-option">
        <div class="payment-left">
            <img src="{{ asset('assets/logo va.png') }}" alt="VA">
            <div class="payment-text">
                Virtual Account<br>
                <small>Transfer Bank</small>
            </div>
        </div>
        <input type="radio" name="payment" value="va">
    </label>

    <label class="payment-option">
        <div class="payment-left">
            <img src="{{ asset('assets/logo kartu kredit.png') }}" alt="Kartu Kredit">
            <div class="payment-text">
                Kartu Kredit / Debit
            </div>
        </div>
        <input type="radio" name="payment" value="credit">
    </label>

    <label class="payment-option">
        <div class="payment-left">
            <img src="{{ asset('assets/logo e wallet.png') }}" alt="E-Wallet">
            <div class="payment-text">
                E-Wallet<br>
                <small>OVO, GoPay, DANA</small>
            </div>
        </div>
        <input type="radio" name="payment" value="ewallet">
    </label>

    <div class="btn-container">
        <button class="btn btn-back" onclick="window.location.href='{{ url()->previous() }}'">
            Kembali
        </button>
        <button class="btn btn-order" onclick="goToSuccess()">
            Pesan Sekarang
        </button>
    </div>
</div>

{{-- SUCCESS --}}
<div id="success-screen">
    <img src="{{ asset('assets/logo berhasil.png') }}" alt="Berhasil">
    <h2>Pembayaran Berhasil</h2>
    <p>Terima kasih, pesanan Anda telah diterima.</p>

    <button class="btn-home" onclick="window.location.href='{{ route('home') }}'">
        Kembali ke Beranda
    </button>
</div>

@include('partials.footer')

<script>
    document.querySelectorAll('.payment-option').forEach(option => {
        option.addEventListener('click', function () {
            document.querySelectorAll('.payment-option')
                .forEach(opt => opt.classList.remove('selected'));

            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    function goToSuccess() {
        const selected = document.querySelector('input[name="payment"]:checked');
        if (!selected) {
            alert('Silakan pilih metode pembayaran terlebih dahulu');
            return;
        }

        // NOTE:
        // nanti ini diganti submit form ke backend
        document.getElementById('payment-screen').style.display = 'none';
        document.getElementById('success-screen').style.display = 'block';
    }
</script>

</body>
</html>

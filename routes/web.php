<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Pengguna\ProfilController;
use App\Http\Controllers\Admin\PoliklinikController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\PendaftaranPoliController;

/*
|--------------------------------------------------------------------------
| AUTH (sebelum login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('auth.landing');
})->name('landing');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/daftar', function () {
    return view('auth.daftar');
})->name('daftar');

Route::get('/lupa-password', function () {
    return view('auth.lupa-password');
})->name('lupa.password');

/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.proses');
    });

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/poliklinik', [PoliklinikController::class, 'index'])->name('poliklinik.index');
        Route::get('/poliklinik/tambah', [PoliklinikController::class, 'create'])->name('poliklinik.create');
        Route::post('/poliklinik/simpan', [PoliklinikController::class, 'store'])->name('poliklinik.store');
        Route::get('/poliklinik/{id}/edit', [PoliklinikController::class, 'edit'])->name('poliklinik.edit');
        Route::post('/poliklinik/{id}/update', [PoliklinikController::class, 'update'])->name('poliklinik.update');
        Route::post('/poliklinik/{id}/hapus', [PoliklinikController::class, 'destroy'])->name('poliklinik.destroy');

        Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
        Route::get('/dokter/tambah', [DokterController::class, 'create'])->name('dokter.create');
        Route::post('/dokter/simpan', [DokterController::class, 'store'])->name('dokter.store');
        Route::get('/dokter/{id}/edit', [DokterController::class, 'edit'])->name('dokter.edit');
        Route::post('/dokter/{id}/update', [DokterController::class, 'update'])->name('dokter.update');
        Route::post('/dokter/{id}/hapus', [DokterController::class, 'destroy'])->name('dokter.destroy');

        Route::post('/pendaftaran-poli/{id}/status', [AdminDashboardController::class, 'updateStatus'])->name('pendaftaran.status');
        Route::post('/pendaftaran-poli/{id}/hapus', [AdminDashboardController::class, 'destroyPendaftaran'])->name('pendaftaran.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| TRANSISI SETELAH LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/berhasil-masuk', function () {
    return view('auth.berhasilmasuk');
})->name('berhasilmasuk');

/*
|--------------------------------------------------------------------------
| PAGES (setelah login)
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    return view('pages.home');
})->name('home');

Route::get('/panggilan-darurat', function () {
    return view('pages.panggilandarurat');
})->name('panggilan.darurat');

Route::get('/metode-pembayaran', function () {
    return view('pages.metodepembayaran');
})->name('metode.pembayaran');

/*
|--------------------------------------------------------------------------
| FEATURES
|--------------------------------------------------------------------------
*/
Route::get('/jadwal-dokter', function () {
    return view('pages.features.jadwaldokter');
})->name('jadwal.dokter');

Route::get('/pendaftaran-poli', [PendaftaranPoliController::class, 'create'])->name('pendaftaran.poli');
Route::post('/pendaftaran-poli', [PendaftaranPoliController::class, 'store'])->name('pendaftaran.poli.store');

Route::get('/konfirmasi-poli', function () {
    return view('pages.features.poli.konfirmasipoli');
})->name('konfirmasi.poli');

Route::get('/konfirmasi-poli-berhasil', function () {
    return view('pages.features.poli.konfirmasipoliberhasil');
})->name('konfirmasi.poli.berhasil');

Route::get('/antrian-poli', [PendaftaranPoliController::class, 'infoAntrian'])->name('antrian.poli');

Route::get('/daftar-antrian-poli', function () {
    return view('pages.features.antrianpoli.daftarantrianpoli');
})->name('daftar.antrian.poli');

Route::get('/antrian-dokter', function () {
    return view('pages.features.antrianpoli.antriandokter');
})->name('antrian.dokter');

Route::get('/pendaftaran-mcu', function () {
    return view('pages.features.pendaftaranmcu');
})->name('pendaftaran.mcu');

Route::get('/paket-layanan-mcu', function () {
    return view('pages.features.mcu.paketlayananmcu');
})->name('paket.layanan.mcu');

Route::get('/detail-paket-layanan-mcu', function () {
    return view('pages.features.mcu.detailpaketlayananmcu');
})->name('detail.paket.layanan.mcu');

Route::get('/pendaftaran-vaksin', function () {
    return view('pages.features.pendaftaranvaksin');
})->name('pendaftaran.vaksin');

Route::get('/antrian-vaksin', function () {
    return view('pages.features.vaksin.antrianvaksin');
})->name('antrian.vaksin');

Route::get('/info-kamar', function () {
    return view('pages.features.infokamar');
})->name('info.kamar');

Route::get('/antrian-farmasi', function () {
    return view('pages.features.antrianfarmasi');
})->name('antrian.farmasi');

/*
|--------------------------------------------------------------------------
| PROFIL PENGGUNA
|--------------------------------------------------------------------------
*/
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'profilSaya'])->name('saya');
    Route::get('/edit', [ProfilController::class, 'editProfil'])->name('edit');
    Route::post('/update', [ProfilController::class, 'updateProfil'])->name('update');
    Route::get('/jadwal-saya', [ProfilController::class, 'jadwalSaya'])->name('jadwal');
    Route::get('/riwayat-pendaftaran', [ProfilController::class, 'riwayatPendaftaran'])->name('riwayat');
    Route::get('/pengaturan-akun', [ProfilController::class, 'pengaturanAkun'])->name('pengaturan');
    Route::post('/update-password', [ProfilController::class, 'updatePassword'])->name('updatePassword');
    Route::post('/keluar', [ProfilController::class, 'keluar'])->name('keluar');
});
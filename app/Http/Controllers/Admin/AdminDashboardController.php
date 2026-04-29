<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\PendaftaranPoli;
use App\Models\Poliklinik;
use App\Models\ProfilPengguna;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $jumlahAdmin = User::where('role', 'admin')->count();
        $jumlahPengguna = User::where('role', 'user')->count();
        $jumlahPasien = ProfilPengguna::count();
        $jumlahPoli = Poliklinik::count();
        $jumlahDokter = Dokter::count();
        $jumlahJadwal = JadwalDokter::count();
        $jumlahPendaftaran = PendaftaranPoli::count();

        $pendaftaranTerbaru = PendaftaranPoli::with(['user', 'poliklinik', 'dokter'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahAdmin',
            'jumlahPengguna',
            'jumlahPasien',
            'jumlahPoli',
            'jumlahDokter',
            'jumlahJadwal',
            'jumlahPendaftaran',
            'pendaftaranTerbaru'
        ));
    }

    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:menunggu,dikonfirmasi,selesai',
        ]);

        $pendaftaran = PendaftaranPoli::findOrFail($id);
        $pendaftaran->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroyPendaftaran($id): RedirectResponse
    {
        $pendaftaran = PendaftaranPoli::findOrFail($id);
        $pendaftaran->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data pendaftaran poli berhasil dihapus.');
    }
}
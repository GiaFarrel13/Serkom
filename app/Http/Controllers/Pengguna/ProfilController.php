<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ProfilPengguna;
use App\Models\PendaftaranPoli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function profilSaya()
    {
        $user = User::with('profilPengguna')->first();
        $profil = $user?->profilPengguna;

        return view('profil.profil-saya', compact('user', 'profil'));
    }

    public function editProfil()
    {
        $user = User::with('profilPengguna')->first();
        $profil = $user?->profilPengguna;

        return view('profil.edit-profil', compact('user', 'profil'));
    }

    public function updateProfil(Request $request)
    {
        $user = User::first();

        if (!$user) {
            return back()->with('error', 'Data pengguna tidak ditemukan.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'nomor_telepon' => 'nullable|string|max:20',
            'nik' => 'nullable|string|max:30',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'golongan_darah' => 'nullable|string|max:5',
            'nomor_rekam_medis' => 'nullable|string|max:50',
        ]);

        $user->update([
            'name' => $request->name,
        ]);

        ProfilPengguna::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nomor_telepon' => $request->nomor_telepon,
                'nik' => $request->nik,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'golongan_darah' => $request->golongan_darah,
                'nomor_rekam_medis' => $request->nomor_rekam_medis,
            ]
        );

        return redirect()->route('profil.saya')->with('success', 'Profil berhasil diperbarui.');
    }

    public function jadwalSaya()
    {
        $user = User::first();

        $pendaftaran = PendaftaranPoli::with(['poliklinik', 'dokter', 'jadwalDokter'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profil.jadwal-saya', compact('pendaftaran'));
    }

    public function riwayatPendaftaran()
    {
        $user = User::first();

        $pendaftaran = PendaftaranPoli::with(['poliklinik', 'dokter', 'jadwalDokter'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profil.riwayat-pendaftaran', compact('pendaftaran'));
    }

    public function pengaturanAkun()
    {
        $user = User::first();

        return view('profil.pengaturan-akun', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $user = User::first();

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|same:konfirmasi_password',
            'konfirmasi_password' => 'required',
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function keluar()
{
    return redirect()->route('login');
}
}
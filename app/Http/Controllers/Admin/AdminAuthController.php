<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View
    {
        if (session('admin_logged_in')) {
            return view('admin.dashboard', $this->dashboardData());
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $admin = User::where('email', $validated['email'])
            ->where('role', 'admin')
            ->first();

        if (! $admin || ! Hash::check($validated['password'], $admin->password)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'login' => 'Email admin atau kata sandi tidak sesuai.',
                ]);
        }

        session([
            'admin_logged_in' => true,
            'admin_id' => $admin->id,
            'admin_nama' => $admin->name,
            'admin_email' => $admin->email,
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk sebagai admin.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'admin_logged_in',
            'admin_id',
            'admin_nama',
            'admin_email',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari halaman admin.');
    }

    private function dashboardData(): array
    {
        return [
            'jumlahAdmin' => User::where('role', 'admin')->count(),
            'jumlahPengguna' => User::where('role', 'user')->count(),
            'jumlahPasien' => \App\Models\ProfilPengguna::count(),
            'jumlahPoli' => \App\Models\Poliklinik::count(),
            'jumlahDokter' => \App\Models\Dokter::count(),
            'jumlahJadwal' => \App\Models\JadwalDokter::count(),
            'jumlahPendaftaran' => \App\Models\PendaftaranPoli::count(),
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\PendaftaranPoli;
use App\Models\Poliklinik;
use App\Models\ProfilPengguna;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranPoliController extends Controller
{
    public function create(): View
    {
        $poliklinik = Poliklinik::orderBy('nama_poli')->get();
        $dokter = Dokter::orderBy('nama_dokter')->get();

        return view('pages.features.pendaftaranpoli', compact('poliklinik', 'dokter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'poliklinik_id' => 'required|exists:poliklinik,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_kunjungan' => 'required|date',
            'jam_kunjungan' => 'required',
            'penjamin' => 'required|string|max:50',
            'keluhan' => 'nullable|string',
        ]);

        $profil = ProfilPengguna::first();
        $user = $profil ? User::find($profil->user_id) : User::first();

        $jumlahHariIni = PendaftaranPoli::whereDate('tanggal_kunjungan', $request->tanggal_kunjungan)->count();
        $nomorAntrian = 'A' . str_pad($jumlahHariIni + 1, 3, '0', STR_PAD_LEFT);

        PendaftaranPoli::create([
            'user_id' => $user?->id,
            'profil_pengguna_id' => $profil?->id,
            'poliklinik_id' => $request->poliklinik_id,
            'dokter_id' => $request->dokter_id,
            'jadwal_dokter_id' => null,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'jam_kunjungan' => $request->jam_kunjungan,
            'penjamin' => $request->penjamin,
            'keluhan' => $request->keluhan,
            'nomor_antrian' => $nomorAntrian,
            'status' => 'menunggu',
        ]);

        return redirect()->route('antrian.poli');
    }

    public function infoAntrian(): View
    {
        $pendaftaran = PendaftaranPoli::with(['user', 'profilPengguna', 'poliklinik', 'dokter'])
            ->latest()
            ->first();

        return view('pages.features.infoantrianpoli', compact('pendaftaran'));
    }
}
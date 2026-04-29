<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poliklinik;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $dokter = Dokter::with('poliklinik')->latest()->get();

        return view('admin.dokter.index', compact('dokter'));
    }

    public function create()
    {
        $poliklinik = Poliklinik::where('aktif', 1)->orderBy('nama_poli')->get();

        return view('admin.dokter.create', compact('poliklinik'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'poliklinik_id' => 'required|exists:poliklinik,id',
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'nullable|string|max:255',
            'nomor_str' => 'nullable|string|max:255',
        ]);

        Dokter::create([
            'poliklinik_id' => $request->poliklinik_id,
            'nama_dokter' => $request->nama_dokter,
            'spesialisasi' => $request->spesialisasi,
            'nomor_str' => $request->nomor_str,
            'aktif' => 1,
        ]);

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);
        $poliklinik = Poliklinik::where('aktif', 1)->orderBy('nama_poli')->get();

        return view('admin.dokter.edit', compact('dokter', 'poliklinik'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'poliklinik_id' => 'required|exists:poliklinik,id',
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'nullable|string|max:255',
            'nomor_str' => 'nullable|string|max:255',
        ]);

        $dokter = Dokter::findOrFail($id);

        $dokter->update([
            'poliklinik_id' => $request->poliklinik_id,
            'nama_dokter' => $request->nama_dokter,
            'spesialisasi' => $request->spesialisasi,
            'nomor_str' => $request->nomor_str,
        ]);

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);
        $dokter->delete();

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
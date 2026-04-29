<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poliklinik;
use Illuminate\Http\Request;

class PoliklinikController extends Controller
{
    public function index()
    {
        $poliklinik = Poliklinik::latest()->get();

        return view('admin.poliklinik.index', compact('poliklinik'));
    }

    public function create()
    {
        return view('admin.poliklinik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_poli' => 'required|string|max:255',
        ]);

        Poliklinik::create([
            'nama_poli' => $request->nama_poli,
            'deskripsi' => null,
            'aktif' => 1,
        ]);

        return redirect()->route('admin.poliklinik.index')
            ->with('success', 'Data poliklinik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $poliklinik = Poliklinik::findOrFail($id);

        return view('admin.poliklinik.edit', compact('poliklinik'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_poli' => 'required|string|max:255',
        ]);

        $poliklinik = Poliklinik::findOrFail($id);

        $poliklinik->update([
            'nama_poli' => $request->nama_poli,
        ]);

        return redirect()->route('admin.poliklinik.index')
            ->with('success', 'Data poliklinik berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $poliklinik = Poliklinik::findOrFail($id);
        $poliklinik->delete();

        return redirect()->route('admin.poliklinik.index')
            ->with('success', 'Data poliklinik berhasil dihapus.');
    }
}
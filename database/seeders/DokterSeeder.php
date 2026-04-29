<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poliklinik;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        $mapping = [
            'Poli Umum' => [
                ['nama_dokter' => 'dr. Dimas Pratama', 'spesialisasi' => 'Dokter Umum'],
            ],
            'Poli Gigi' => [
                ['nama_dokter' => 'drg. Sinta Maharani', 'spesialisasi' => 'Dokter Gigi'],
            ],
            'Poli Anak' => [
                ['nama_dokter' => 'dr. Nadia Permata, Sp.A', 'spesialisasi' => 'Spesialis Anak'],
            ],
            'Poli Kandungan' => [
                ['nama_dokter' => 'dr. Raka Hidayat, Sp.OG', 'spesialisasi' => 'Spesialis Kandungan'],
            ],
        ];

        foreach ($mapping as $namaPoli => $daftarDokter) {
            $poli = Poliklinik::where('nama_poli', $namaPoli)->first();

            if (! $poli) {
                continue;
            }

            foreach ($daftarDokter as $item) {
                Dokter::updateOrCreate(
                    [
                        'poliklinik_id' => $poli->id,
                        'nama_dokter' => $item['nama_dokter'],
                    ],
                    [
                        'spesialisasi' => $item['spesialisasi'],
                        'aktif' => true,
                    ]
                );
            }
        }
    }
}

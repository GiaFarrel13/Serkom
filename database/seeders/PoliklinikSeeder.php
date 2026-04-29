<?php

namespace Database\Seeders;

use App\Models\Poliklinik;
use Illuminate\Database\Seeder;

class PoliklinikSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_poli' => 'Poli Umum', 'deskripsi' => 'Pelayanan pemeriksaan umum.'],
            ['nama_poli' => 'Poli Gigi', 'deskripsi' => 'Pelayanan kesehatan gigi dan mulut.'],
            ['nama_poli' => 'Poli Anak', 'deskripsi' => 'Pelayanan kesehatan anak.'],
            ['nama_poli' => 'Poli Kandungan', 'deskripsi' => 'Pelayanan kebidanan dan kandungan.'],
        ];

        foreach ($data as $item) {
            Poliklinik::updateOrCreate(
                ['nama_poli' => $item['nama_poli']],
                $item + ['aktif' => true]
            );
        }
    }
}

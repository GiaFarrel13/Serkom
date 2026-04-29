<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Database\Seeder;

class JadwalDokterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'dr. Dimas Pratama' => [
                ['hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00', 'kuota' => 20],
                ['hari' => 'Rabu', 'jam_mulai' => '13:00:00', 'jam_selesai' => '16:00:00', 'kuota' => 15],
            ],
            'drg. Sinta Maharani' => [
                ['hari' => 'Selasa', 'jam_mulai' => '09:00:00', 'jam_selesai' => '12:00:00', 'kuota' => 12],
            ],
            'dr. Nadia Permata, Sp.A' => [
                ['hari' => 'Kamis', 'jam_mulai' => '08:00:00', 'jam_selesai' => '11:00:00', 'kuota' => 18],
            ],
            'dr. Raka Hidayat, Sp.OG' => [
                ['hari' => 'Jumat', 'jam_mulai' => '08:00:00', 'jam_selesai' => '12:00:00', 'kuota' => 10],
            ],
        ];

        foreach ($data as $namaDokter => $jadwalList) {
            $dokter = Dokter::where('nama_dokter', $namaDokter)->first();

            if (! $dokter) {
                continue;
            }

            foreach ($jadwalList as $jadwal) {
                JadwalDokter::updateOrCreate(
                    [
                        'dokter_id' => $dokter->id,
                        'hari' => $jadwal['hari'],
                        'jam_mulai' => $jadwal['jam_mulai'],
                    ],
                    [
                        'jam_selesai' => $jadwal['jam_selesai'],
                        'kuota' => $jadwal['kuota'],
                        'aktif' => true,
                    ]
                );
            }
        }
    }
}

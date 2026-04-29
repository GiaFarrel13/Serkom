<?php

namespace Database\Seeders;

use App\Models\ProfilPengguna;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'pasien@rspku.test'],
            [
                'name' => 'Pasien Demo',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );

        ProfilPengguna::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nik' => '3301012345678901',
                'nomor_rekam_medis' => 'RM-0001',
                'nomor_telepon' => '081234567890',
                'tanggal_lahir' => '2002-08-17',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Purwokerto, Jawa Tengah',
                'golongan_darah' => 'O',
            ]
        );
    }
}

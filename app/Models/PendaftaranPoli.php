<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranPoli extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_poli';

    protected $fillable = [
        'user_id',
        'profil_pengguna_id',
        'poliklinik_id',
        'dokter_id',
        'jadwal_dokter_id',
        'tanggal_kunjungan',
        'jam_kunjungan',
        'penjamin',
        'keluhan',
        'nomor_antrian',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function profilPengguna(): BelongsTo
    {
        return $this->belongsTo(ProfilPengguna::class, 'profil_pengguna_id');
    }

    public function poliklinik(): BelongsTo
    {
        return $this->belongsTo(Poliklinik::class, 'poliklinik_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function jadwalDokter(): BelongsTo
    {
        return $this->belongsTo(JadwalDokter::class, 'jadwal_dokter_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfilPengguna extends Model
{
    use HasFactory;

    protected $table = 'profil_pengguna';

    protected $fillable = [
        'user_id',
        'nik',
        'nomor_rekam_medis',
        'nomor_telepon',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'golongan_darah',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftaranPoli(): HasMany
    {
        return $this->hasMany(PendaftaranPoli::class, 'profil_pengguna_id');
    }
}
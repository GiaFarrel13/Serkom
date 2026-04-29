<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poliklinik extends Model
{
    use HasFactory;

    protected $table = 'poliklinik';

    protected $fillable = [
        'nama_poli',
        'deskripsi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function dokter(): HasMany
    {
        return $this->hasMany(Dokter::class, 'poliklinik_id');
    }

    public function pendaftaranPoli(): HasMany
    {
        return $this->hasMany(PendaftaranPoli::class, 'poliklinik_id');
    }
}
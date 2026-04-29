<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_poli', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('profil_pengguna_id')->constrained('profil_pengguna')->cascadeOnDelete();
            $table->foreignId('poliklinik_id')->constrained('poliklinik')->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained('dokter')->cascadeOnDelete();
            $table->foreignId('jadwal_dokter_id')->constrained('jadwal_dokter')->cascadeOnDelete();
            $table->date('tanggal_kunjungan');
            $table->time('jam_kunjungan');
            $table->string('penjamin')->default('Umum');
            $table->text('keluhan')->nullable();
            $table->string('nomor_antrian')->nullable();
            $table->string('status')->default('Menunggu Konfirmasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_poli');
    }
};

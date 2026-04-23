<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel reservasis - booking jadwal dokter yang dilakukan pasien.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->constrained('jadwal_dokters')->cascadeOnDelete();
            $table->date('tanggal_reservasi');
            $table->enum('status', ['pending', 'dikonfirmasi', 'dibatalkan', 'selesai'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};

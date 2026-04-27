<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel msections (Master Section / Poli Klinik)
 * --------------------------------------------------------------------------
 * Master poli/section tempat dokter praktik & pasien reservasi.
 * Contoh: Poli Klinik Umum, Poli Klinik Mata, Poli Klinik Gigi, dll.
 *
 * Kolom kode_antrian dipakai sebagai prefix untuk generate no antrian
 * pasien (misal: 'A' → A001, A002, ...).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('msections', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();         // umum, mata, gigi, dll (URL friendly)
            $table->string('nama', 100);                  // Poli Klinik Umum
            $table->string('kode_antrian', 5);            // prefix no antrian: A, B, dll
            $table->string('icon', 50)->nullable();       // FontAwesome class
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('msections');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: surat_keterangan_sakits
 * --------------------------------------------------------------------------
 * Tabel detail untuk form "FORMULIR SURAT KETERANGAN SAKIT".
 * Ini adalah contoh pertama implementasi pattern "1 form = 1 MVC".
 *
 * Untuk menambah form baru (misal: surat_keterangan_sehats, surat_rujukans)
 * cukup buat migration baru dengan struktur serupa + model + controller +
 * view + daftarkan di config/dokumen-forms.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keterangan_sakits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained('users');

            // Data spesifik form surat sakit
            $table->string('no_surat', 50)->unique()->comment('Format: SKS/YYYYMM/NNNN');
            $table->date('tanggal_mulai')->comment('Tanggal mulai istirahat');
            $table->date('tanggal_selesai')->comment('Tanggal selesai istirahat');
            $table->integer('lama_istirahat')->comment('Jumlah hari istirahat (auto-calculated)');
            $table->text('diagnosa')->comment('Diagnosa dokter');
            $table->text('keterangan')->nullable()->comment('Catatan tambahan');

            $table->timestamps();

            $table->index('pasien_id');
            $table->index('tanggal_mulai');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keterangan_sakits');
    }
};

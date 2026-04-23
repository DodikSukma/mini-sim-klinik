<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: dokumen_pasiens
 * --------------------------------------------------------------------------
 * Master index semua form/dokumen yang pernah dibuat untuk seorang pasien.
 * Tabel ini TIDAK menyimpan detail form-nya (karena tiap form punya kolom
 * berbeda). Detail disimpan di tabel spesifik form (surat_keterangan_sakits,
 * nanti akan ada surat_keterangan_sehats, surat_rujukans, dst).
 *
 * Relasi polymorphic-like via kolom (mdokumen_id + referensi_id).
 * Dipakai di tab "Assesmen" untuk list semua form yang dibuat per pasien.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pasiens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('kunjungan_id')->nullable()->constrained('kunjungans')->nullOnDelete();
            $table->foreignId('mdokumen_id')->constrained('mdokumens')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->comment('Dokter/petugas yang membuat');
            $table->unsignedBigInteger('referensi_id')->comment('FK ke tabel detail form, resolved via config');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            // Index untuk query list per pasien
            $table->index(['pasien_id', 'status']);
            $table->index(['kunjungan_id', 'status']);
            $table->index(['mdokumen_id', 'referensi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pasiens');
    }
};

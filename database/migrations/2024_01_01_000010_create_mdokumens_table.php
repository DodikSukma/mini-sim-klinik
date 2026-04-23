<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: mdokumens (Master Dokumen)
 * --------------------------------------------------------------------------
 * Tabel master yang menyimpan daftar jenis form/dokumen yang tersedia untuk
 * di-generate di dashboard pasien. Slug di sini menjadi kunci yang di-resolve
 * ke mapping MVC di `config/dokumen-forms.php`.
 *
 * Contoh isi:
 *   1 | surat_keterangan_sakit | FORMULIR SURAT KETERANGAN SAKIT
 *   2 | surat_keterangan_sehat | FORMULIR SURAT KETERANGAN SEHAT
 *   3 | surat_rujukan          | FORMULIR SURAT RUJUKAN
 *
 * Cara nambah form baru: tambah row di sini + buat MVC + daftarkan di config.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mdokumens', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique()->comment('Key untuk resolve MVC, contoh: surat_keterangan_sakit');
            $table->string('nama', 200)->comment('Label yang muncul di select2, contoh: FORMULIR SURAT KETERANGAN SAKIT');
            $table->string('icon', 50)->nullable()->default('fa-file-medical');
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->integer('urutan')->default(0)->comment('Sort order di select2');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mdokumens');
    }
};

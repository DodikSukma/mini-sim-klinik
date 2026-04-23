<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: cppts (Catatan Perkembangan Pasien Terintegrasi - SOAP)
 * --------------------------------------------------------------------------
 * Menyimpan diagnosa format SOAP (Subjective, Objective, Assessment, Plan).
 * Satu pasien bisa punya BANYAK CPPT (multiple entries per visit), itulah
 * kenapa tabel ini dipisah dari rekam_medis dan punya timestamp sendiri.
 *
 * Ditampilkan di tab CPPT/SOAP: col kiri = input, col kanan = history.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cppts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('kunjungan_id')->nullable()->constrained('kunjungans')->nullOnDelete();
            $table->foreignId('dokter_id')->constrained('users');

            // SOAP
            $table->text('subjektif')->comment('S: keluhan pasien (anamnesa)');
            $table->text('objektif')->comment('O: temuan pemeriksaan fisik/lab');
            $table->text('assessment')->comment('A: diagnosa kerja');
            $table->text('plan')->comment('P: rencana terapi/tindakan');

            $table->enum('status', ['draft', 'final'])->default('final');
            $table->timestamps();

            $table->index(['pasien_id', 'created_at']);
            $table->index(['kunjungan_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cppts');
    }
};

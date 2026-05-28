<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah kolom no_bpjs ke tabel reservasis.
 * --------------------------------------------------------------------------
 * Nomor BPJS Kesehatan wajib diisi hanya ketika pasien memilih
 * layanan = 'bpjs'. Kolom nullable agar reservasi lama (umum) tidak
 * terpengaruh dan tidak memerlukan data backfill.
 *
 * Format: 13 digit angka (standar kartu BPJS Kesehatan Indonesia).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->string('no_bpjs', 20)
                  ->nullable()
                  ->after('layanan')
                  ->comment('Nomor kartu BPJS Kesehatan (13 digit). Diisi hanya jika layanan=bpjs.');
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn('no_bpjs');
        });
    }
};

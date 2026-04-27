<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Alter reservasis - tambah section_id, layanan (BPJS/Umum), dan no_antrian.
 * --------------------------------------------------------------------------
 * - section_id : poli yang dituju pasien (FK ke msections)
 * - layanan    : jenis pembayaran (bpjs / umum)
 * - no_antrian : nomor antrian terformat (mis. A015) - di-generate saat store
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // nullable karena ada data existing (kalau ada)
            $table->foreignId('section_id')
                  ->nullable()
                  ->after('jadwal_id')
                  ->constrained('msections')
                  ->nullOnDelete();

            $table->enum('layanan', ['bpjs', 'umum'])
                  ->default('umum')
                  ->after('section_id');

            $table->string('no_antrian', 20)
                  ->nullable()
                  ->after('layanan')
                  ->index();
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('section_id');
            $table->dropColumn(['layanan', 'no_antrian']);
        });
    }
};

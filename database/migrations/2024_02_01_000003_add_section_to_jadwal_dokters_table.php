<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Alter jadwal_dokters - tambah section_id (poli tempat dokter praktik).
 * --------------------------------------------------------------------------
 * Dokter bisa punya jadwal di beberapa poli (mis. Poli Umum hari Senin,
 * Poli Mata hari Rabu). Diisi nullable untuk backward compat data lama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_dokters', function (Blueprint $table) {
            $table->foreignId('section_id')
                  ->nullable()
                  ->after('dokter_id')
                  ->constrained('msections')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_dokters', function (Blueprint $table) {
            $table->dropConstrainedForeignId('section_id');
        });
    }
};

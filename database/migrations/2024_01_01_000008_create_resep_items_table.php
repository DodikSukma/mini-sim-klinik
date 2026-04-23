<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel resep_items - detail item obat per rekam_medis.
 * Hasil input dokter yang diteruskan ke apoteker untuk disiapkan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekam_medis_id')->constrained('rekam_medis')->cascadeOnDelete();
            $table->foreignId('obat_id')->constrained('obats')->restrictOnDelete();
            $table->integer('jumlah')->default(1);
            $table->string('aturan', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel obats - master data obat yang dikelola oleh apoteker.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat', 150)->unique();
            $table->enum('jenis', ['tablet', 'kapsul', 'sirup', 'salep', 'injeksi', 'drops']);
            $table->string('satuan', 20);
            $table->integer('stok')->default(0);
            $table->decimal('harga', 12, 2)->default(0);
            $table->string('dosis', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};

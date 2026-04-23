<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Pasien - data master pasien klinik.
 * Bisa linked ke akun user (agar pasien bisa login & lihat riwayat).
 */
class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasiens';

    protected $fillable = [
        'user_id', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'no_telp',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // =========================
    // Relasi
    // =========================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(RekamMedis::class, 'pasien_id');
    }

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'pasien_id');
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'pasien_id');
    }

    // =========================
    // Accessor
    // =========================

    /** Menghitung umur pasien dari tanggal_lahir. */
    public function getUmurAttribute(): ?int
    {
        return $this->tanggal_lahir?->age;
    }
}

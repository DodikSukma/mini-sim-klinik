<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model User - entitas seluruh pengguna aplikasi SIM Klinik.
 * Role yang didukung: admin, dokter, apoteker, pasien.
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // =========================
    // Relasi
    // =========================

    /** Profil pasien terkait user (khusus role=pasien). */
    public function pasien(): HasOne
    {
        return $this->hasOne(Pasien::class, 'user_id');
    }

    /** Rekam medis yang dibuat oleh user ini sebagai dokter. */
    public function rekamMedisAsDokter(): HasMany
    {
        return $this->hasMany(RekamMedis::class, 'dokter_id');
    }

    /** Jadwal praktik jika user ini adalah dokter. */
    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalDokter::class, 'dokter_id');
    }

    // =========================
    // Helpers
    // =========================

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isDokter(): bool   { return $this->role === 'dokter'; }
    public function isApoteker(): bool { return $this->role === 'apoteker'; }
    public function isPasien(): bool   { return $this->role === 'pasien'; }
}

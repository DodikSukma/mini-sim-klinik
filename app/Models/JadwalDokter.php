<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model JadwalDokter - jadwal praktik harian dokter.
 */
class JadwalDokter extends Model
{
    use HasFactory;

    protected $table = 'jadwal_dokters';

    protected $fillable = [
        'dokter_id', 'section_id', 'hari', 'jam_mulai', 'jam_selesai', 'kuota', 'aktif',
    ];

    protected $casts = [
        'kuota' => 'integer',
        'aktif' => 'boolean',
    ];

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Msection::class, 'section_id');
    }

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'jadwal_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}

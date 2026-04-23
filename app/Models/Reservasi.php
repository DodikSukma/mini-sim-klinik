<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Reservasi - booking slot jadwal dokter oleh pasien.
 */
class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasis';

    protected $fillable = [
        'pasien_id', 'jadwal_id', 'tanggal_reservasi', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalDokter::class, 'jadwal_id');
    }
}

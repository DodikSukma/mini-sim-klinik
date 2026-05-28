<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Reservasi - booking slot jadwal dokter oleh pasien.
 * --------------------------------------------------------------------------
 * Sekarang juga menyimpan pilihan poli (section_id), jenis layanan
 * (BPJS/Umum), dan nomor antrian terformat.
 *
 * Status flow:
 *   pending      → baru dibuat, belum dikonfirmasi pasien
 *   dikonfirmasi → pasien sudah konfirmasi, siap datang ke klinik
 *   selesai      → pasien sudah datang & dilayani
 *   dibatalkan   → reservasi dibatalkan
 *
 * Untuk admin display: pending+dikonfirmasi → "Menunggu",
 *                       selesai → "Selesai", dibatalkan → "Batal".
 */
class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasis';

    protected $fillable = [
        'pasien_id',
        'jadwal_id',
        'section_id',
        'layanan',
        'no_bpjs',
        'no_antrian',
        'tanggal_reservasi',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_reservasi' => 'date',
    ];

    /* ========================================================================
     * Relasi
     * ======================================================================*/
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalDokter::class, 'jadwal_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Msection::class, 'section_id');
    }

    /* ========================================================================
     * Scope
     * ======================================================================*/
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['pending', 'dikonfirmasi']);
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal_reservasi', today());
    }

    /* ========================================================================
     * Accessor: status display untuk UI admin
     * ======================================================================*/

    /**
     * Mapping status DB → label UI yang user-friendly.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending', 'dikonfirmasi' => 'Menunggu',
            'selesai'                 => 'Selesai',
            'dibatalkan'              => 'Batal',
            default                   => ucfirst($this->status),
        };
    }

    /**
     * Mapping status → CSS class untuk badge styling.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'      => 'warning text-dark',
            'dikonfirmasi' => 'info text-dark',
            'selesai'      => 'success',
            'dibatalkan'   => 'danger',
            default        => 'secondary',
        };
    }
}

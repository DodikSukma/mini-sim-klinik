<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Msection (Master Section / Poli)
 * --------------------------------------------------------------------------
 * Representasi poli klinik (Umum, Mata, Gigi, dll). Dipakai di:
 *   - Reservasi (pasien pilih poli)
 *   - JadwalDokter (dokter praktik di poli mana)
 *   - Filter dashboard dokter (lihat pasien per poli)
 *
 * Helper utama: generateNoAntrian() — auto-numbering harian per poli.
 */
class Msection extends Model
{
    use HasFactory;

    protected $table = 'msections';

    protected $fillable = [
        'slug',
        'nama',
        'kode_antrian',
        'icon',
        'keterangan',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'aktif'  => 'boolean',
        'urutan' => 'integer',
    ];

    /* ========================================================================
     * Scope
     * ======================================================================*/
    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }

    /* ========================================================================
     * Relasi
     * ======================================================================*/
    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class, 'section_id');
    }

    public function jadwalDokters(): HasMany
    {
        return $this->hasMany(JadwalDokter::class, 'section_id');
    }

    /* ========================================================================
     * Helper: Generate Nomor Antrian
     * ======================================================================*/

    /**
     * Generate nomor antrian otomatis per poli per hari.
     * Format: {kode_antrian}{nomor_3_digit} - mis. A015, B007.
     *
     * @param  string  $tanggal  Tanggal reservasi (Y-m-d)
     * @return string
     */
    public function generateNoAntrian(string $tanggal): string
    {
        // Hitung jumlah reservasi di poli ini pada tanggal tertentu
        $count = Reservasi::where('section_id', $this->id)
            ->whereDate('tanggal_reservasi', $tanggal)
            ->count();

        $next = $count + 1;
        return $this->kode_antrian . str_pad($next, 3, '0', STR_PAD_LEFT);
    }
}

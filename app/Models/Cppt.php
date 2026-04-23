<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Cppt (Catatan Perkembangan Pasien Terintegrasi - SOAP)
 * --------------------------------------------------------------------------
 * Menyimpan diagnosa format SOAP per kunjungan/pasien. Multiple entries
 * diperbolehkan (dokter bisa tambah CPPT berkali-kali dalam satu kunjungan).
 */
class Cppt extends Model
{
    use HasFactory;

    protected $table = 'cppts';

    protected $fillable = [
        'pasien_id',
        'kunjungan_id',
        'dokter_id',
        'subjektif',
        'objektif',
        'assessment',
        'plan',
        'status',
    ];

    /* ========================================================================
     * Relasi
     * ======================================================================*/

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    /* ========================================================================
     * Scope
     * ======================================================================*/

    public function scopeFinal($query)
    {
        return $query->where('status', 'final');
    }
}

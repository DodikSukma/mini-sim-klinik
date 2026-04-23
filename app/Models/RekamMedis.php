<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model RekamMedis - Entitas inti Mini EMR.
 * Hanya dokter yang dapat create/update; pasien read-only miliknya sendiri.
 */
class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';

    protected $fillable = [
        'pasien_id', 'dokter_id', 'kunjungan_id', 'tanggal',
        'keluhan', 'diagnosa', 'tindakan', 'resep',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }

    public function resepItems()
    {
        return $this->hasMany(ResepItem::class, 'rekam_medis_id');
    }
}

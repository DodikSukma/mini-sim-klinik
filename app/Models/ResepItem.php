<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model ResepItem - detail item obat per rekam medis.
 * Terkait ke RekamMedis (parent) dan Obat (master).
 */
class ResepItem extends Model
{
    use HasFactory;

    protected $table = 'resep_items';

    protected $fillable = [
        'rekam_medis_id', 'obat_id', 'jumlah', 'aturan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
    ];

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}

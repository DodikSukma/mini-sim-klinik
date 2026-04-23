<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * Model Resep - order resep yang diproses apoteker.
 * Status: baru -> diproses -> siap -> diserahkan.
 */
class Resep extends Model
{
    use HasFactory;

    protected $table = 'reseps';

    protected $fillable = [
        'rekam_medis_id', 'apoteker_id', 'status', 'catatan_apoteker', 'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function rekamMedis(): BelongsTo
    {
        return $this->belongsTo(RekamMedis::class, 'rekam_medis_id');
    }

    public function apoteker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'apoteker_id');
    }

    // Scope untuk apoteker: resep yang masih open (belum diserahkan)
    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['baru', 'diproses', 'siap']);
    }
}

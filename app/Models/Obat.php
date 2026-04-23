<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Obat - Master data obat, dikelola oleh role apoteker.
 * Setiap obat dapat tersambung ke banyak ResepItem.
 */
class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_obat', 'jenis', 'satuan', 'stok', 'harga', 'dosis', 'keterangan',
    ];

    protected $casts = [
        'stok'  => 'integer',
        'harga' => 'decimal:2',
    ];

    public function resepItems()
    {
        return $this->hasMany(ResepItem::class, 'obat_id');
    }

    // Scope: filter obat yang stoknya masih tersedia (> 0)
    public function scopeTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }
}

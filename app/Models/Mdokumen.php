<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Mdokumen (Master Dokumen)
 * --------------------------------------------------------------------------
 * Representasi jenis form EMR yang tersedia. Field `slug` dipakai sebagai
 * key untuk resolve MVC di config/dokumen-forms.php.
 *
 * Contoh usage:
 *   $mdok = Mdokumen::where('slug', 'surat_keterangan_sakit')->first();
 *   $mvc  = config("dokumen-forms.{$mdok->slug}");
 */
class Mdokumen extends Model
{
    use HasFactory;

    protected $table = 'mdokumens';

    protected $fillable = [
        'slug',
        'nama',
        'icon',
        'keterangan',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'aktif'  => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Scope untuk ambil hanya dokumen aktif, sorted by urutan.
     * Dipakai untuk populate select2 di tambah dokumen.
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }

    /**
     * Relasi ke semua instance dokumen yang pernah dibuat untuk jenis ini.
     */
    public function dokumenPasiens()
    {
        return $this->hasMany(DokumenPasien::class, 'mdokumen_id');
    }

    /**
     * Helper: ambil konfigurasi MVC dari config/dokumen-forms.php
     * Return null kalau slug belum terdaftar (defensive).
     */
    public function getMvcConfig(): ?array
    {
        return config("dokumen-forms.{$this->slug}");
    }
}

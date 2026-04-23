<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model DokumenPasien
 * --------------------------------------------------------------------------
 * Index master semua form/dokumen yang pernah dibuat untuk pasien.
 * Detail isi form disimpan di tabel spesifik (via mdokumen_id + referensi_id).
 *
 * Dipakai di tab "Assesmen" dashboard pasien untuk list semua form.
 */
class DokumenPasien extends Model
{
    use HasFactory;

    protected $table = 'dokumen_pasiens';

    protected $fillable = [
        'pasien_id',
        'kunjungan_id',
        'mdokumen_id',
        'user_id',
        'referensi_id',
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

    public function mdokumen()
    {
        return $this->belongsTo(Mdokumen::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ========================================================================
     * Helper: resolve ke instance detail form
     * ======================================================================*/

    /**
     * Ambil instance detail form spesifik dari tabel yang sesuai slug.
     * Contoh: kalau mdokumen.slug = 'surat_keterangan_sakit',
     *         return SuratKeteranganSakit::find($this->referensi_id).
     *
     * Return null kalau slug belum terdaftar di config.
     */
    public function resolveDetail()
    {
        $slug   = $this->mdokumen?->slug;
        $config = config("dokumen-forms.{$slug}");

        if (!$config || !isset($config['model'])) {
            return null;
        }

        $modelClass = $config['model'];
        return $modelClass::find($this->referensi_id);
    }
}

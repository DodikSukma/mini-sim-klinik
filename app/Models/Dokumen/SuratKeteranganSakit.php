<?php

namespace App\Models\Dokumen;

use App\Models\DokumenPasien;
use App\Models\Mdokumen;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model SuratKeteranganSakit
 * --------------------------------------------------------------------------
 * Model spesifik untuk form "FORMULIR SURAT KETERANGAN SAKIT".
 *
 * Pattern: setiap jenis form punya Model + Controller + Request + View
 * sendiri (sesuai rule "1 form = 1 MVC"), sehingga mudah maintain dan
 * menambah form baru tanpa menyentuh kode lama.
 *
 * Terhubung ke DokumenPasien via kolom (mdokumen_id + referensi_id).
 */
class SuratKeteranganSakit extends Model
{
    use HasFactory;

    protected $table = 'surat_keterangan_sakits';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'no_surat',
        'tanggal_mulai',
        'tanggal_selesai',
        'lama_istirahat',
        'diagnosa',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'lama_istirahat'  => 'integer',
    ];

    /* ========================================================================
     * Relasi
     * ======================================================================*/

    public function pasien()
    {
        return $this->belongsTo(Pasien::class);
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    /**
     * Relasi balik ke DokumenPasien (index).
     * Dipakai saat perlu cek apakah form ini punya record di master index.
     */
    public function dokumenPasien()
    {
        return $this->hasOne(DokumenPasien::class, 'referensi_id')
            ->whereHas('mdokumen', fn($q) => $q->where('slug', 'surat_keterangan_sakit'));
    }

    /* ========================================================================
     * Helper
     * ======================================================================*/

    /**
     * Generate nomor surat otomatis: SKS/YYYYMM/NNNN
     * Counter reset per bulan.
     */
    public static function generateNoSurat(): string
    {
        $prefix  = 'SKS/' . now()->format('Ym') . '/';
        $lastNum = static::where('no_surat', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('no_surat');

        $nextNum = $lastNum
            ? ((int) substr($lastNum, -4)) + 1
            : 1;

        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }
}

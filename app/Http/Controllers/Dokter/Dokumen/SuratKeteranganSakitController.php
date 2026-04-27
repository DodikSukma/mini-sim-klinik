<?php

namespace App\Http\Controllers\Dokter\Dokumen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dokumen\SuratKeteranganSakitRequest;
use App\Models\Dokumen\SuratKeteranganSakit;
use App\Models\DokumenPasien;
use App\Models\Mdokumen;
use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

/**
 * SuratKeteranganSakitController
 * --------------------------------------------------------------------------
 * Controller SPESIFIK untuk form "FORMULIR SURAT KETERANGAN SAKIT".
 * Dipanggil oleh DokterDokumenController (dispatcher) via
 * config/dokumen-forms.php.
 *
 * Pattern ini memungkinkan tiap form punya business logic unik tanpa
 * mengganggu form lain. Contoh: di sini kita generate no_surat otomatis
 * dan hitung lama_istirahat dari tanggal_mulai → tanggal_selesai.
 */
class SuratKeteranganSakitController extends Controller
{
    /**
     * Simpan dokumen baru.
     * Dipanggil oleh dispatcher setelah resolve slug.
     */
    public function store(SuratKeteranganSakitRequest $request, Pasien $pasien, Mdokumen $mdokumen)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            // Hitung lama istirahat otomatis (hari)
            $mulai    = \Carbon\Carbon::parse($data['tanggal_mulai']);
            $selesai  = \Carbon\Carbon::parse($data['tanggal_selesai']);
            $lama     = $mulai->diffInDays($selesai) + 1; // inklusif

            // Buat detail form
            $sks = SuratKeteranganSakit::create([
                'pasien_id'       => $pasien->id,
                'dokter_id'       => auth()->id(),
                'no_surat'        => SuratKeteranganSakit::generateNoSurat(),
                'tanggal_mulai'   => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'lama_istirahat'  => $lama,
                'diagnosa'        => $data['diagnosa'],
                'keterangan'      => $data['keterangan'] ?? null,
            ]);

            // Daftarkan di master index DokumenPasien
            DokumenPasien::create([
                'pasien_id'    => $pasien->id,
                'kunjungan_id' => $request->get('kunjungan_id'),
                'mdokumen_id'  => $mdokumen->id,
                'user_id'      => auth()->id(),
                'referensi_id' => $sks->id,
                'status'       => 'aktif',
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => "Surat keterangan sakit #{$sks->no_surat} berhasil dibuat.",
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update dokumen yang sudah ada.
     */
    public function update(SuratKeteranganSakitRequest $request, Pasien $pasien, DokumenPasien $dokumenPasien)
    {
        $sks = SuratKeteranganSakit::findOrFail($dokumenPasien->referensi_id);
        $data = $request->validated();

        $mulai   = \Carbon\Carbon::parse($data['tanggal_mulai']);
        $selesai = \Carbon\Carbon::parse($data['tanggal_selesai']);
        $data['lama_istirahat'] = $mulai->diffInDays($selesai) + 1;

        $sks->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => "Surat keterangan sakit #{$sks->no_surat} berhasil diupdate.",
        ]);
    }

    /**
     * Cetak PDF surat keterangan sakit via dompdf.
     */
    public function print(Pasien $pasien, DokumenPasien $dokumenPasien)
    {
        $sks = SuratKeteranganSakit::with(['pasien', 'dokter'])
            ->findOrFail($dokumenPasien->referensi_id);

        $config = config('dokumen-forms.surat_keterangan_sakit');

        $pdf = Pdf::loadView($config['print_view'], [
            'sks'    => $sks,
            'pasien' => $pasien,
        ])->setPaper('A4', 'portrait');

        // Sanitize no_surat untuk filename (slash → underscore biar aman di OS)
        $noSuratConvert = str_replace('/', '_', $sks->no_surat);
        return $pdf->stream("surat-sakit-{$noSuratConvert}.pdf");
    }
}

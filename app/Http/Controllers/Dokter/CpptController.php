<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Cppt;
use App\Models\Pasien;
use Illuminate\Http\Request;

/**
 * Dokter/CpptController
 * --------------------------------------------------------------------------
 * Handle tab "CPPT/SOAP" di patient dashboard.
 * Satu pasien bisa punya BANYAK CPPT entries — dokter tambah setiap ada
 * diagnosa baru.
 */
class CpptController extends Controller
{
    /**
     * Store CPPT baru.
     * Dipanggil via AJAX .ajax-form → return JSON.
     */
    public function store(Request $request, Pasien $pasien)
    {
        $data = $request->validate([
            'kunjungan_id' => 'nullable|exists:kunjungans,id',
            'subjektif'    => 'required|string|max:5000',
            'objektif'     => 'required|string|max:5000',
            'assessment'   => 'required|string|max:5000',
            'plan'         => 'required|string|max:5000',
        ]);

        $cppt = Cppt::create([
            'pasien_id'    => $pasien->id,
            'kunjungan_id' => $data['kunjungan_id'] ?? null,
            'dokter_id'    => auth()->id(),
            'subjektif'    => $data['subjektif'],
            'objektif'     => $data['objektif'],
            'assessment'   => $data['assessment'],
            'plan'         => $data['plan'],
            'status'       => 'final',
        ]);

        // Load relasi dokter untuk return ke frontend (untuk render history card)
        $cppt->load('dokter');

        return response()->json([
            'status'  => 'success',
            'message' => 'CPPT berhasil disimpan.',
            'data'    => [
                'id'         => $cppt->id,
                'subjektif'  => $cppt->subjektif,
                'objektif'   => $cppt->objektif,
                'assessment' => $cppt->assessment,
                'plan'       => $cppt->plan,
                'dokter'     => $cppt->dokter->name,
                'tanggal'    => $cppt->created_at->format('d-m-Y H:i'),
            ],
        ]);
    }

    /**
     * Hapus CPPT (soft delete via column kalau nanti ditambah, untuk
     * saat ini hard delete — biasanya dokter nggak akan sering hapus CPPT).
     */
    public function destroy(Pasien $pasien, Cppt $cppt)
    {
        abort_if($cppt->pasien_id !== $pasien->id, 403);
        abort_if($cppt->dokter_id !== auth()->id(), 403, 'Hanya dokter pembuat yang bisa hapus.');

        $cppt->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'CPPT berhasil dihapus.',
        ]);
    }
}

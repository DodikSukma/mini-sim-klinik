<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Resep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * ResepApotekerController - antrian resep yang harus disiapkan apoteker.
 * Workflow status: baru -> diproses -> siap -> diserahkan.
 * Saat status=diserahkan, stok obat otomatis berkurang.
 */
class ResepApotekerController extends Controller
{
    public function index(): View
    {
        $reseps = Resep::with(['rekamMedis.pasien', 'rekamMedis.resepItems.obat', 'rekamMedis.dokter'])
            ->orderByRaw("FIELD(status, 'baru','diproses','siap','diserahkan')")
            ->orderByDesc('created_at')
            ->get();

        return view('pages.resep.index', compact('reseps'));
    }

    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'status'           => 'required|in:baru,diproses,siap,diserahkan',
            'catatan_apoteker' => 'nullable|string|max:500',
        ]);

        $resep = Resep::with('rekamMedis.resepItems')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Saat status berubah ke 'diserahkan', kurangi stok semua obat di resep_items
            if ($data['status'] === 'diserahkan' && $resep->status !== 'diserahkan') {
                foreach ($resep->rekamMedis->resepItems as $item) {
                    $obat = Obat::lockForUpdate()->find($item->obat_id);
                    if ($obat) {
                        if ($obat->stok < $item->jumlah) {
                            throw new \Exception("Stok obat '{$obat->nama_obat}' tidak cukup (tersedia: {$obat->stok}).");
                        }
                        $obat->decrement('stok', $item->jumlah);
                    }
                }
            }

            $resep->update([
                'status'           => $data['status'],
                'catatan_apoteker' => $data['catatan_apoteker'] ?? $resep->catatan_apoteker,
                'apoteker_id'      => auth()->id(),
                'processed_at'     => $data['status'] === 'diserahkan' ? now() : $resep->processed_at,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Status resep berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal update status: ' . $e->getMessage(),
            ], 500);
        }
    }
}

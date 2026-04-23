<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\ResepItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * ResepController (Dokter) - membuat / meneruskan resep ke apoteker
 * atas dasar rekam medis yang sudah diisi.
 */
class ResepController extends Controller
{
    public function create(string $rekamMedisId): View
    {
        $rekamMedis = RekamMedis::with('pasien')
            ->where('dokter_id', auth()->id())
            ->findOrFail($rekamMedisId);

        $obats = Obat::tersedia()->orderBy('nama_obat')->get();

        return view('pages.resep.form', compact('rekamMedis', 'obats'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'rekam_medis_id'         => 'required|exists:rekam_medis,id',
            'items'                  => 'required|array|min:1',
            'items.*.obat_id'        => 'required|exists:obats,id',
            'items.*.jumlah'         => 'required|integer|min:1',
            'items.*.aturan'         => 'required|string|max:100',
            'catatan'                => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            foreach ($data['items'] as $item) {
                ResepItem::create([
                    'rekam_medis_id' => $data['rekam_medis_id'],
                    'obat_id'        => $item['obat_id'],
                    'jumlah'         => $item['jumlah'],
                    'aturan'         => $item['aturan'],
                ]);
            }

            // Buat entri resep (order ke apoteker) jika belum ada
            Resep::firstOrCreate(
                ['rekam_medis_id' => $data['rekam_medis_id']],
                ['status' => 'baru']
            );

            DB::commit();

            return response()->json([
                'status'   => 'success',
                'message'  => 'Resep berhasil diteruskan ke apoteker.',
                'redirect' => route('dokter.rekam-medis.index'),
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan resep: ' . $e->getMessage(),
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Http\Requests\RekamMedisRequest;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * RekamMedisController - Core Mini EMR Controller.
 * Role: Dokter (CRUD), Pasien (read-only via controller terpisah).
 */
class RekamMedisController extends Controller
{
    public function index(): View
    {
        $dokterId = auth()->id();

        $rekamMedis = RekamMedis::with(['pasien', 'resepItems.obat'])
            ->where('dokter_id', $dokterId)
            ->orderBy('tanggal', 'desc')
            ->get();

        $pasiens = Pasien::orderBy('nama')->get();
        $obats   = Obat::tersedia()->orderBy('nama_obat')->get();

        return view('pages.rekam-medis.index', compact('rekamMedis', 'pasiens', 'obats'));
    }

    public function store(RekamMedisRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $emr = RekamMedis::create([
                'pasien_id'    => $request->pasien_id,
                'dokter_id'    => auth()->id(),
                'kunjungan_id' => $request->kunjungan_id,
                'tanggal'      => $request->tanggal,
                'keluhan'      => $request->keluhan,
                'diagnosa'     => $request->diagnosa,
                'tindakan'     => $request->tindakan,
                'resep'        => $request->resep,
            ]);

            if ($request->filled('resep_items')) {
                foreach ($request->resep_items as $item) {
                    $emr->resepItems()->create([
                        'obat_id' => $item['obat_id'],
                        'jumlah'  => $item['jumlah'],
                        'aturan'  => $item['aturan'],
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'   => 'success',
                'message'  => 'Rekam Medis berhasil disimpan. Resep diteruskan ke Apoteker.',
                'data'     => $emr->load('pasien', 'resepItems.obat'),
                'redirect' => $emr->pasien_id
                    ? route('dokter.pasien.dashboard', $emr->pasien_id)
                    : route('dokter.rekam-medis.index'),
            ], Response::HTTP_CREATED);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan Rekam Medis: ' . $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function edit(string $id): JsonResponse
    {
        $emr = RekamMedis::with('pasien', 'resepItems.obat')->findOrFail($id);

        if ($emr->dokter_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Anda tidak berwenang mengakses EMR ini.'], 403);
        }

        return response()->json(['status' => 'success', 'data' => $emr]);
    }

    public function update(RekamMedisRequest $request, string $id): JsonResponse
    {
        $emr = RekamMedis::findOrFail($id);

        if ($emr->dokter_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Tidak berwenang.'], 403);
        }

        try {
            $emr->update($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Rekam Medis berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal update: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        $emr = RekamMedis::findOrFail($id);

        if ($emr->dokter_id !== auth()->id()) {
            return response()->json(['status' => 'error', 'message' => 'Tidak berwenang.'], 403);
        }

        $emr->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Rekam Medis telah dihapus.',
        ]);
    }

    // Cetak Rekam Medis ke PDF via DomPDF
    public function printForm(string $id)
    {
        $emr = RekamMedis::with(['pasien', 'dokter', 'resepItems.obat'])->findOrFail($id);

        if (auth()->user()->role === 'dokter' && $emr->dokter_id !== auth()->id()) {
            abort(403, 'Anda tidak berwenang mencetak EMR ini.');
        }

        $pdf = Pdf::loadView('pages.rekam-medis.print-layout', compact('emr'))
                  ->setPaper('a4', 'portrait');

        $filename = 'EMR-' . $emr->pasien->nama . '-' . $emr->tanggal->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }
}

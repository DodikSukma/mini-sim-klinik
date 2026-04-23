<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\ResepItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Dokter/OrderResepDokterController
 * --------------------------------------------------------------------------
 * Khusus untuk tab "Order Resep" di patient dashboard.
 * Beda dengan ResepController yang butuh rekam_medis_id — controller ini
 * terima pasien_id langsung dan auto-create RekamMedis stub kalau belum ada
 * kunjungan aktif.
 *
 * Pattern: col-kiri (form input multiple item) → col-kanan (history resep).
 */
class OrderResepDokterController extends Controller
{
    /**
     * Store resep baru untuk pasien.
     * Flow: buat RekamMedis (stub) → buat ResepItems → buat Resep (order apoteker).
     */
    public function store(Request $request, Pasien $pasien)
    {
        $data = $request->validate([
            'catatan'         => 'nullable|string|max:500',
            'items'           => 'required|array|min:1',
            'items.*.obat_id' => 'required|exists:obats,id',
            'items.*.jumlah'  => 'required|integer|min:1',
            'items.*.aturan'  => 'required|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            // Buat RekamMedis stub — minimal record untuk link resep ke pasien
            // Kalau pasien punya kunjungan aktif, bisa di-link ke sana
            $rm = RekamMedis::create([
                'pasien_id'    => $pasien->id,
                'dokter_id'    => auth()->id(),
                'kunjungan_id' => $request->get('kunjungan_id'),
                'tanggal'      => now()->toDateString(),
                'keluhan'      => '-',
                'diagnosa'     => '-',
                'tindakan'     => 'Order resep dari patient dashboard',
                'resep'        => $data['catatan'] ?? '-',
            ]);

            foreach ($data['items'] as $item) {
                ResepItem::create([
                    'rekam_medis_id' => $rm->id,
                    'obat_id'        => $item['obat_id'],
                    'jumlah'         => $item['jumlah'],
                    'aturan'         => $item['aturan'],
                ]);
            }

            $resep = Resep::create([
                'rekam_medis_id'   => $rm->id,
                'status'           => 'baru',
                'catatan_apoteker' => null,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Order resep berhasil dikirim ke apoteker.',
                'data'    => [
                    'resep_id' => $resep->id,
                    'items'    => count($data['items']),
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal order resep: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ambil list obat untuk populate select2 di form order.
     */
    public function listObat(Request $request)
    {
        $obats = Obat::where('stok', '>', 0)
            ->orderBy('nama_obat')
            ->get(['id', 'nama_obat', 'satuan', 'stok', 'harga']);

        return response()->json(['data' => $obats]);
    }
}

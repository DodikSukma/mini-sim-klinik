<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Msection;
use App\Models\Reservasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin/ReservasiController
 * --------------------------------------------------------------------------
 * Admin bisa lihat semua reservasi dengan keterangan status:
 *   Batal  → status = dibatalkan
 *   Menunggu → status = pending / dikonfirmasi
 *   Selesai  → status = selesai
 *
 * Admin bisa update status (mis. set selesai setelah pasien dilayani,
 * atau batalkan kalau pasien tidak datang).
 */
class ReservasiController extends Controller
{
    /**
     * List reservasi dengan filter status, tanggal, poli.
     */
    public function index(Request $request): View
    {
        $query = Reservasi::with(['pasien', 'jadwal.dokter', 'section'])
            ->orderByDesc('tanggal_reservasi')
            ->orderByDesc('created_at');

        // Filter status (Menunggu / Selesai / Batal)
        if ($status = $request->get('status')) {
            // 'menunggu' di UI = pending + dikonfirmasi di DB
            if ($status === 'menunggu') {
                $query->whereIn('status', ['pending', 'dikonfirmasi']);
            } else {
                $query->where('status', $status === 'batal' ? 'dibatalkan' : $status);
            }
        }

        // Filter tanggal reservasi
        if ($tanggal = $request->get('tanggal')) {
            $query->whereDate('tanggal_reservasi', $tanggal);
        }

        // Filter poli
        if ($sectionId = $request->get('section_id')) {
            $query->where('section_id', $sectionId);
        }

        $reservasis = $query->paginate(30)->withQueryString();
        $sections   = Msection::aktif()->get();

        // Ringkasan statistik untuk header card
        $stats = [
            'total'    => Reservasi::count(),
            'menunggu' => Reservasi::whereIn('status', ['pending', 'dikonfirmasi'])->count(),
            'selesai'  => Reservasi::where('status', 'selesai')->count(),
            'batal'    => Reservasi::where('status', 'dibatalkan')->count(),
        ];

        return view('pages.admin.reservasi.index', compact('reservasis', 'sections', 'stats'));
    }

    /**
     * Update status reservasi (mis. set selesai / batal).
     * Endpoint AJAX untuk tombol aksi di tabel.
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:dikonfirmasi,selesai,dibatalkan',
        ]);

        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update(['status' => $request->get('status')]);

        return response()->json([
            'status'  => 'success',
            'message' => "Status reservasi #{$reservasi->no_antrian} di-update.",
        ]);
    }
}

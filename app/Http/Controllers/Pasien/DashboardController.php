<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use App\Models\Reservasi;
use Illuminate\View\View;

/**
 * Dashboard Pasien - ringkasan reservasi & riwayat kunjungan pribadi.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $pasien = auth()->user()->pasien;

        $stats = [
            'total_kunjungan' => $pasien ? RekamMedis::where('pasien_id', $pasien->id)->count() : 0,
            'reservasi_aktif' => $pasien ? Reservasi::where('pasien_id', $pasien->id)
                                                    ->whereIn('status', ['pending', 'dikonfirmasi'])
                                                    ->count() : 0,
            'reservasi_selesai' => $pasien ? Reservasi::where('pasien_id', $pasien->id)
                                                      ->where('status', 'selesai')->count() : 0,
        ];

        $reservasiTerbaru = $pasien
            ? Reservasi::with('jadwal.dokter')
                ->where('pasien_id', $pasien->id)
                ->orderByDesc('tanggal_reservasi')
                ->limit(5)
                ->get()
            : collect();

        return view('pages.dashboard.pasien', compact('pasien', 'stats', 'reservasiTerbaru'));
    }
}

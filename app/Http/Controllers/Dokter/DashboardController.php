<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;
use App\Models\RekamMedis;
use App\Models\Reservasi;
use Illuminate\View\View;

/**
 * Dashboard Dokter - ringkasan aktivitas pemeriksaan & reservasi.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $dokterId = auth()->id();

        $stats = [
            'emr_hari_ini' => RekamMedis::where('dokter_id', $dokterId)
                                        ->whereDate('tanggal', today())->count(),
            'emr_bulan'    => RekamMedis::where('dokter_id', $dokterId)
                                        ->whereMonth('tanggal', now()->month)->count(),
            'jadwal_aktif' => JadwalDokter::where('dokter_id', $dokterId)->aktif()->count(),
            'reservasi_menunggu' => Reservasi::whereHas('jadwal', fn ($q) => $q->where('dokter_id', $dokterId))
                                              ->where('status', 'pending')
                                              ->count(),
        ];

        $emrTerakhir = RekamMedis::with('pasien')
            ->where('dokter_id', $dokterId)
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        return view('pages.dashboard.dokter', compact('stats', 'emrTerakhir'));
    }
}

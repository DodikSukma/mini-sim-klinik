<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Resep;
use Illuminate\View\View;

/**
 * Dashboard Apoteker - ringkasan antrian resep & status stok obat.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'resep_baru'       => Resep::where('status', 'baru')->count(),
            'resep_diproses'   => Resep::where('status', 'diproses')->count(),
            'resep_siap'       => Resep::where('status', 'siap')->count(),
            'resep_hari_ini'   => Resep::whereDate('created_at', today())->count(),
            'total_obat'       => Obat::count(),
            'obat_stok_rendah' => Obat::where('stok', '<=', 10)->count(),
            'obat_habis'       => Obat::where('stok', 0)->count(),
        ];

        $obatStokRendah = Obat::where('stok', '<=', 10)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        return view('pages.dashboard.apoteker', compact('stats', 'obatStokRendah'));
    }
}

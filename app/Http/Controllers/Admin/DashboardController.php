<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Resep;
use App\Models\User;
use Illuminate\View\View;

/**
 * Admin Dashboard - ringkasan operasional harian klinik.
 * Admin TIDAK bisa melihat detail rekam medis (hanya statistik).
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_pasien'    => Pasien::count(),
            'total_dokter'    => User::where('role', 'dokter')->count(),
            'total_apoteker'  => User::where('role', 'apoteker')->count(),
            'total_obat'      => Obat::count(),
            'kunjungan_hari'  => Kunjungan::whereDate('tanggal', today())->count(),
            'resep_open'      => Resep::open()->count(),
            'stok_rendah'     => Obat::where('stok', '<=', 10)->count(),
        ];

        return view('pages.dashboard.admin', compact('stats'));
    }
}

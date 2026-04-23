<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use Illuminate\View\View;

/**
 * RiwayatController (Pasien) - READ-ONLY access ke rekam medis miliknya sendiri.
 */
class RiwayatController extends Controller
{
    public function index(): View
    {
        $pasien = auth()->user()->pasien;

        $riwayat = $pasien
            ? RekamMedis::with(['dokter', 'resepItems.obat'])
                ->where('pasien_id', $pasien->id)
                ->orderByDesc('tanggal')
                ->get()
            : collect();

        return view('pages.riwayat.index', compact('pasien', 'riwayat'));
    }

    public function show(string $id): View
    {
        $pasien = auth()->user()->pasien;
        abort_if(! $pasien, 403, 'Profil pasien tidak ditemukan.');

        $emr = RekamMedis::with(['dokter', 'resepItems.obat'])
            ->where('pasien_id', $pasien->id)
            ->findOrFail($id);

        return view('pages.riwayat.show', compact('emr'));
    }
}

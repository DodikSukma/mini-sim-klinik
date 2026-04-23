<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * LaporanController (Admin) - laporan kunjungan dan export Excel.
 * Catatan: export Excel memakai maatwebsite/excel (pastikan sudah di-install).
 */
class LaporanController extends Controller
{
    public function kunjungan(Request $request): View
    {
        $dari   = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $kunjungans = Kunjungan::with(['pasien', 'dokter'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pages.laporan.kunjungan', compact('kunjungans', 'dari', 'sampai'));
    }

    /**
     * Export laporan kunjungan ke Excel.
     * Membutuhkan package `maatwebsite/excel`. Jika belum di-install,
     * method ini akan return CSV sederhana sebagai fallback.
     */
    public function exportExcel(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $kunjungans = Kunjungan::with(['pasien', 'dokter'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal', 'desc')
            ->get();

        // Fallback sederhana: CSV download (tanpa dependensi tambahan).
        $filename = 'laporan-kunjungan-' . $dari . '-sd-' . $sampai . '.csv';

        $callback = function () use ($kunjungans) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Tanggal', 'Pasien', 'Dokter', 'Keluhan Awal', 'Status']);

            foreach ($kunjungans as $i => $k) {
                fputcsv($handle, [
                    $i + 1,
                    $k->tanggal?->format('Y-m-d'),
                    $k->pasien->nama ?? '-',
                    $k->dokter->name ?? '-',
                    $k->keluhan_awal,
                    $k->status,
                ]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}

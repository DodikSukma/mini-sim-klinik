<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Msection;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * LaporanController (Admin) - laporan kunjungan dan export CSV.
 * --------------------------------------------------------------------------
 * Root cause: tabel `kunjungans` belum terisi (diisi dokter saat EMR).
 * Solusi: gunakan `Reservasi` (status dikonfirmasi|selesai) sebagai sumber
 * data kunjungan. Reservasi punya section_id langsung → filter poli lebih clean.
 */
class LaporanController extends Controller
{
    public function kunjungan(Request $request): View
    {
        $dari      = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai    = $request->input('sampai', now()->toDateString());
        $sectionId = $request->input('section_id');

        $sections = Msection::aktif()->orderBy('nama')->get();

        $kunjungans = Reservasi::with(['pasien', 'jadwal.dokter', 'section'])
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->whereBetween('tanggal_reservasi', [$dari, $sampai])
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->orderBy('tanggal_reservasi', 'desc')
            ->get();

        return view('pages.laporan.kunjungan', compact(
            'kunjungans', 'dari', 'sampai', 'sections', 'sectionId'
        ));
    }

    /**
     * Export laporan kunjungan ke CSV (fallback tanpa maatwebsite/excel).
     * Menghormati filter tanggal dan poli, kolom Poli langsung dari section_id.
     */
    public function exportExcel(Request $request)
    {
        $dari      = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai    = $request->input('sampai', now()->toDateString());
        $sectionId = $request->input('section_id');

        $kunjungans = Reservasi::with(['pasien', 'jadwal.dokter', 'section'])
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->whereBetween('tanggal_reservasi', [$dari, $sampai])
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->orderBy('tanggal_reservasi', 'desc')
            ->get();

        $sectionSuffix = $sectionId
            ? ('-' . (Msection::find($sectionId)?->slug ?? $sectionId))
            : '';

        $filename = 'laporan-kunjungan-' . $dari . '-sd-' . $sampai . $sectionSuffix . '.csv';

        $callback = function () use ($kunjungans) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Tanggal', 'Pasien', 'Dokter', 'Poli', 'Layanan', 'Catatan', 'Status']);

            foreach ($kunjungans as $i => $k) {
                fputcsv($handle, [
                    $i + 1,
                    $k->tanggal_reservasi?->format('Y-m-d'),
                    $k->pasien?->nama ?? '-',
                    $k->jadwal?->dokter?->name ?? '-',
                    $k->section?->nama ?? '-',
                    strtoupper($k->layanan ?? '-'),
                    $k->catatan ?? '-',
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

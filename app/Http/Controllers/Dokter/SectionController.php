<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Msection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Dokter/SectionController
 * --------------------------------------------------------------------------
 * Endpoint untuk set/clear "active section" dokter.
 * Active section disimpan di session (`dokter_section_id`) dan dipakai
 * oleh PasienController::index() untuk filter list pasien hari ini
 * berdasarkan poli yang dipilih dokter.
 */
class SectionController extends Controller
{
    /**
     * Set active section ke session.
     * Dipanggil via AJAX POST dari select2 di navbar.
     */
    public function set(Request $request): JsonResponse
    {
        $request->validate([
            'section_id' => 'nullable|exists:msections,id',
        ]);

        $sectionId = $request->get('section_id');

        if ($sectionId) {
            session(['dokter_section_id' => (int) $sectionId]);
            $section = Msection::find($sectionId);
            $msg = "Filter aktif: {$section->nama}";
        } else {
            session()->forget('dokter_section_id');
            $msg = 'Filter poli dihapus. Tampilkan semua pasien.';
        }

        return response()->json([
            'status'  => 'success',
            'message' => $msg,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalDokterRequest;
use App\Models\JadwalDokter;
use App\Models\Msection;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * JadwalDokterController (Admin) — CRUD jadwal praktik dokter.
 *
 * Pola: thin controller, semua validasi di JadwalDokterRequest.
 * Guard delete: blokir jika masih ada reservasi pending/dikonfirmasi.
 * Route: admin/jadwals (resource, only: index|store|update|destroy).
 */
class JadwalDokterController extends Controller
{
    /**
     * Tampilkan semua jadwal dokter beserta nama dokter dan poli.
     * Data dokter + poli aktif juga dikirim untuk mengisi select di modal form.
     */
    public function index(): View
    {
        // Eager-load relasi agar tidak N+1 saat render tabel
        $jadwals = JadwalDokter::with(['dokter', 'section'])
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        // Data untuk dropdown pilih dokter di modal
        $dokters  = User::where('role', 'dokter')->orderBy('name')->get();

        // Hanya poli aktif yang bisa dipilih untuk jadwal baru
        $sections = Msection::aktif()->get();

        return view('pages.admin.jadwals.index', compact('jadwals', 'dokters', 'sections'));
    }

    /** Simpan jadwal baru. */
    public function store(JadwalDokterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['aktif'] = $request->boolean('aktif');

        JadwalDokter::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal praktik dokter berhasil ditambahkan.',
        ], Response::HTTP_CREATED);
    }

    /** Perbarui jadwal yang sudah ada. */
    public function update(JadwalDokterRequest $request, JadwalDokter $jadwal): JsonResponse
    {
        $data = $request->validated();
        $data['aktif'] = $request->boolean('aktif');

        $jadwal->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal praktik dokter berhasil diperbarui.',
        ]);
    }

    /**
     * Hapus jadwal.
     *
     * Guard: cegah penghapusan jika masih ada reservasi pending / dikonfirmasi
     * yang terikat ke jadwal ini. Jika dihapus paksa, reservasi ikut terhapus
     * (cascadeOnDelete) — potensi data pasien hilang.
     *
     * Reservasi selesai / dibatalkan boleh tetap ada karena hanya historis.
     */
    public function destroy(JadwalDokter $jadwal): JsonResponse
    {
        $reservasiAktif = $jadwal->reservasis()
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->count();

        if ($reservasiAktif > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => "Jadwal tidak dapat dihapus karena masih memiliki {$reservasiAktif} reservasi aktif "
                           . '(pending / dikonfirmasi). Batalkan reservasi terkait terlebih dahulu.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $dokterNama = $jadwal->dokter?->name ?? 'Dokter';
        $hari       = $jadwal->hari;

        $jadwal->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Jadwal {$dokterNama} hari {$hari} berhasil dihapus.",
        ]);
    }
}

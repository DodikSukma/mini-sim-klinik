<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservasiRequest;
use App\Models\JadwalDokter;
use App\Models\Msection;
use App\Models\Reservasi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * ReservasiController (Pasien)
 * --------------------------------------------------------------------------
 * Flow baru:
 *   1. jadwalDokter()  → list jadwal + tombol Reservasi (modal pilih
 *                        tanggal, poli, layanan, catatan)
 *   2. store()         → simpan reservasi (status='pending'), generate
 *                        no_antrian, redirect ke konfirmasi
 *   3. konfirmasiPage() → tampil "Halaman setelah pilih" dengan no antrian
 *                        + tombol Konfirmasi/Kembali
 *   4. confirm()       → status='dikonfirmasi', redirect ke success
 *   5. successPage()   → tampil "Halaman setelah konfirmasi" + tombol Cetak
 *   6. print()         → generate PDF reservasi via dompdf
 */
class ReservasiController extends Controller
{
    /* ========================================================================
     * 0. API: Ambil Jadwal Dokter Aktif per Section (JSON)
     * Dipakai AJAX di wizard pemilihan poli → dokter.
     * ======================================================================*/
    public function jadwalsBySection(int $sectionId): JsonResponse
    {
        $jadwals = JadwalDokter::with('dokter')
            ->where('section_id', $sectionId)
            ->aktif()
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $jadwals->map(fn ($j) => [
                'id'          => $j->id,
                'dokter'      => $j->dokter?->name ?? '-',
                'hari'        => $j->hari,
                'jam_mulai'   => substr($j->jam_mulai ?? '', 0, 5),
                'jam_selesai' => substr($j->jam_selesai ?? '', 0, 5),
                'kuota'       => $j->kuota,
            ]),
        ]);
    }

    /* ========================================================================
     * 1. List Jadwal Dokter
     * ======================================================================*/
    public function jadwalDokter(): View
    {
        $jadwals = JadwalDokter::with(['dokter', 'section'])
            ->aktif()
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $dokters  = User::where('role', 'dokter')->orderBy('name')->get();
        $sections = Msection::aktif()->get();

        return view('pages.reservasi.jadwal', compact('jadwals', 'dokters', 'sections'));
    }

    /* ========================================================================
     * 2. List Reservasi Pasien
     * ======================================================================*/
    public function index(): View
    {
        $pasien = auth()->user()->pasien;

        $reservasis = $pasien
            ? Reservasi::with(['jadwal.dokter', 'section'])
                ->where('pasien_id', $pasien->id)
                ->orderByDesc('tanggal_reservasi')
                ->get()
            : collect();

        $jadwals  = JadwalDokter::with(['dokter', 'section'])->aktif()->get();
        $sections = Msection::aktif()->get();

        return view('pages.reservasi.index', compact('reservasis', 'jadwals', 'sections'));
    }

    /* ========================================================================
     * 3. Store Reservasi Baru
     * ======================================================================*/
    public function store(ReservasiRequest $request): JsonResponse
    {
        $pasien = auth()->user()->pasien;
        if (! $pasien) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Profil pasien tidak ditemukan. Hubungi admin.',
            ], 400);
        }

        $data = $request->validated();

        // Cek kuota jadwal di tanggal yang dipilih
        $jadwal = JadwalDokter::findOrFail($data['jadwal_id']);
        $sudahDibook = Reservasi::where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal_reservasi', $data['tanggal_reservasi'])
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->count();

        if ($sudahDibook >= $jadwal->kuota) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kuota jadwal sudah penuh pada tanggal tersebut.',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Generate no antrian per poli per tanggal
            $section   = Msection::findOrFail($data['section_id']);
            $noAntrian = $section->generateNoAntrian($data['tanggal_reservasi']);

            $reservasi = Reservasi::create([
                'pasien_id'         => $pasien->id,
                'jadwal_id'         => $data['jadwal_id'],
                'section_id'        => $data['section_id'],
                'layanan'           => $data['layanan'],
                // Simpan no BPJS hanya saat layanan BPJS; kosongkan untuk umum
                'no_bpjs'           => $data['layanan'] === 'bpjs' ? ($data['no_bpjs'] ?? null) : null,
                'no_antrian'        => $noAntrian,
                'tanggal_reservasi' => $data['tanggal_reservasi'],
                'status'            => 'pending',
                'catatan'           => $data['catatan'] ?? null,
            ]);

            DB::commit();

            return response()->json([
                'status'   => 'success',
                'message'  => 'Reservasi berhasil dibuat. Silakan konfirmasi.',
                // Frontend akan redirect ke halaman konfirmasi
                'redirect' => route('pasien.reservasi.konfirmasi', $reservasi->id),
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal membuat reservasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /* ========================================================================
     * 4. Halaman Konfirmasi (preview no antrian)
     * --------------------------------------------------------------------
     * Halaman ini sesuai screenshot "Halaman setelah pilih" — tampilkan
     * no antrian + tombol "Konfirmasi Reservasi" / "Kembali".
     * ======================================================================*/
    public function konfirmasiPage(string $id): View
    {
        $reservasi = $this->ambilReservasiPasien($id);

        $reservasi->load(['jadwal.dokter', 'section', 'pasien']);

        return view('pages.reservasi.konfirmasi', compact('reservasi'));
    }

    /**
     * Aksi: konfirmasi reservasi (status pending → dikonfirmasi).
     */
    public function confirm(string $id): RedirectResponse
    {
        $reservasi = $this->ambilReservasiPasien($id);

        if ($reservasi->status === 'pending') {
            $reservasi->update(['status' => 'dikonfirmasi']);
        }

        return redirect()->route('pasien.reservasi.success', $reservasi->id);
    }

    /* ========================================================================
     * 5. Halaman Success (sudah dikonfirmasi, bisa cetak)
     * ======================================================================*/
    public function successPage(string $id): View
    {
        $reservasi = $this->ambilReservasiPasien($id);
        $reservasi->load(['jadwal.dokter', 'section', 'pasien']);

        return view('pages.reservasi.success', compact('reservasi'));
    }

    /* ========================================================================
     * 6. Cancel reservasi
     * ======================================================================*/
    public function cancel(string $id): JsonResponse
    {
        $reservasi = $this->ambilReservasiPasien($id);

        if (in_array($reservasi->status, ['selesai', 'dibatalkan'], true)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Reservasi sudah final, tidak bisa dibatalkan.',
            ], 400);
        }

        $reservasi->update(['status' => 'dibatalkan']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Reservasi berhasil dibatalkan.',
        ]);
    }

    /* ========================================================================
     * 7. Cetak PDF Bukti Reservasi
     * ======================================================================*/
    public function print(string $id)
    {
        $reservasi = $this->ambilReservasiPasien($id);
        $reservasi->load(['jadwal.dokter', 'section', 'pasien']);

        $pdf = Pdf::loadView('pages.reservasi.print', compact('reservasi'))
                  ->setPaper('A5', 'portrait');

        $filename = "reservasi-{$reservasi->no_antrian}.pdf";
        return $pdf->stream($filename);
    }

    /* ========================================================================
     * Helper internal
     * ======================================================================*/

    /**
     * Ambil reservasi & pastikan milik pasien yg login.
     * Throw 403 kalau bukan, 404 kalau tidak ada.
     */
    private function ambilReservasiPasien(string $id): Reservasi
    {
        $pasien    = auth()->user()->pasien;
        $reservasi = Reservasi::findOrFail($id);

        if (! $pasien || $reservasi->pasien_id !== $pasien->id) {
            abort(403, 'Reservasi ini bukan milik Anda.');
        }

        return $reservasi;
    }
}

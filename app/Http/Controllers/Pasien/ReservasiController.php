<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * ReservasiController (Pasien) - booking jadwal dokter.
 */
class ReservasiController extends Controller
{
    // Menampilkan semua jadwal dokter aktif
    public function jadwalDokter(): View
    {
        $jadwals = JadwalDokter::with('dokter')
            ->aktif()
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $dokters = User::where('role', 'dokter')->orderBy('name')->get();

        return view('pages.reservasi.jadwal', compact('jadwals', 'dokters'));
    }

    // Halaman list reservasi milik pasien + form booking
    public function index(): View
    {
        $pasien = auth()->user()->pasien;

        $reservasis = $pasien
            ? Reservasi::with('jadwal.dokter')
                ->where('pasien_id', $pasien->id)
                ->orderByDesc('tanggal_reservasi')
                ->get()
            : collect();

        $jadwals = JadwalDokter::with('dokter')->aktif()->get();

        return view('pages.reservasi.index', compact('reservasis', 'jadwals'));
    }

    public function store(Request $request): JsonResponse
    {
        $pasien = auth()->user()->pasien;
        if (! $pasien) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Profil pasien tidak ditemukan. Hubungi admin.',
            ], 400);
        }

        $data = $request->validate([
            'jadwal_id'         => 'required|exists:jadwal_dokters,id',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'catatan'           => 'nullable|string|max:500',
        ]);

        // Cek kuota: jumlah reservasi existing di jadwal & tanggal yang sama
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

        Reservasi::create([
            'pasien_id'         => $pasien->id,
            'jadwal_id'         => $data['jadwal_id'],
            'tanggal_reservasi' => $data['tanggal_reservasi'],
            'status'            => 'pending',
            'catatan'           => $data['catatan'] ?? null,
        ]);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Reservasi berhasil dibuat. Mohon tunggu konfirmasi admin.',
            'redirect' => route('pasien.reservasi.index'),
        ], Response::HTTP_CREATED);
    }

    public function cancel(string $id): JsonResponse
    {
        $pasien    = auth()->user()->pasien;
        $reservasi = Reservasi::findOrFail($id);

        if (! $pasien || $reservasi->pasien_id !== $pasien->id) {
            return response()->json(['status' => 'error', 'message' => 'Tidak berwenang.'], 403);
        }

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
}

<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JadwalDokter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * JadwalController (Dokter) - mengelola jadwal praktik milik dokter
 * yang sedang login. Resource controller dengan JSON response untuk
 * kompatibilitas dengan mini-framework AJAX di main.js.
 */
class JadwalController extends Controller
{
    public function index(): View
    {
        $jadwals = JadwalDokter::where('dokter_id', auth()->id())
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('pages.jadwal.index', compact('jadwals'));
    }

    public function create(): View
    {
        return view('pages.jadwal.form');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateJadwal($request);
        $data['dokter_id'] = auth()->id();

        JadwalDokter::create($data);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Jadwal berhasil ditambahkan.',
            'redirect' => route('dokter.jadwal.index'),
        ], Response::HTTP_CREATED);
    }

    public function show(string $id): JsonResponse
    {
        $jadwal = JadwalDokter::where('dokter_id', auth()->id())->findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $jadwal]);
    }

    public function edit(string $id): JsonResponse
    {
        return $this->show($id);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $jadwal = JadwalDokter::where('dokter_id', auth()->id())->findOrFail($id);
        $jadwal->update($this->validateJadwal($request));

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal berhasil diperbarui.',
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $jadwal = JadwalDokter::where('dokter_id', auth()->id())->findOrFail($id);
        $jadwal->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal berhasil dihapus.',
        ]);
    }

    // Shared validation rule untuk store & update
    protected function validateJadwal(Request $request): array
    {
        return $request->validate([
            'hari'         => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai',
            'kuota'        => 'required|integer|min:1|max:100',
            'aktif'        => 'nullable|boolean',
        ]);
    }
}

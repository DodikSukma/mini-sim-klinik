<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use App\Http\Requests\ObatRequest;
use App\Models\Obat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * ObatController - CRUD master data obat untuk role Apoteker.
 * Seluruh method store/update/destroy mengembalikan JSON (konsumsi .ajax-form).
 */
class ObatController extends Controller
{
    // Menampilkan daftar obat dalam tabel .data-table + modal input
    public function index(): View
    {
        $obats = Obat::orderBy('created_at', 'desc')->get();
        return view('pages.obat.index', compact('obats'));
    }

    // Menyimpan obat baru via AJAX
    public function store(ObatRequest $request): JsonResponse
    {
        try {
            $obat = Obat::create($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => "Obat '{$obat->nama_obat}' berhasil ditambahkan ke master data.",
                'data'    => $obat,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data obat: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        $obat = Obat::findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $obat]);
    }

    public function update(ObatRequest $request, string $id): JsonResponse
    {
        try {
            $obat = Obat::findOrFail($id);
            $obat->update($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => "Data obat '{$obat->nama_obat}' berhasil diperbarui.",
                'data'    => $obat,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $obat = Obat::findOrFail($id);
            $nama = $obat->nama_obat;
            $obat->delete();

            return response()->json([
                'status'  => 'success',
                'message' => "Obat '{$nama}' telah dihapus.",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghapus obat: ' . $e->getMessage(),
            ], 500);
        }
    }
}

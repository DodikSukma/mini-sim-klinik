<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SectionRequest;
use App\Models\Msection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * SectionController (Admin) — CRUD master data poliklinik (Msection).
 *
 * Pola: thin controller, logika slug diisolasi ke uniqueSlug().
 * Semua respons AJAX mengembalikan JSON { status, message }.
 * Route: admin/sections (resource, only: index|store|update|destroy).
 */
class SectionController extends Controller
{
    /** Tampilkan daftar semua poliklinik, terurut berdasarkan urutan lalu nama. */
    public function index(): View
    {
        $sections = Msection::withCount('jadwalDokters')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('pages.admin.sections.index', compact('sections'));
    }

    /** Simpan poliklinik baru. */
    public function store(SectionRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Auto-generate slug unik dari nama poli
        $data['slug']   = $this->uniqueSlug($data['nama']);
        $data['aktif']  = $request->boolean('aktif');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        Msection::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Poliklinik baru berhasil ditambahkan.',
        ], Response::HTTP_CREATED);
    }

    /**
     * Perbarui data poliklinik.
     * Slug di-regenerasi hanya jika nama berubah.
     */
    public function update(SectionRequest $request, Msection $section): JsonResponse
    {
        $data = $request->validated();

        if ($data['nama'] !== $section->nama) {
            $data['slug'] = $this->uniqueSlug($data['nama'], $section->id);
        }

        $data['aktif']  = $request->boolean('aktif');
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        $section->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data poliklinik berhasil diperbarui.',
        ]);
    }

    /**
     * Hapus poliklinik.
     *
     * Guard: cegah penghapusan jika masih ada jadwal dokter aktif.
     * FK pada DB sudah nullOnDelete() untuk reservasis + jadwal_dokters,
     * tetapi menghapus poli dengan jadwal aktif akan membuat jadwal menjadi
     * "tanpa poli" (section_id = NULL) — yang membingungkan pasien.
     */
    public function destroy(Msection $section): JsonResponse
    {
        $jadwalAktif = $section->jadwalDokters()->where('aktif', true)->count();

        if ($jadwalAktif > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => "Poliklinik tidak dapat dihapus karena masih memiliki {$jadwalAktif} jadwal dokter aktif. "
                           . 'Nonaktifkan atau pindahkan jadwal terkait terlebih dahulu.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $section->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Poliklinik \"{$section->nama}\" berhasil dihapus.",
        ]);
    }

    // -------------------------------------------------------------------------
    // Helper
    // -------------------------------------------------------------------------

    /**
     * Generate slug unik berdasarkan nama.
     * Jika slug dasar sudah ada, tambahkan suffix angka: poli-umum-2, dll.
     *
     * @param  string   $nama       Nama poliklinik
     * @param  int|null $excludeId  ID yang dikecualikan saat update
     */
    private function uniqueSlug(string $nama, ?int $excludeId = null): string
    {
        $base = Str::slug($nama);
        $slug = $base;
        $i    = 2;

        while (
            Msection::where('slug', $slug)
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}

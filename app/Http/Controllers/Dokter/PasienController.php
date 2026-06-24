<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Cppt;
use App\Models\DokumenPasien;
use App\Models\Mdokumen;
use App\Models\Msection;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\Resep;
use App\Models\Reservasi;
use Illuminate\Http\Request;

/**
 * Dokter/PasienController
 * --------------------------------------------------------------------------
 * Handle alur dokter setelah dashboard:
 *   1. index()     → list pasien (tabel registrasi pasien)
 *   2. dashboard() → patient dashboard dengan 3 tab (Assesmen, CPPT, Resep)
 *
 * Note: admin TIDAK bisa akses halaman ini (role middleware di routes).
 */
class PasienController extends Controller
{
    /**
     * Halaman list pasien (mirip screenshot "Registrasi Pasien").
     * Default: tampilkan pasien hari ini. Bisa di-filter via query string.
     */
    public function index(Request $request)
    {
        // Gunakan section_id dari URL saja (explicit), bukan session,
        // supaya dokter tetap bisa lihat SEMUA pasien tanpa terblokir filter poli.
        // Tombol "Hapus Filter" di view akan benar-benar menghapus filter.
        $sectionId = $request->get('section_id');

        $query = Pasien::query()
            ->with(['user'])
            ->orderByDesc('created_at');

        // Filter pencarian nama / NRM
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telp', 'like', "%{$search}%");
            });
        }

        // Filter by section: tampilkan pasien yg punya reservasi aktif di poli tsb
        if ($sectionId) {
            $query->whereHas('reservasis', function ($q) use ($sectionId) {
                $q->where('section_id', $sectionId)
                  ->whereIn('status', ['pending', 'dikonfirmasi']);
            });
        }

        $pasiens     = $query->paginate(50)->withQueryString();
        $sections    = Msection::aktif()->get();
        $sectionAktif = $sectionId ? Msection::find($sectionId) : null;

        // Hitung antrian per pasien (untuk display di tabel)
        $reservasiHariIni = Reservasi::with('section')
            ->whereDate('tanggal_reservasi', today())
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->get()
            ->keyBy('pasien_id');

        return view('pages.dokter.pasien.index', compact(
            'pasiens', 'sections', 'sectionAktif', 'reservasiHariIni'
        ));
    }

    /**
     * Dashboard pasien — tampilan 3-tab (Assesmen, CPPT/SOAP, Order Resep).
     * Aggregate semua data yang dibutuhkan semua tab biar hemat query.
     */
    public function dashboard(Pasien $pasien)
    {
        // Fetch the active/latest reservation today/overall for this patient matching this doctor's schedule
        $activeReservasi = Reservasi::where('pasien_id', $pasien->id)
            ->whereIn('status', ['pending', 'dikonfirmasi', 'selesai'])
            ->whereHas('jadwal', function ($q) {
                $q->where('dokter_id', auth()->id());
            })
            ->latest()
            ->first();

        // Master dokumen untuk populate select2 "Tambah Formulir"
        $mdokumens = Mdokumen::aktif()->get();

        // Tab 1: Assesmen — semua form yang pernah dibuat untuk pasien
        $assesmens = DokumenPasien::with(['mdokumen', 'user'])
            ->where('pasien_id', $pasien->id)
            ->where('status', 'aktif')
            ->latest()
            ->get();

        // Tab 2: CPPT history (col kanan)
        $cppts = Cppt::with('dokter')
            ->where('pasien_id', $pasien->id)
            ->latest()
            ->get();

        // Tab 3: Order Resep history (col kanan)
        // Ambil resep via RekamMedis → pasien
        $reseps = Resep::with(['rekamMedis.pasien', 'apoteker', 'rekamMedis.resepItems.obat'])
            ->whereHas('rekamMedis', fn($q) => $q->where('pasien_id', $pasien->id))
            ->latest()
            ->get();

        // Master obat untuk dropdown di form order resep (tab 3).
        // Data di-pass dari controller (thin view — view tidak query DB).
        $obats = Obat::where('stok', '>', 0)
            ->orderBy('nama_obat')
            ->get(['id', 'nama_obat', 'satuan', 'stok']);

        // Rekam Medis (EMR) untuk tab Assesmen — gabungkan EMR lama ke halaman ini
        $rekamMedis = RekamMedis::with(['pasien', 'resepItems.obat'])
            ->where('pasien_id', $pasien->id)
            ->where('dokter_id', auth()->id())
            ->orderByDesc('tanggal')
            ->get();

        // Pasien list (untuk dropdown select di form input EMR baru)
        $allPasiens = Pasien::orderBy('nama')->get();

        return view('pages.dokter.pasien.dashboard', compact(
            'pasien', 'mdokumens', 'assesmens', 'cppts', 'reseps', 'obats',
            'rekamMedis', 'allPasiens', 'activeReservasi'
        ));
    }

    /**
     * Confirm the completion of a patient examination by the Doctor.
     */
    public function selesaiPemeriksaan(Request $request, Pasien $pasien, Reservasi $reservasi)
    {
        // Validate reservation ownership
        if ($reservasi->pasien_id !== $pasien->id || $reservasi->jadwal->dokter_id !== auth()->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid reservation or reservation does not belong to this doctor.'
            ], 403);
        }

        // Update reservation status to selesai
        $reservasi->update(['status' => 'selesai']);

        return response()->json([
            'status' => 'success',
            'message' => 'Status pemeriksaan pasien berhasil diperbarui menjadi Selesai.',
            'redirect' => route('dokter.pasien.dashboard', $pasien->id)
        ]);
    }
}

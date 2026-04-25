<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DokumenPasien;
use App\Models\Mdokumen;
use App\Models\Pasien;
use Illuminate\Http\Request;

/**
 * Dokter/DokumenController (Dispatcher)
 * --------------------------------------------------------------------------
 * Controller ini BUKAN implementasi form spesifik — melainkan dispatcher.
 * Tugasnya: terima slug dari request, resolve ke controller spesifik via
 * config/dokumen-forms.php, lalu delegate.
 *
 * Flow:
 *   User klik tombol Tambah Formulir → select2 pilih form →
 *   Frontend call GET /dokter/pasien/{pasien}/dokumen/form?slug=xxx →
 *   Controller ini resolve config → return view form_view (HTML modal body)
 *
 * Ini membuat penambahan form baru di masa depan nggak perlu ubah route/
 * dispatcher — cukup register di config + buat MVC spesifik.
 */
class DokumenController extends Controller
{
    /**
     * Render body modal form berdasarkan slug.
     * Dipanggil via AJAX GET saat user pilih form di select2.
     */
    public function form(Request $request, Pasien $pasien)
    {
        $slug = $request->get('slug');
        $mdokumen = Mdokumen::where('slug', $slug)->firstOrFail();
          $isView = $request->get('isView') == 1;
        $config = $mdokumen->getMvcConfig();
        if (!$config) {
            return response()->json([
                'status'  => 'error',
                'message' => "Form '{$slug}' belum terdaftar di registry.",
            ], 404);
        }

        // Optional: kalau ada id (edit mode), load existing record
        $record = null;
        if ($request->filled('id')) {
            $modelClass = $config['model'];
            $record = $modelClass::findOrFail($request->get('id'));
        }

        return view($config['form_view'], [
            'pasien'   => $pasien,
            'mdokumen' => $mdokumen,
            'record'   => $record,
            'isView' => $isView
        ]);
    }

    /**
     * Store dokumen baru — delegate ke controller spesifik.
     * Alasan delegate: tiap controller spesifik punya validasi + business
     * logic yang unik (misal generate no surat, hitung lama istirahat, dll).
     *
     * PENTING: pakai app()->call() supaya Laravel auto-resolve FormRequest
     * dari type-hint method spesifik (termasuk trigger validation).
     * Kalau manual $controller->store($request, ...), FormRequest nggak kebentuk.
     */
    public function store(Request $request, Pasien $pasien, string $slug)
    {
        $mdokumen = Mdokumen::where('slug', $slug)->firstOrFail();
        $config   = $mdokumen->getMvcConfig();

        if (!$config) {
            return response()->json([
                'status'  => 'error',
                'message' => "Form '{$slug}' belum terdaftar.",
            ], 404);
        }

        $controller = app($config['controller']);

        // Container-based method injection: FormRequest akan di-resolve
        // otomatis berdasarkan type-hint di method spesifik.
        return app()->call([$controller, 'store'], [
            'pasien'   => $pasien,
            'mdokumen' => $mdokumen,
        ]);
    }

    /**
     * Update — delegate ke controller spesifik (juga via app()->call()).
     */
    public function update(Request $request, Pasien $pasien, DokumenPasien $dokumenPasien)
    {
        $mdokumen = $dokumenPasien->mdokumen;
        $config   = $mdokumen->getMvcConfig();

        if (!$config) {
            return response()->json(['status' => 'error', 'message' => 'Form tidak dikenali.'], 404);
        }

        $controller = app($config['controller']);

        return app()->call([$controller, 'update'], [
            'pasien'        => $pasien,
            'dokumenPasien' => $dokumenPasien,
        ]);
    }

    /**
     * Delete (soft) — set status nonaktif, biarkan detail record utuh untuk audit.
     */
    public function destroy(Pasien $pasien, DokumenPasien $dokumenPasien)
    {
        $dokumenPasien->update(['status' => 'nonaktif']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Dokumen berhasil dinonaktifkan.',
        ]);
    }

    /**
     * Print PDF — delegate ke controller spesifik (tiap form punya template PDF sendiri).
     */
    public function print(Pasien $pasien, DokumenPasien $dokumenPasien)
    {
        $mdokumen = $dokumenPasien->mdokumen;
        $config   = $mdokumen->getMvcConfig();

        if (!$config || empty($config['printable'])) {
            abort(404, 'Form ini tidak support print.');
        }

        $controller = app($config['controller']);
        return $controller->print($pasien, $dokumenPasien);
    }

    /**
     * Show detail (untuk view/edit di modal).
     */
    public function show(Pasien $pasien, DokumenPasien $dokumenPasien)
    {
        $detail = $dokumenPasien->resolveDetail();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'dokumen_pasien' => $dokumenPasien,
                'detail'         => $detail,
            ],
        ]);
    }
}

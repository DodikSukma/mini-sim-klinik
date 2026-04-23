<?php

/**
 * ==========================================================================
 *  SIM KLINIK - Dokumen Forms Registry
 * --------------------------------------------------------------------------
 *  Registry mapping slug → MVC. Setiap form EMR (Surat Sakit, Surat Sehat,
 *  Rujukan, dll) didaftarkan di sini. Slug HARUS sinkron dengan kolom
 *  `mdokumens.slug` di database.
 *
 *  Cara nambah form baru:
 *    1. Insert row baru di tabel `mdokumens` (via seeder atau manual SQL)
 *    2. Buat Migration + Model di App\Models\Dokumen\{NamaForm}
 *    3. Buat Controller di App\Http\Controllers\Dokter\Dokumen\{NamaForm}Controller
 *    4. Buat FormRequest di App\Http\Requests\Dokumen\{NamaForm}Request
 *    5. Buat Views di resources/views/pages/dokter/dokumen/{slug}/{form,show,print}
 *    6. Daftarkan slug + class di array di bawah ini
 *
 *  Controller HARUS implement method: form, store, edit, update, destroy, print
 * ==========================================================================
 */

return [

    'surat_keterangan_sakit' => [
        'model'      => \App\Models\Dokumen\SuratKeteranganSakit::class,
        'controller' => \App\Http\Controllers\Dokter\Dokumen\SuratKeteranganSakitController::class,
        'request'    => \App\Http\Requests\Dokumen\SuratKeteranganSakitRequest::class,
        'form_view'  => 'pages.dokter.dokumen.surat-keterangan-sakit.form',
        'show_view'  => 'pages.dokter.dokumen.surat-keterangan-sakit.show',
        'print_view' => 'pages.dokter.dokumen.surat-keterangan-sakit.print',
        'label'      => 'Surat Keterangan Sakit',
        'printable'  => true,
    ],

    // ========================================================================
    // CONTOH untuk masa depan — uncomment kalau sudah buat MVC-nya:
    // ========================================================================

    // 'surat_keterangan_sehat' => [
    //     'model'      => \App\Models\Dokumen\SuratKeteranganSehat::class,
    //     'controller' => \App\Http\Controllers\Dokter\Dokumen\SuratKeteranganSehatController::class,
    //     'request'    => \App\Http\Requests\Dokumen\SuratKeteranganSehatRequest::class,
    //     'form_view'  => 'pages.dokter.dokumen.surat-keterangan-sehat.form',
    //     'show_view'  => 'pages.dokter.dokumen.surat-keterangan-sehat.show',
    //     'print_view' => 'pages.dokter.dokumen.surat-keterangan-sehat.print',
    //     'label'      => 'Surat Keterangan Sehat',
    //     'printable'  => true,
    // ],

    // 'surat_rujukan' => [
    //     'model'      => \App\Models\Dokumen\SuratRujukan::class,
    //     'controller' => \App\Http\Controllers\Dokter\Dokumen\SuratRujukanController::class,
    //     'request'    => \App\Http\Requests\Dokumen\SuratRujukanRequest::class,
    //     'form_view'  => 'pages.dokter.dokumen.surat-rujukan.form',
    //     'show_view'  => 'pages.dokter.dokumen.surat-rujukan.show',
    //     'print_view' => 'pages.dokter.dokumen.surat-rujukan.print',
    //     'label'      => 'Surat Rujukan',
    //     'printable'  => true,
    // ],

];

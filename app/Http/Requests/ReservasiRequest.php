<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ReservasiRequest - validasi pembuatan reservasi pasien.
 * --------------------------------------------------------------------------
 * Pasien wajib pilih jadwal, poli (section), layanan (BPJS/Umum),
 * dan tanggal. Catatan opsional.
 */
class ReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya role pasien yang boleh buat reservasi
        return auth()->check() && auth()->user()->role === 'pasien';
    }

    public function rules(): array
    {
        return [
            'jadwal_id'         => 'required|exists:jadwal_dokters,id',
            'section_id'        => 'required|exists:msections,id',
            'layanan'           => 'required|in:bpjs,umum',
            // no_bpjs: wajib diisi hanya ketika pasien pilih layanan BPJS.
            // Validasi format 13 digit (standar BPJS Kesehatan Indonesia).
            'no_bpjs'           => 'required_if:layanan,bpjs|nullable|string|digits:13',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'catatan'           => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_id.required'               => 'Jadwal dokter wajib dipilih.',
            'section_id.required'              => 'Poli klinik wajib dipilih.',
            'section_id.exists'                => 'Poli klinik tidak valid.',
            'layanan.required'                 => 'Jenis layanan (BPJS / Umum) wajib dipilih.',
            'layanan.in'                       => 'Jenis layanan harus BPJS atau Umum.',
            'no_bpjs.required_if'              => 'Nomor BPJS wajib diisi ketika memilih layanan BPJS.',
            'no_bpjs.digits'                   => 'Nomor BPJS harus tepat 13 digit angka.',
            'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi minimal hari ini.',
        ];
    }
}

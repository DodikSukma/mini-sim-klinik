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
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'catatan'           => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_id.required'    => 'Jadwal dokter wajib dipilih.',
            'section_id.required'   => 'Poli klinik wajib dipilih.',
            'section_id.exists'     => 'Poli klinik tidak valid.',
            'layanan.required'      => 'Jenis layanan (BPJS / Umum) wajib dipilih.',
            'layanan.in'            => 'Jenis layanan harus BPJS atau Umum.',
            'tanggal_reservasi.after_or_equal' => 'Tanggal reservasi minimal hari ini.',
        ];
    }
}

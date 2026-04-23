<?php

namespace App\Http\Requests\Dokumen;

use Illuminate\Foundation\Http\FormRequest;

/**
 * SuratKeteranganSakitRequest
 * --------------------------------------------------------------------------
 * FormRequest untuk form surat keterangan sakit. Hanya dokter yang boleh
 * submit (authorization check via role).
 */
class SuratKeteranganSakitRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya dokter yang boleh submit form ini
        return auth()->check() && auth()->user()->role === 'dokter';
    }

    public function rules(): array
    {
        return [
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'diagnosa'        => 'required|string|max:1000',
            'keterangan'      => 'nullable|string|max:2000',
            'kunjungan_id'    => 'nullable|exists:kunjungans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_mulai.required'    => 'Tanggal mulai istirahat wajib diisi.',
            'tanggal_selesai.required'  => 'Tanggal selesai istirahat wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'diagnosa.required'         => 'Diagnosa wajib diisi.',
        ];
    }
}

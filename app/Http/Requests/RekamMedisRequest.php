<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * RekamMedisRequest - validasi input/update Rekam Medis (Mini EMR).
 * Authorization: hanya role `dokter`.
 */
class RekamMedisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'dokter';
    }

    public function rules(): array
    {
        return [
            'pasien_id'    => 'required|exists:pasiens,id',
            'kunjungan_id' => 'nullable|exists:kunjungans,id',
            'tanggal'      => 'required|date',
            'keluhan'      => 'required|string|min:5|max:1000',
            'diagnosa'     => 'required|string|min:3|max:500',
            'tindakan'     => 'required|string|min:3|max:1000',
            'resep'        => 'nullable|string|max:1000',

            'resep_items'            => 'nullable|array',
            'resep_items.*.obat_id'  => 'required_with:resep_items|exists:obats,id',
            'resep_items.*.jumlah'   => 'required_with:resep_items|integer|min:1',
            'resep_items.*.aturan'   => 'required_with:resep_items|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'pasien_id.required' => 'Pasien wajib dipilih.',
            'pasien_id.exists'   => 'Data pasien tidak ditemukan.',
            'tanggal.required'   => 'Tanggal pemeriksaan wajib diisi.',
            'keluhan.required'   => 'Keluhan pasien wajib diisi.',
            'keluhan.min'        => 'Keluhan minimal 5 karakter.',
            'diagnosa.required'  => 'Diagnosa wajib diisi oleh dokter.',
            'tindakan.required'  => 'Tindakan medis wajib diisi.',
        ];
    }
}

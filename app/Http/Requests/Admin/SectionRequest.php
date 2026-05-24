<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * SectionRequest — validasi form tambah/edit poliklinik (Msection).
 * Authorization: hanya role `admin`.
 */
class SectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        // Ambil ID record yang sedang di-edit (untuk unique ignore)
        $id = $this->route('section')?->id ?? 'NULL';

        return [
            'nama'         => 'required|string|max:100',
            'kode_antrian' => 'required|string|max:5|unique:msections,kode_antrian,' . $id . ',id',
            'icon'         => 'nullable|string|max:50',
            'keterangan'   => 'nullable|string|max:500',
            'urutan'       => 'nullable|integer|min:0',
            // aktif (boolean checkbox) ditangani controller via $request->boolean('aktif')
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'         => 'Nama poliklinik wajib diisi.',
            'nama.max'              => 'Nama poliklinik maksimal 100 karakter.',
            'kode_antrian.required' => 'Kode antrian wajib diisi.',
            'kode_antrian.max'      => 'Kode antrian maksimal 5 karakter.',
            'kode_antrian.unique'   => 'Kode antrian sudah digunakan poliklinik lain.',
            'urutan.integer'        => 'Urutan tampilan harus berupa angka.',
            'urutan.min'            => 'Urutan tampilan tidak boleh negatif.',
        ];
    }
}

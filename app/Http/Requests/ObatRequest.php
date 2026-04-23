<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ObatRequest - FormRequest untuk validasi master data obat.
 * Authorization: hanya role `apoteker`.
 */
class ObatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'apoteker';
    }

    public function rules(): array
    {
        $obatId = $this->route('obat');

        return [
            'nama_obat'  => 'required|string|max:150|unique:obats,nama_obat,' . ($obatId ?? 'NULL') . ',id',
            'jenis'      => 'required|in:tablet,kapsul,sirup,salep,injeksi,drops',
            'satuan'     => 'required|string|max:20',
            'stok'       => 'required|integer|min:0',
            'harga'      => 'required|numeric|min:0',
            'dosis'      => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.unique'   => 'Nama obat sudah terdaftar di sistem.',
            'jenis.required'     => 'Jenis obat wajib dipilih.',
            'jenis.in'           => 'Jenis obat tidak valid.',
            'stok.required'      => 'Stok obat wajib diisi.',
            'stok.integer'       => 'Stok harus berupa angka bulat.',
            'stok.min'           => 'Stok tidak boleh negatif.',
            'harga.required'     => 'Harga obat wajib diisi.',
            'harga.numeric'      => 'Harga harus berupa angka.',
        ];
    }
}

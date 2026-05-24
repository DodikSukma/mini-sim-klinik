<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * JadwalDokterRequest — validasi form tambah/edit jadwal praktik dokter.
 * Authorization: hanya role `admin`.
 */
class JadwalDokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'dokter_id'   => 'required|exists:users,id',
            'section_id'  => 'required|exists:msections,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'kuota'       => 'required|integer|min:1|max:200',
            // aktif (boolean checkbox) ditangani controller via $request->boolean('aktif')
        ];
    }

    public function messages(): array
    {
        return [
            'dokter_id.required'    => 'Dokter wajib dipilih.',
            'dokter_id.exists'      => 'Dokter yang dipilih tidak ditemukan di sistem.',
            'section_id.required'   => 'Poliklinik wajib dipilih.',
            'section_id.exists'     => 'Poliklinik yang dipilih tidak ditemukan di sistem.',
            'hari.required'         => 'Hari praktik wajib dipilih.',
            'hari.in'               => 'Hari praktik tidak valid.',
            'jam_mulai.required'    => 'Jam mulai praktik wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid (contoh: 08:00).',
            'jam_selesai.required'  => 'Jam selesai praktik wajib diisi.',
            'jam_selesai.after'     => 'Jam selesai harus lebih akhir dari jam mulai.',
            'kuota.required'        => 'Kuota harian wajib diisi.',
            'kuota.min'             => 'Kuota minimal 1 pasien per hari.',
            'kuota.max'             => 'Kuota maksimal 200 pasien per hari.',
        ];
    }
}

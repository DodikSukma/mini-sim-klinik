<?php

namespace Database\Seeders;

use App\Models\JadwalDokter;
use App\Models\Mdokumen;
use App\Models\Msection;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder - seed data demo untuk SIM Klinik.
 * Menghasilkan 1 akun per role + beberapa master data untuk testing cepat.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================
        // 1) Akun demo per role
        // ============================================
        $admin = User::create([
            'name'     => 'Admin Klinik',
            'email'    => 'admin@klinik.test',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        $dokter = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'dokter@klinik.test',
            'password' => 'password',
            'role'     => 'dokter',
        ]);

        $apoteker = User::create([
            'name'     => 'Siti Rahayu',
            'email'    => 'apoteker@klinik.test',
            'password' => 'password',
            'role'     => 'apoteker',
        ]);

        $userPasien = User::create([
            'name'     => 'Andi Wijaya',
            'email'    => 'pasien@klinik.test',
            'password' => 'password',
            'role'     => 'pasien',
        ]);

        // Profil pasien terkait user
        Pasien::create([
            'user_id'       => $userPasien->id,
            'nama'          => 'Andi Wijaya',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1995-05-10',
            'alamat'        => 'Jl. Melati No. 45, Jakarta',
            'no_telp'       => '081234567890',
        ]);

        // Pasien walk-in (tanpa akun)
        Pasien::create([
            'nama'          => 'Dewi Lestari',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1988-11-22',
            'alamat'        => 'Jl. Mawar No. 8, Jakarta',
            'no_telp'       => '089876543210',
        ]);

        // ============================================
        // 2) Master Obat (sample)
        // ============================================
        $obats = [
            ['Paracetamol 500mg', 'tablet', 'strip', 100, 5000,  '3x1 setelah makan'],
            ['Amoxicillin 500mg', 'kapsul', 'strip', 50,  15000, '3x1 selama 5 hari'],
            ['OBH Combi',         'sirup',  'botol', 25,  22000, '3x1 sendok teh'],
            ['Salep Betametason', 'salep',  'tube',  30,  18000, 'Oles 2x sehari'],
            ['Vitamin C 1000mg',  'tablet', 'strip', 8,   8000,  '1x1 setelah sarapan'],
        ];
        foreach ($obats as [$nama, $jenis, $satuan, $stok, $harga, $dosis]) {
            Obat::create([
                'nama_obat'  => $nama,
                'jenis'      => $jenis,
                'satuan'     => $satuan,
                'stok'       => $stok,
                'harga'      => $harga,
                'dosis'      => $dosis,
                'keterangan' => null,
            ]);
        }

        // ============================================
        // 3a) Master Section / Poli Klinik
        // ============================================
        // Tambah poli baru tinggal append di array ini.
        $sections = [
            ['umum', 'Poli Klinik Umum', 'A', 'fa-stethoscope',     1],
            ['mata', 'Poli Klinik Mata', 'B', 'fa-eye',             2],
            // ['gigi', 'Poli Klinik Gigi', 'C', 'fa-tooth',           3],
        ];
        $sectionMap = [];
        foreach ($sections as [$slug, $nama, $kode, $icon, $urutan]) {
            $sec = Msection::create([
                'slug'         => $slug,
                'nama'         => $nama,
                'kode_antrian' => $kode,
                'icon'         => $icon,
                'aktif'        => true,
                'urutan'       => $urutan,
            ]);
            $sectionMap[$slug] = $sec->id;
        }

        // ============================================
        // 3b) Jadwal praktik dokter default
        // ============================================
        // Default: dokter ini praktik di Poli Umum (Senin, Rabu, Jumat).
        foreach (['Senin', 'Rabu', 'Jumat'] as $hari) {
            JadwalDokter::create([
                'dokter_id'   => $dokter->id,
                'section_id'  => $sectionMap['umum'],
                'hari'        => $hari,
                'jam_mulai'   => '08:00',
                'jam_selesai' => '12:00',
                'kuota'       => 10,
                'aktif'       => true,
            ]);
        }

        // ============================================
        // 4) Master Dokumen (jenis form EMR)
        // ============================================
        // Slug harus sinkron dengan config/dokumen-forms.php
        $dokumens = [
            ['surat_keterangan_sakit', 'FORMULIR SURAT KETERANGAN SAKIT', 'fa-file-medical-alt', 1],
            // Contoh untuk nambah form baru di masa depan — tinggal uncomment + buat MVC:
            // ['surat_keterangan_sehat', 'FORMULIR SURAT KETERANGAN SEHAT', 'fa-heart-pulse',    2],
            // ['surat_rujukan',          'FORMULIR SURAT RUJUKAN',          'fa-share-from-square', 3],
        ];
        foreach ($dokumens as [$slug, $nama, $icon, $urutan]) {
            Mdokumen::create([
                'slug'    => $slug,
                'nama'    => $nama,
                'icon'    => $icon,
                'aktif'   => true,
                'urutan'  => $urutan,
            ]);
        }

        $this->command->info('Demo data SIM Klinik berhasil di-seed.');
        $this->command->info('Login demo:');
        $this->command->info('  admin@klinik.test     / password');
        $this->command->info('  dokter@klinik.test    / password');
        $this->command->info('  apoteker@klinik.test  / password');
        $this->command->info('  pasien@klinik.test    / password');
    }
}

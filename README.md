<h1 align="center">🏥 SIM Klinik</h1>
<p align="center">
  <strong>Sistem Informasi Manajemen Klinik</strong><br>
  Aplikasi web monolitik berbasis Laravel untuk operasional klinik skala kecil–menengah:<br>
  pendaftaran pasien, reservasi online, rekam medis mini (EMR), resep elektronik, dan manajemen obat.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/license-MIT-green" alt="License">
</p>

---

## 📋 Daftar Isi

1. [Tentang Proyek](#-tentang-proyek)
2. [Fitur Utama](#-fitur-utama)
3. [Tech Stack](#-tech-stack)
4. [Struktur Direktori](#-struktur-direktori)
5. [Prasyarat](#-prasyarat)
6. [Instalasi & Setup](#-instalasi--setup)
7. [Migrasi Database & Seeder](#-migrasi-database--seeder)
8. [Akun Demo](#-akun-demo)
9. [Role & Alur Bisnis](#-role--alur-bisnis)
10. [Konvensi Coding](#-konvensi-coding)
11. [Mini-Framework jQuery Pattern](#-mini-framework-jquery-pattern)
12. [Alur Kolaborasi Git (Fork-Based)](#-alur-kolaborasi-git-fork-based)
13. [Troubleshooting](#-troubleshooting)
14. [Roadmap](#-roadmap)
15. [Lisensi](#-lisensi)

---

## 📖 Tentang Proyek

**SIM Klinik** adalah aplikasi manajemen operasional klinik yang dirancang untuk menggantikan proses manual berbasis kertas. Sistem ini mengintegrasikan alur pendaftaran pasien, reservasi dokter, rekam medis elektronik (mini EMR), peresepan, hingga penyerahan obat oleh apoteker dalam satu platform terpadu.

Proyek ini dibangun dengan prinsip **simple, monolithic, dan mudah di-maintain** — tanpa ketergantungan pada SPA framework (React/Vue) sehingga cocok untuk dijalankan di shared hosting standar maupun server internal klinik.

**Cocok untuk:**
- Klinik umum skala kecil (1–5 dokter praktik)
- Klinik keluarga / praktik mandiri yang butuh digitalisasi sederhana
- Proyek akhir / tugas kuliah di bidang Sistem Informasi Kesehatan

---

## ✨ Fitur Utama

### 🧑‍⚕️ Untuk Pasien
- Registrasi akun mandiri + profil pasien otomatis ter-generate
- Lihat jadwal praktik dokter (Senin–Minggu) dengan sisa kuota real-time
- Reservasi online dengan validasi kuota harian
- Riwayat rekam medis pribadi (read-only) — diagnosa, resep, tanggal kunjungan
- Status reservasi: Pending → Dikonfirmasi → Selesai

### 👨‍⚕️ Untuk Dokter
- Dashboard harian: daftar reservasi masuk & kunjungan aktif
- Input Mini EMR: Keluhan, Diagnosa, Tindakan, Resep multi-item
- Cetak Surat Keterangan Sakit (PDF via dompdf)
- Cetak Rekam Medis per kunjungan (PDF)
- Kelola jadwal praktik pribadi

### 💊 Untuk Apoteker
- Master data obat (CRUD lengkap dengan stok & harga)
- Dashboard resep masuk real-time
- Proses resep: Baru → Diproses → Siap → Diserahkan
- Auto-decrement stok saat resep berstatus "Diserahkan"
- Catatan apoteker per resep

### 🛠️ Untuk Admin
- Manajemen user (admin, dokter, apoteker, pasien) dengan role
- Pendaftaran pasien walk-in (tanpa akun)
- Laporan kunjungan harian (export CSV / Excel)
- Monitoring jumlah pasien, dokter, obat, reservasi (dashboard statistik)
- **Admin TIDAK dapat melihat isi rekam medis** (privacy by design)

---

## 🏗️ Tech Stack

| Layer | Teknologi |
|---|---|
| **Framework** | Laravel 10.x (strictly monolithic) |
| **Bahasa** | PHP 8.1+ |
| **Database** | MySQL 8 / MariaDB 10.4+ |
| **Frontend** | Blade + Bootstrap 5 (CDN) + FontAwesome 6 |
| **JavaScript** | Vanilla JS + jQuery 3.x (tanpa SPA) |
| **Plugin Frontend** | DataTables, SweetAlert2 |
| **PDF** | `barryvdh/laravel-dompdf` |
| **Excel Export** | `maatwebsite/excel` (opsional, ada fallback CSV) |
| **Local Dev** | Laragon (Windows) / Laravel Sail / XAMPP |
| **Auth** | Laravel built-in (session-based) + custom role middleware |

> ❌ **Tidak menggunakan**: React, Vue, Inertia, Livewire, Alpine.js, Tailwind. Keputusan desain ini dibuat agar tetap kompatibel dengan shared hosting dan memudahkan maintenance oleh developer non-spesialis.

---

## 📂 Struktur Direktori

```
sim-klinik/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # UserController, LaporanController, DashboardController
│   │   │   ├── Dokter/         # RekamMedisController, ResepController, JadwalController
│   │   │   ├── Apoteker/       # ObatController, ResepApotekerController
│   │   │   ├── Pasien/         # ReservasiController, RiwayatController
│   │   │   ├── Auth/           # LoginController, RegisterController
│   │   │   └── HomeController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/           # FormRequest classes
│   └── Models/
│       ├── User.php
│       ├── Pasien.php
│       ├── Obat.php
│       ├── JadwalDokter.php
│       ├── Reservasi.php
│       ├── Kunjungan.php
│       ├── RekamMedis.php
│       ├── Resep.php
│       └── ResepItem.php
├── database/
│   ├── migrations/             # 9 migration files (dari users s/d reseps)
│   └── seeders/
│       └── DatabaseSeeder.php  # Seed akun demo + sample obat + jadwal
├── public/
│   └── js/
│       └── main.js             # Core jQuery mini-framework (AJAX + DataTables)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php   # Master layout (medical-green theme)
│       ├── pages/
│       │   ├── auth/           # login, register
│       │   ├── dashboard/      # admin, dokter, apoteker, pasien
│       │   ├── users/          # Admin: manajemen user
│       │   ├── obat/           # Apoteker: master obat
│       │   ├── jadwal/         # Dokter: jadwal praktik
│       │   ├── reservasi/      # Pasien: booking
│       │   ├── rekam-medis/    # Dokter: EMR + template cetak PDF
│       │   ├── resep/          # Apoteker: daftar & proses resep
│       │   ├── riwayat/        # Pasien: riwayat medis
│       │   └── laporan/        # Admin: laporan kunjungan
│       └── components/         # Blade partial (modal, alert, dll)
└── routes/
    └── web.php                 # Di-group per role dengan middleware
```

---

## ⚙️ Prasyarat

Pastikan environment Anda memenuhi syarat berikut sebelum instalasi:

| Komponen | Versi Minimum | Catatan |
|---|---|---|
| PHP | 8.1 | Dengan extensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd` |
| Composer | 2.x | [getcomposer.org](https://getcomposer.org) |
| MySQL / MariaDB | 8.0 / 10.4 | |
| Node.js | 18+ | Opsional, hanya kalau mau recompile asset |
| Web Server | Apache/Nginx | Laragon sudah meng-cover semuanya untuk Windows |

---

## 🚀 Instalasi & Setup

### 1. Clone Repository

```bash
# Via HTTPS
git clone https://github.com/DodikSukma/mini-sim-klinik.git
cd mini-sim-klinik

# Atau via SSH
git clone git@github.com:DodikSukma/mini-sim-klinik.git
cd mini-sim-klinik
```

### 2. Install Dependencies

```bash
composer install
```

> 💡 Kalau belum ada `barryvdh/laravel-dompdf` dan `maatwebsite/excel`, install manual:
> ```bash
> composer require barryvdh/laravel-dompdf
> composer require maatwebsite/excel
> ```

### 3. Setup Environment

```bash
# Copy file .env.example → .env
cp .env.example .env

# Generate APP_KEY
php artisan key:generate
```

Edit `.env` sesuai konfigurasi lokal:

```env
APP_NAME="SIM Klinik"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_klinik
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database

Buka MySQL client (phpMyAdmin / HeidiSQL / CLI) dan jalankan:

```sql
CREATE DATABASE sim_klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Jalankan Development Server

```bash
php artisan serve
```

Akses di browser: **http://localhost:8000**

> 🔧 Kalau pakai **Laragon**, cukup letakkan folder ini di `C:\laragon\www\sim-klinik` lalu akses via `http://sim-klinik.test` (pretty URL Laragon aktif otomatis).

---

## 🗄️ Migrasi Database & Seeder

Setelah database dibuat dan `.env` terkonfigurasi, jalankan:

```bash
# Fresh migration + seeder (WIPE database lalu isi ulang)
php artisan migrate:fresh --seed
```

Atau bertahap:

```bash
php artisan migrate     # Jalankan semua migration
php artisan db:seed     # Isi data demo
```

### Urutan Migration (otomatis by timestamp)

1. `add_role_to_users_table` — tambah kolom `role` ke tabel users bawaan Laravel
2. `create_pasiens_table`
3. `create_obats_table`
4. `create_jadwal_dokters_table`
5. `create_kunjungans_table`
6. `create_reservasis_table`
7. `create_rekam_medis_table`
8. `create_resep_items_table`
9. `create_reseps_table`

### Reset Total (kalau butuh)

```bash
php artisan migrate:fresh --seed
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 🔐 Akun Demo

Setelah seeder dijalankan, 4 akun berikut siap dipakai login:

| Role | Email | Password |
|---|---|---|
| 🛠️ **Admin** | `admin@klinik.test` | `password` |
| 👨‍⚕️ **Dokter** | `dokter@klinik.test` | `password` |
| 💊 **Apoteker** | `apoteker@klinik.test` | `password` |
| 🧑‍⚕️ **Pasien** | `pasien@klinik.test` | `password` |

> ⚠️ **PENTING**: Ganti semua password akun demo sebelum deploy ke production!

---

## 👥 Role & Alur Bisnis

### Alur Utama (Happy Path)

```
Pasien Reservasi  →  Admin/Dokter Konfirmasi  →  Dokter Input EMR + Resep
                                                        ↓
                                              Apoteker Proses Resep
                                                        ↓
                                              Stok Obat Auto-Decrement
                                                        ↓
                                              Resep Diserahkan ke Pasien
```

### Matriks Hak Akses

| Fitur | Admin | Dokter | Apoteker | Pasien |
|---|:---:|:---:|:---:|:---:|
| Manajemen User | ✅ | ❌ | ❌ | ❌ |
| Data Master Pasien | ✅ | 👁️ | 👁️ | 👁️ (own) |
| Jadwal Praktik | 👁️ | ✅ (own) | 👁️ | 👁️ |
| Reservasi | 👁️ | 👁️ | ❌ | ✅ |
| Rekam Medis / EMR | ❌ | ✅ | ❌ | 👁️ (own) |
| Resep (Input) | ❌ | ✅ | ❌ | ❌ |
| Resep (Proses) | ❌ | ❌ | ✅ | ❌ |
| Master Obat | 👁️ | 👁️ | ✅ | ❌ |
| Laporan Harian | ✅ | ❌ | ❌ | ❌ |
| Cetak Surat Sakit | ❌ | ✅ | ❌ | 👁️ (own) |

Legend: ✅ Full CRUD · 👁️ Read-only · ❌ No access

---

## 📏 Konvensi Coding

Agar codebase tetap konsisten, **WAJIB** ikuti aturan berikut:

### 1. Bilingual Comments (Indonesia + English Technical Terms)

Semua komentar, PHPDoc, dan penjelasan inline harus blend Indonesia dengan istilah teknis English.

✅ **Benar**:
```php
// Melakukan validasi request dan menyimpan data rekam medis ke database.
public function store(StoreRekamMedisRequest $request)
{
    // Start DB transaction untuk memastikan atomicity resep + EMR
    DB::beginTransaction();
    ...
}
```

❌ **Salah** (English murni atau Indonesia 100%):
```php
// Store the medical record to the database.
// Simpan rekam medis ke basis data.
```

### 2. Thin Controllers

Controller HARUS tipis. Pindahkan validasi ke `FormRequest`, logic kompleks ke Service / Model.

```php
public function store(StoreResepRequest $request)
{
    $resep = Resep::create($request->validated());
    return response()->json(['status' => 'success', 'data' => $resep]);
}
```

### 3. Role-Based Routing

Wrap semua route di `middleware(['auth', 'role:xxx'])`:

```php
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::resource('rekam-medis', RekamMedisController::class);
});
```

### 4. Response JSON untuk AJAX Form

Controller yang meng-handle `.ajax-form` HARUS return JSON dengan format standar:

```php
return response()->json([
    'status'  => 'success',       // atau 'error'
    'message' => 'Data tersimpan',
    'data'    => $model,          // opsional
    'redirect'=> route('xxx'),    // opsional
]);
```

---

## ⚡ Mini-Framework jQuery Pattern

Project ini pakai `public/js/main.js` sebagai **central interceptor** untuk form & table. Cukup tambahkan class tertentu di Blade, AJAX + SweetAlert + DataTables jalan otomatis.

### AJAX Form

```html
<form action="{{ route('admin.users.store') }}" method="POST" class="ajax-form">
    @csrf
    <input type="text" name="name" required>
    <button type="submit">Simpan</button>
</form>
```

→ Otomatis: intercept submit, tampilkan loading SweetAlert, POST via AJAX, tampilkan sukses/error.

### Auto DataTables

```html
<table class="table data-table">
    <thead><tr><th>Nama</th><th>Email</th></tr></thead>
    <tbody>
        @forelse($users as $u)
            <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td></tr>
        @empty
            <tr><td colspan="2" class="text-center">Belum ada data.</td></tr>
        @endforelse
    </tbody>
</table>
```

→ Otomatis: init DataTables dengan bahasa Indonesia. Empty-state row di-detect & skip init (tidak throw error).

### Konfirmasi Hapus

```html
<button class="btn btn-danger btn-confirm-delete"
        data-url="{{ route('admin.users.destroy', $u->id) }}">
    Hapus
</button>
```

→ Otomatis: SweetAlert konfirmasi, DELETE via AJAX, reload halaman.

---

## 🌿 Alur Kolaborasi Git (Fork-Based)

Project ini menggunakan **fork-based workflow** untuk kolaborasi antara owner (maintainer) dan kontributor eksternal (developer client).

### Setup Pertama Kali (Kontributor)

```bash
# 1. Fork repo via tombol "Fork" di GitHub
# 2. Clone fork Anda
git clone https://github.com/USERNAME-ANDA/mini-sim-klinik.git
cd mini-sim-klinik

# 3. Tambahkan upstream (repo utama)
git remote add upstream https://github.com/DodikSukma/mini-sim-klinik.git

# 4. Verifikasi remote
git remote -v
# origin    → fork Anda  (push/pull)
# upstream  → repo utama (fetch saja)
```

### Workflow Harian

```bash
# 1. Sync dengan upstream SEBELUM mulai fitur baru
git fetch upstream
git checkout main
git merge upstream/main
git push origin main

# 2. Buat branch fitur baru
git checkout -b feature/nama-fitur

# 3. Kerjakan, commit dengan pesan yang jelas
git add .
git commit -m "feat(emr): tambah fitur cetak surat sakit"

# 4. Push ke fork Anda
git push origin feature/nama-fitur

# 5. Buka Pull Request dari fork → upstream/main via UI GitHub
```

### Konvensi Pesan Commit

Ikuti format [Conventional Commits](https://www.conventionalcommits.org/):

| Prefix | Kegunaan | Contoh |
|---|---|---|
| `feat` | Fitur baru | `feat(resep): tambah auto-decrement stok` |
| `fix` | Bugfix | `fix(datatables): skip init pada empty table` |
| `refactor` | Restrukturisasi tanpa ubah behavior | `refactor(controller): pindah validasi ke FormRequest` |
| `docs` | Dokumentasi | `docs: update README instalasi` |
| `style` | Formatting, whitespace | `style: php-cs-fixer run` |
| `chore` | Config, dependency | `chore: update composer dependencies` |

### Konvensi Branch

- `main` — production-ready, **protected** (tidak boleh direct push)
- `develop` — integration branch (opsional untuk tim kecil)
- `feature/xxx` — fitur baru
- `fix/xxx` — bugfix
- `hotfix/xxx` — patch urgent ke production

### Branch Protection (di sisi Maintainer)

Aktifkan di **Settings → Branches** untuk `main`:
- ✅ Require pull request before merging
- ✅ Require approval (minimal 1 reviewer)
- ✅ Require status checks to pass
- ✅ Do not allow force pushes

---

## 🧰 Troubleshooting

### ❗ `DataTables warning: Incorrect column count`

**Penyebab**: Tabel dengan empty-state `<td colspan="N">` hanya punya 1 cell sedangkan `<thead>` punya N cell.

**Solusi**: Sudah di-handle di `public/js/main.js` (skip init pada tabel kosong). Pastikan Anda hard-reload browser (Ctrl+F5) setelah pull terbaru.

### ❗ `SQLSTATE[HY000] [1049] Unknown database`

**Penyebab**: Database belum dibuat.

**Solusi**:
```sql
CREATE DATABASE sim_klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### ❗ `Class "Barryvdh\DomPDF\Facade\Pdf" not found`

**Penyebab**: Package `laravel-dompdf` belum ter-install.

**Solusi**:
```bash
composer require barryvdh/laravel-dompdf
php artisan config:clear
```

### ❗ `419 | Page Expired` saat submit form

**Penyebab**: CSRF token expired atau `@csrf` lupa dipasang di form.

**Solusi**: Pastikan setiap form ada `@csrf`, dan meta CSRF token ada di layout:
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### ❗ Permission Denied pada folder `storage/`

**Solusi (Linux/Mac)**:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 🗺️ Roadmap

### v1.0 (Current) — Core MVP ✅
- [x] Autentikasi multi-role (admin, dokter, apoteker, pasien)
- [x] CRUD user, obat, jadwal dokter
- [x] Reservasi online pasien
- [x] Mini EMR (keluhan, diagnosa, tindakan, resep)
- [x] Proses resep apoteker + auto-decrement stok
- [x] Cetak Surat Sakit & Rekam Medis (PDF)
- [x] Laporan kunjungan harian (CSV/Excel)

### v1.1 — Enhancement (Planned)
- [ ] Notifikasi email saat reservasi dikonfirmasi
- [ ] Dashboard analytics (grafik kunjungan bulanan)
- [ ] Multi-klinik / multi-tenant
- [ ] Integrasi BPJS Kesehatan API
- [ ] Mobile-responsive optimization

### v2.0 — Advanced (Future)
- [ ] Telemedicine (video call dokter-pasien)
- [ ] Integrasi lab & radiologi
- [ ] Sistem antrian digital (display di ruang tunggu)
- [ ] API terbuka untuk aplikasi mobile pasien

---

## 📄 Lisensi

Project ini dilisensikan di bawah [MIT License](LICENSE). Bebas digunakan, dimodifikasi, dan didistribusikan untuk keperluan komersial maupun non-komersial, dengan tetap mencantumkan atribusi ke maintainer.

---

## 🙏 Credits

- **Maintainer**: [@DodikSukma](https://github.com/DodikSukma)
- **Framework**: [Laravel](https://laravel.com)
- **UI Components**: [Bootstrap 5](https://getbootstrap.com), [FontAwesome](https://fontawesome.com)
- **Plugins**: [DataTables](https://datatables.net), [SweetAlert2](https://sweetalert2.github.io)

---

<p align="center">
  <sub>Dibangun dengan ❤️ untuk tenaga kesehatan Indonesia.</sub><br>
  <sub>Pertanyaan / bug report? Silakan buka <a href="https://github.com/DodikSukma/mini-sim-klinik/issues">GitHub Issue</a>.</sub>
</p>

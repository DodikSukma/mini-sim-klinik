# 01 — Gambaran Umum Sistem

## 1.1 Deskripsi Proyek

**SIM Klinik** adalah Sistem Informasi Manajemen Klinik berbasis web yang dibangun menggunakan framework Laravel. Sistem ini mengotomasi proses operasional klinik medis mulai dari pendaftaran pasien, reservasi jadwal dokter, pencatatan rekam medis elektronik (mini EMR), manajemen resep dan obat, hingga pelaporan kunjungan.

| Atribut | Nilai |
|---------|-------|
| Nama Sistem | SIM Klinik |
| Jenis | Sistem Informasi Manajemen Klinik |
| Platform | Web (Browser) |
| Framework | Laravel 10.x |
| Bahasa | PHP 8.1+ / Blade / JavaScript |
| Database | MySQL 8.x |
| Lisensi | MIT |

---

## 1.2 Tujuan Sistem

1. **Manajemen Pasien** — Registrasi, profil, dan riwayat medis pasien terpusat
2. **Reservasi Online** — Pasien dapat booking jadwal dokter secara mandiri (BPJS & Umum)
3. **Rekam Medis Elektronik** — Dokter mencatat diagnosa, tindakan, CPPT/SOAP, dan resep
4. **Manajemen Obat & Resep** — Apoteker mengelola stok obat dan memproses resep
5. **Laporan** — Admin dapat melihat dan mengekspor laporan kunjungan per periode/poli
6. **RBAC** — Empat role user dengan hak akses berbeda (Admin, Dokter, Apoteker, Pasien)

---

## 1.3 Arsitektur Aplikasi

Aplikasi menggunakan pola **MVC (Model-View-Controller)** bawaan Laravel dengan tambahan layer **FormRequest** untuk validasi.

```
HTTP Request
    │
    ▼
[ routes/web.php ]
    │  Middleware: auth, role:xxx
    ▼
[ Controller ]
    │  Injeksi FormRequest (validasi)
    │  Panggil Model / Query Builder
    ▼
[ Model (Eloquent) ]
    │  Relasi, Scope, Accessor
    ▼
[ Database MySQL ]
    │
    ▼ (data)
[ Controller ]
    │  compact() → View
    ▼
[ Blade View ]
    │  @extends('layouts.app')
    ▼
HTML Response ke Browser
```

### Prinsip Arsitektur

| Prinsip | Implementasi |
|---------|-------------|
| **Thin Controller** | Controller hanya orkestrasi; validasi di FormRequest, query di Model |
| **RBAC via Middleware** | `RoleMiddleware` → blokir akses berdasarkan `users.role` |
| **Modal-based CRUD** | Form tambah/edit dalam satu modal Bootstrap; submit via AJAX (`ajax-form`) |
| **AJAX Response** | Semua form submit mengembalikan JSON `{status, message, redirect?}` |
| **DataTables** | Tabel dengan class `data-table` otomatis di-init dengan sorting, search, pagination |

---

## 1.4 Struktur Folder Lengkap

```
mini-sim-klinik/
├── app/
│   ├── Console/
│   │   └── Kernel.php                    # Scheduled commands (kosong)
│   ├── Exceptions/
│   │   └── Handler.php                   # Global error handler
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                    # Controller khusus admin
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── JadwalDokterController.php
│   │   │   │   ├── LaporanController.php
│   │   │   │   ├── PasienController.php
│   │   │   │   ├── ReservasiController.php
│   │   │   │   ├── SectionController.php
│   │   │   │   └── UserController.php
│   │   │   ├── Apoteker/                 # Controller khusus apoteker
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── ObatController.php
│   │   │   │   └── ResepApotekerController.php
│   │   │   ├── Auth/                     # Login & Register
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── Dokter/                   # Controller khusus dokter
│   │   │   │   ├── Dokumen/
│   │   │   │   │   └── SuratKeteranganSakitController.php
│   │   │   │   ├── CpptController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── DokumenController.php
│   │   │   │   ├── JadwalController.php
│   │   │   │   ├── OrderResepDokterController.php
│   │   │   │   ├── PasienController.php
│   │   │   │   ├── RekamMedisController.php
│   │   │   │   ├── ResepController.php
│   │   │   │   └── SectionController.php
│   │   │   ├── Pasien/                   # Controller khusus pasien
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── ReservasiController.php
│   │   │   │   └── RiwayatController.php
│   │   │   ├── Controller.php            # Base controller
│   │   │   └── HomeController.php        # Landing page
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php          # Redirect ke login jika belum auth
│   │   │   ├── RoleMiddleware.php         # ⭐ Custom RBAC middleware
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   ├── VerifyCsrfToken.php
│   │   │   └── ... (middleware Laravel standar)
│   │   ├── Requests/
│   │   │   ├── Admin/
│   │   │   │   ├── JadwalDokterRequest.php
│   │   │   │   └── SectionRequest.php
│   │   │   ├── Dokumen/
│   │   │   │   └── SuratKeteranganSakitRequest.php
│   │   │   ├── ObatRequest.php
│   │   │   ├── RekamMedisRequest.php
│   │   │   └── ReservasiRequest.php
│   │   └── Kernel.php                    # Registrasi middleware
│   ├── Models/
│   │   ├── Dokumen/
│   │   │   └── SuratKeteranganSakit.php
│   │   ├── Cppt.php                      # CPPT/SOAP notes
│   │   ├── DokumenPasien.php             # Dokumen medis pasien
│   │   ├── JadwalDokter.php              # Jadwal praktik dokter
│   │   ├── Kunjungan.php                 # Kunjungan (legacy, belum aktif)
│   │   ├── Mdokumen.php                  # Master jenis dokumen
│   │   ├── Msection.php                  # Master poli klinik
│   │   ├── Obat.php                      # Master obat
│   │   ├── Pasien.php                    # Profil pasien
│   │   ├── RekamMedis.php                # Rekam medis (Mini EMR)
│   │   ├── Resep.php                     # Order resep
│   │   ├── ResepItem.php                 # Item dalam resep
│   │   ├── Reservasi.php                 # Booking jadwal dokter
│   │   └── User.php                      # Akun pengguna
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       ├── RouteServiceProvider.php
│       └── ...
│
├── config/
│   ├── app.php                           # Konfigurasi aplikasi (nama, timezone)
│   ├── auth.php                          # Konfigurasi autentikasi
│   ├── database.php                      # Konfigurasi koneksi database
│   ├── dokumen-forms.php                 # ⭐ Registry form EMR modular
│   └── ... (config standar Laravel)
│
├── database/
│   ├── migrations/                       # 18 file migration
│   ├── seeders/
│   │   └── DatabaseSeeder.php            # Data demo 4 akun + master data
│   └── factories/
│       └── UserFactory.php
│
├── public/
│   ├── images/
│   │   └── logo-klinik.png               # Logo klinik (dipakai navbar + landing)
│   ├── js/
│   │   └── main.js                       # ⭐ Core frontend JS (ajax-form, datatables, dll)
│   ├── .htaccess                         # URL rewrite untuk Apache
│   └── index.php                         # Entry point PHP
│
├── resources/
│   ├── css/
│   │   └── app.css                       # CSS entry (tidak aktif dipakai, pakai CDN)
│   ├── js/
│   │   ├── app.js                        # JS entry (tidak aktif dipakai)
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php             # ⭐ Master layout (navbar, CDN, main.js)
│       └── pages/
│           ├── admin/                    # View admin
│           ├── auth/                     # Login & register
│           ├── dashboard/               # Dashboard per role
│           ├── dokter/                   # View dokter
│           ├── home/                     # Landing page
│           ├── jadwal/                   # Jadwal dokter (dokter)
│           ├── laporan/                  # Laporan kunjungan (admin)
│           ├── obat/                     # Manajemen obat (apoteker)
│           ├── rekam-medis/              # EMR (dokter)
│           ├── resep/                    # Resep (dokter)
│           ├── reservasi/                # Reservasi (pasien)
│           ├── riwayat/                  # Riwayat EMR (pasien)
│           └── users/                   # Manajemen user (admin)
│
├── routes/
│   └── web.php                           # ⭐ Semua route (5 grup: publik, admin, dokter, apoteker, pasien)
│
├── .env                                  # Konfigurasi environment (jangan di-commit)
├── .env.example                          # Template .env
├── composer.json                         # Dependency PHP
└── package.json                          # Dependency NPM (minimal)
```

---

## 1.5 Teknologi yang Digunakan

### Backend
| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| PHP | 8.1+ | Bahasa pemrograman utama |
| Laravel | ^10.10 | Framework MVC |
| Laravel Sanctum | ^3.3 | Token API (tersedia, belum aktif dipakai) |
| barryvdh/laravel-dompdf | ^3.1 | Generate PDF (bukti reservasi, SKS, EMR) |
| Guzzle HTTP | ^7.2 | HTTP client (disertakan Laravel) |
| Laravel Tinker | ^2.8 | REPL untuk debugging |

### Frontend (semua via CDN, tidak ada build step)
| Library | Versi | Fungsi |
|---------|-------|--------|
| Bootstrap | 5.3.2 | CSS Framework, grid, komponen UI |
| jQuery | 3.7.1 | DOM manipulation, AJAX |
| DataTables | 1.13.7 | Tabel interaktif (search, sort, pagination) |
| SweetAlert2 | v11 | Notifikasi modal (success/error/konfirmasi) |
| FontAwesome | 6.5.1 | Icon library |
| Animate.css | 4.1.1 | Animasi CSS |
| Inter Font | — | Tipografi (Google Fonts) |

### Development Tools
| Tool | Versi | Fungsi |
|------|-------|--------|
| Laravel Pint | ^1.0 | PHP code formatter |
| Laravel Sail | ^1.18 | Docker dev environment |
| PHPUnit | ^10.1 | Unit testing |
| Faker | ^1.9.1 | Data dummy untuk testing |
| Spatie Ignition | ^2.0 | Error page yang informatif |

---

## 1.6 Alur Request Singkat

```
Browser → GET /admin/sections
  → Middleware: auth (cek session)
  → Middleware: role:admin (cek users.role)
  → SectionController::index()
     → Msection::withCount('jadwalDokters')->orderBy('urutan')->get()
     → return view('pages.admin.sections.index', compact('sections'))
  → Blade render → HTML → Browser

Browser → POST /admin/sections (AJAX ajax-form)
  → Middleware: auth + role:admin
  → SectionRequest::rules() → validasi
  → SectionController::store()
     → uniqueSlug($data['nama'])
     → Msection::create($data)
  → return response()->json(['status'=>'success', 'message'=>'...'])
  → main.js SweetAlert2 → window.location.reload()
```

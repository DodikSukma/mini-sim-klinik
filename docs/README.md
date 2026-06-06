# 📚 Dokumentasi Teknis — SIM Klinik

> **Sistem Informasi Manajemen Klinik** — Aplikasi web berbasis Laravel 10 untuk manajemen operasional klinik medis secara terintegrasi.

---

## Daftar Isi Dokumentasi

| No | File | Deskripsi |
|----|------|-----------|
| 1 | [01-gambaran-umum.md](./01-gambaran-umum.md) | Overview sistem, arsitektur MVC, struktur folder |
| 2 | [02-instalasi.md](./02-instalasi.md) | Panduan instalasi dari nol hingga aplikasi berjalan |
| 3 | [03-database.md](./03-database.md) | Skema tabel, relasi, migration, seeder, model |
| 4 | [04-autentikasi-role.md](./04-autentikasi-role.md) | Login, register, RBAC, middleware, keamanan |
| 5 | [05-fitur-dan-alur.md](./05-fitur-dan-alur.md) | Semua fitur beserta alur kerja lengkap |
| 6 | [06-routes.md](./06-routes.md) | Dokumentasi seluruh route web (publik & per-role) |
| 7 | [07-controllers.md](./07-controllers.md) | Dokumentasi semua controller beserta method-nya |
| 8 | [08-models.md](./08-models.md) | Dokumentasi semua model, relasi, scope, accessor |
| 9 | [09-frontend.md](./09-frontend.md) | Layout Blade, CSS, JavaScript, asset |
| 10 | [10-deployment.md](./10-deployment.md) | Panduan deploy dev & production |
| 11 | [11-panduan-edit.md](./11-panduan-edit.md) | **Lokasi file yang harus diedit per fitur** ⭐ |
| 12 | [12-troubleshooting.md](./12-troubleshooting.md) | Error umum & cara mengatasinya |
| 13 | [13-pengembangan.md](./13-pengembangan.md) | Panduan maintenance & pengembangan lanjutan |

---

## Quick Reference

```
Akun Demo (setelah db:seed):
  admin@klinik.test     / password  → Admin
  dokter@klinik.test    / password  → Dokter
  apoteker@klinik.test  / password  → Apoteker
  pasien@klinik.test    / password  → Pasien
```

```bash
# Setup cepat
git clone <repo>
cd mini-sim-klinik
composer install
cp .env.example .env
php artisan key:generate
# Edit .env → DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate --seed
php artisan serve
```

---

## Stack Teknologi Singkat

| Layer | Teknologi |
|-------|-----------|
| Framework | Laravel 10.x / PHP 8.1+ |
| Database | MySQL 8.x |
| CSS | Bootstrap 5.3.2 (CDN) |
| JS | jQuery 3.7.1 + DataTables 1.13.7 (CDN) |
| Notifikasi | SweetAlert2 v11 (CDN) |
| PDF | barryvdh/laravel-dompdf ^3.1 |
| Auth | Laravel built-in + custom RoleMiddleware |
| Icon | FontAwesome 6.5.1 (CDN) |
| Font | Inter (Google Fonts CDN) |

---

*Dokumentasi ini di-generate dari hasil reverse engineering source code. Perbarui dokumen ini setiap kali ada perubahan arsitektur signifikan.*

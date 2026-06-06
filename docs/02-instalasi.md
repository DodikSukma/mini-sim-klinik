# 02 — Panduan Instalasi

## 2.1 Prasyarat Sistem

Pastikan perangkat sudah memiliki:

| Software | Versi Minimum | Cara Cek |
|----------|---------------|---------|
| PHP | 8.1 | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL | 8.x | `mysql --version` |
| Node.js | 18.x (opsional) | `node -v` |
| Git | 2.x | `git --version` |

> **Rekomendasi untuk macOS:** Gunakan [Laravel Herd](https://herd.laravel.com/) yang menyertakan PHP, Nginx, dan MySQL dalam satu installer.

---

## 2.2 Instalasi Development (Lokal)

### Langkah 1 — Clone Repository

```bash
git clone <URL_REPOSITORY> mini-sim-klinik
cd mini-sim-klinik
```

Atau jika sudah punya folder:

```bash
cd /Users/indriregita/Desktop/ATALA\ PROJECT/Project/mini-sim-klinik/mini-sim-klinik
```

### Langkah 2 — Install Dependency PHP

```bash
composer install
```

> Jika error `ext-xyz missing`, install ekstensi PHP yang diminta lewat `pecl` atau `brew install php@8.x`.

### Langkah 3 — Buat File `.env`

```bash
cp .env.example .env
```

Lalu edit file `.env`:

```dotenv
APP_NAME="SIM Klinik"
APP_ENV=local
APP_KEY=                          # Akan diisi otomatis di langkah 4
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_klinik            # Nama database yang akan dibuat
DB_USERNAME=root                  # Username MySQL Anda
DB_PASSWORD=                      # Password MySQL Anda

SESSION_DRIVER=file
SESSION_LIFETIME=120
```

### Langkah 4 — Generate Application Key

```bash
php artisan key:generate
```

Perintah ini akan mengisi `APP_KEY` di `.env` secara otomatis.

### Langkah 5 — Buat Database MySQL

Login ke MySQL lalu buat database:

```sql
CREATE DATABASE sim_klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau via terminal:

```bash
mysql -u root -p -e "CREATE DATABASE sim_klinik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Langkah 6 — Jalankan Migration

```bash
php artisan migrate
```

Perintah ini membuat semua tabel di database. Output yang diharapkan:

```
INFO  Running migrations.

  2014_10_12_000000_create_users_table .............. DONE
  2014_10_12_100000_create_password_reset_tokens_table ... DONE
  ...
  2024_03_01_000001_add_no_bpjs_to_reservasis_table . DONE
```

### Langkah 7 — Isi Data Demo (Seeder)

```bash
php artisan db:seed
```

Output yang diharapkan:

```
Demo data SIM Klinik berhasil di-seed.
Login demo:
  admin@klinik.test     / password
  dokter@klinik.test    / password
  apoteker@klinik.test  / password
  pasien@klinik.test    / password
```

> **Perhatian:** Jangan jalankan seeder di production! Seeder membuat data dummy dengan password `password`.

### Langkah 8 — Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 2.3 Instalasi dengan Laravel Herd (macOS)

Laravel Herd mempermudah setup karena sudah include PHP, Nginx, MySQL:

1. Download dan install [Laravel Herd](https://herd.laravel.com/)
2. Tambahkan folder project ke Herd Sites
3. Herd akan otomatis membuat URL seperti `http://mini-sim-klinik.test`
4. Ikuti langkah 1–7 di atas (skip `php artisan serve`)

---

## 2.4 Reset dan Mulai Ulang Database

Jika ingin mengulang dari awal (semua data dihapus):

```bash
# Reset semua tabel + jalankan ulang migration + seed
php artisan migrate:fresh --seed
```

---

## 2.5 Perintah Artisan yang Sering Dipakai

```bash
# Jalankan migration baru (setelah git pull)
php artisan migrate

# Cek status semua migration
php artisan migrate:status

# Clear semua cache (lakukan setelah edit .env atau config)
php artisan optimize:clear

# Clear hanya view cache (setelah edit Blade)
php artisan view:clear

# Clear route cache
php artisan route:clear

# List semua route
php artisan route:list

# Buka REPL interaktif untuk debugging
php artisan tinker

# Generate storage symlink (untuk file upload)
php artisan storage:link
```

---

## 2.6 Konfigurasi `.env` Lengkap

```dotenv
# ─── Aplikasi ─────────────────────────────────────────────────
APP_NAME="SIM Klinik"
APP_ENV=local                     # local | staging | production
APP_KEY=base64:xxx...             # Auto-generate via artisan key:generate
APP_DEBUG=true                    # false di production!
APP_URL=http://localhost:8000

# ─── Database ─────────────────────────────────────────────────
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_klinik
DB_USERNAME=root
DB_PASSWORD=

# ─── Session & Cache ──────────────────────────────────────────
SESSION_DRIVER=file               # file | cookie | database | redis
SESSION_LIFETIME=120              # Menit
CACHE_DRIVER=file                 # file | redis | memcached

# ─── Queue ────────────────────────────────────────────────────
QUEUE_CONNECTION=sync             # sync (tidak async) untuk dev

# ─── Log ──────────────────────────────────────────────────────
LOG_CHANNEL=stack
LOG_LEVEL=debug                   # debug | info | warning | error

# ─── Mail (opsional, belum aktif dipakai) ─────────────────────
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="noreply@simklinik.local"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 2.7 Verifikasi Instalasi

Setelah `php artisan serve`, cek poin-poin berikut:

- [ ] `http://localhost:8000` menampilkan landing page SIM Klinik
- [ ] Login sebagai `admin@klinik.test` → diarahkan ke dashboard admin
- [ ] Menu **Poli** dan **Jadwal** terlihat di navbar admin
- [ ] Login sebagai `pasien@klinik.test` → diarahkan ke dashboard pasien
- [ ] Klik **Jadwal Dokter** → wizard 3-step muncul
- [ ] Login sebagai `apoteker@klinik.test` → menu Obat & Resep tersedia

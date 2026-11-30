# SIAKAD Mini — Sistem Informasi Data Mahasiswa

Sistem Informasi Manajemen Data Sederhana untuk pengelolaan data mahasiswa. Dibangun dengan **PHP murni (native)** dan **MySQL/MariaDB**, dilengkapi otentikasi berbasis session, CRUD lengkap, validasi server-side, sanitasi input, serta antarmuka **dua bahasa** (Indonesia dan Inggris).

**Repository:** <https://github.com/milaazl/sim-data-mahasiswa>

![Dashboard SIAKAD Mini](docs/screenshots/02-dashboard.png)

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Kesesuaian dengan Ketentuan Tugas](#kesesuaian-dengan-ketentuan-tugas)
- [Teknologi](#teknologi)
- [Struktur Proyek](#struktur-proyek)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Alur Program](#alur-program)
- [Keamanan](#keamanan)
- [Struktur Database](#struktur-database)
- [Pengujian](#pengujian)
- [Dokumentasi & Laporan](#dokumentasi--laporan)
- [Lisensi](#lisensi)

## Fitur Utama

- **Otentikasi login** menggunakan `$_SESSION`, password di-hash dengan `password_hash()` dan diverifikasi dengan `password_verify()`.
- **Proteksi halaman CRUD** — seluruh halaman data mahasiswa hanya dapat diakses setelah login.
- **CRUD lengkap**:
  - Create: menambah data mahasiswa dari form POST.
  - Read: daftar mahasiswa dengan pencarian, filter status/program studi, dan paginasi.
  - Update: mengubah data berdasarkan ID.
  - Delete: menghapus data dengan konfirmasi dan proteksi CSRF.
- **Validasi server-side** menggunakan struktur `if`/`elseif` untuk seluruh field.
- **Sanitasi input** dengan `trim()`, `strip_tags()`, `preg_replace()`, `filter_var()`, dan **escaping output** dengan `htmlspecialchars()`.
- **Dua bahasa**: Indonesia (ID) dan Inggris (EN). Pilihan bahasa disimpan di `$_SESSION['lang']`, sehingga konsisten saat berpindah halaman.
- **Keamanan tambahan**: prepared statement PDO, token CSRF, session regeneration, timeout session, cookie `HttpOnly` + `SameSite=Lax`, dan proteksi direktori sensitif.
- **Antarmuka responsif** tanpa framework CSS/JS eksternal.
- **Data contoh** dan **akun demo** siap pakai.

## Kesesuaian dengan Ketentuan Tugas

| Kebutuhan | Implementasi | Lokasi |
|---|---|---|
| Form input HTML metode POST | Form login, tambah, edit, hapus, logout | `login.php`, `includes/student_form.php`, `students/*.php` |
| Percabangan validasi | `if`/`elseif` per field dan pengecekan duplikasi | `includes/validation.php` |
| Sanitasi input | `sanitize_text()`, `sanitize_email()`, `sanitize_phone()`, `filter_var()` | `includes/functions.php`, `includes/validation.php` |
| Koneksi database | PDO MySQL dengan charset `utf8mb4` | `config/database.php` |
| Create | `INSERT INTO students` | `students/create.php` |
| Read | Tabel + pencarian + filter + paginasi | `students/index.php`, `students/show.php` |
| Update | `UPDATE students ... WHERE id = :id` | `students/edit.php` |
| Delete | `DELETE FROM students WHERE id = :id` | `students/delete.php` |
| Login session | `$_SESSION['user']`, `require_auth()` | `login.php`, `includes/auth.php` |
| Dual bahasa | Kamus ID/EN + `$_SESSION['lang']` | `lang/`, `set_language.php` |
| Export SQL | Struktur + data contoh | `database/sim_mahasiswa.sql` |
| Laporan PDF | Screenshot dan penjelasan alur | `docs/Laporan_Tugas_2.pdf` |

## Teknologi

- PHP 8.2 (native, tanpa framework)
- MySQL 8 / MariaDB 10.4+ (diuji pada MariaDB 10.4.32)
- PDO untuk akses database
- HTML5, CSS3, JavaScript vanilla
- Tidak membutuhkan Composer atau CDN

## Struktur Proyek

```text
sim-data-mahasiswa/
├── assets/
│   ├── css/style.css
│   ├── js/app.js
│   └── favicon.svg
├── config/
│   ├── config.php          # Konfigurasi aplikasi, session, base URL
│   └── database.php        # Koneksi PDO
├── database/
│   └── sim_mahasiswa.sql   # Export struktur + data contoh
├── docs/
│   ├── Laporan_Tugas_2.pdf
│   ├── laporan.html
│   └── screenshots/
├── includes/
│   ├── auth.php
│   ├── footer.php
│   ├── functions.php
│   ├── header.php
│   ├── student_form.php
│   ├── student_not_found.php
│   └── validation.php
├── lang/
│   ├── id.php
│   └── en.php
├── students/
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   ├── index.php
│   └── show.php
├── dashboard.php
├── index.php
├── login.php
├── logout.php
├── set_language.php
├── router.php
└── README.md
```

## Instalasi

### 1. Siapkan database

Jalankan MySQL/MariaDB, lalu impor file SQL.

**Via phpMyAdmin**

1. Buka `http://localhost/phpmyadmin`.
2. Klik tab **Import**.
3. Pilih `database/sim_mahasiswa.sql`.
4. Klik **Go/Import**.

**Via terminal**

```bash
mysql -u root -p < database/sim_mahasiswa.sql
```

Database `sim_mahasiswa` akan dibuat otomatis beserta tabel `users` dan `students`.

### 2. Letakkan proyek

**Opsi A — XAMPP**

Salin folder proyek ke:

```text
C:\xampp\htdocs\sim-data-mahasiswa
```

Jalankan Apache dan MySQL dari XAMPP Control Panel. Buka:

```text
http://localhost/sim-data-mahasiswa/
```

**Opsi B — PHP built-in server**

Dari folder proyek:

```bash
php -S localhost:8000 router.php
```

Buka `http://localhost:8000/`.

### 3. Sesuaikan konfigurasi database

Jika username/password MySQL berbeda, ubah di `config/config.php`:

```php
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'sim_mahasiswa');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
```

Nilai default cocok untuk XAMPP dengan user `root` tanpa password.

## Akun Demo

| Field | Nilai |
|---|---|
| Username | `admin` |
| Password | `Admin123!` |

> Untuk penggunaan produksi, segera ubah password demo. Hash password tersimpan di tabel `users`, bukan sebagai teks biasa.

## Alur Program

### Login dan proteksi session

```text
Buka halaman
   ↓
require_auth() mengecek $_SESSION['user']
   ├─ belum login → simpan URL tujuan → redirect login + pesan
   └─ sudah login → cek timeout → lanjut halaman
   ↓
Login POST → verifikasi CSRF → sanitasi username → query prepared statement
   ↓
password_verify() → berhasil → session_regenerate_id() → simpan user → redirect
```

### CRUD mahasiswa

```text
Form POST
   ↓
Verifikasi token CSRF
   ↓
Sanitasi seluruh input
   ↓
Validasi server-side (required, format, panjang, duplikasi)
   ├─ gagal → tampilkan pesan per field + pertahankan isian
   └─ valid → INSERT / UPDATE / DELETE dengan prepared statement
                 ↓
          flash message → redirect (PRG pattern)
```

### Pergantian bahasa

```text
Klik ID / EN
   ↓
set_language.php?lang=en&next=/students/index.php
   ↓
validasi nilai bahasa → $_SESSION['lang'] = 'en'
   ↓
redirect kembali ke halaman yang sama
   ↓
t() membaca kamus lang/en.php
```

## Keamanan

- **SQL Injection**: seluruh query yang melibatkan input pengguna memakai prepared statement PDO.
- **XSS**: output di-escape dengan `e()` yang membungkus `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`; input dibersihkan dari tag HTML.
- **CSRF**: setiap form POST memiliki token acak per session; token diverifikasi dengan `hash_equals()`.
- **Session**: `session_regenerate_id(true)` saat login/logout, `HttpOnly`, `SameSite=Lax`, batas waktu 30 menit.
- **Password**: hash bcrypt (`PASSWORD_DEFAULT`), bukan plaintext.
- **Direktori sensitif**: `config/`, `includes/`, `lang/`, dan `database/` dilindungi `.htaccess`; router lokal memblokir akses langsung.
- **Open redirect**: parameter redirect hanya menerima path internal yang aman.

## Struktur Database

### Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED | Primary key |
| `username` | VARCHAR(50) | Unik |
| `password_hash` | VARCHAR(255) | Hash bcrypt |
| `full_name` | VARCHAR(100) | Nama pengguna |
| `role` | VARCHAR(20) | Default `admin` |
| `is_active` | TINYINT(1) | Status akun |
| `last_login_at` | DATETIME | Waktu login terakhir |
| `created_at` | TIMESTAMP | Waktu pembuatan |

### Tabel `students`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT UNSIGNED | Primary key |
| `nim` | VARCHAR(20) | Unik, 8–15 digit |
| `nama` | VARCHAR(100) | Nama lengkap |
| `jenis_kelamin` | ENUM('L','P') | Laki-laki/perempuan |
| `tanggal_lahir` | DATE | Tanggal lahir |
| `program_studi` | ENUM('TI','SI','MI','TK','AK') | Kode program studi |
| `email` | VARCHAR(120) | Unik |
| `no_hp` | VARCHAR(25) | Nomor telepon |
| `alamat` | VARCHAR(255) | Alamat |
| `status` | ENUM | aktif/cuti/lulus/nonaktif |
| `created_at` | TIMESTAMP | Waktu dibuat |
| `updated_at` | TIMESTAMP | Waktu diperbarui |

## Pengujian

Pengujian dilakukan pada PHP 8.2.12 dan MariaDB 10.4.32 menggunakan browser Chrome.

| Skenario | Hasil |
|---|---|
| Akses dashboard tanpa login | Dialihkan ke login + pesan peringatan |
| Login dengan password salah | Ditolak dengan pesan generik |
| Login dengan akun demo | Berhasil masuk ke dashboard |
| Tambah data valid | Data tersimpan dan muncul di detail |
| Tambah NIM duplikat | Validasi menolak dan menampilkan pesan |
| Submit form kosong | 8 pesan validasi field tampil |
| Ubah nomor HP | Perubahan tersimpan |
| Hapus data | Data terhapus setelah konfirmasi |
| Pencarian + filter | Hasil sesuai kriteria |
| Ganti bahasa saat filter aktif | Bahasa berubah, query tetap dipertahankan |
| Akses langsung `config/config.php` | HTTP 403 |
| Akses langsung file `.sql` | HTTP 403 |

## Dokumentasi & Laporan

- Laporan PDF: [`docs/Laporan_Tugas_2.pdf`](docs/Laporan_Tugas_2.pdf)
- Sumber laporan HTML: [`docs/laporan.html`](docs/laporan.html)
- Screenshot antarmuka: [`docs/screenshots/`](docs/screenshots/)

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

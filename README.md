# UKM Tari — Website Sistem Informasi

Website pendaftaran dan manajemen anggota UKM Tari Himpunan Mahasiswa Sistem Informasi.

## Tech Stack
- **Backend**: Native PHP
- **Frontend**: Tailwind CSS (CDN)
- **Database**: MySQL
- **Bahasa UI**: Bahasa Indonesia

## Cara Setup

### 1. Siapkan Database
1. Buka phpMyAdmin atau MySQL client
2. Jalankan file `database.sql`
3. Database `ukm_tari` dan tabel `users` akan dibuat otomatis

### 2. Konfigurasi Database
Edit file `includes/db.php` sesuai konfigurasi MySQL kamu:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // username MySQL
define('DB_PASS', '');          // password MySQL
define('DB_NAME', 'ukm_tari');
```

### 3. Jalankan dengan PHP
```bash
cd ukm-tari
php -S localhost:8000
```
Buka browser: http://localhost:8000

Atau letakkan folder di `htdocs` (XAMPP) / `www` (WAMP).

## Akun Admin Default
- **Username**: `admin`
- **Password**: `password`

> ⚠️ Ganti password admin setelah pertama kali login!

## Struktur Folder
```
/ukm-tari
├── /admin          → Dashboard admin (login, users, logout)
├── /pages          → Halaman publik (tentang, pendaftaran)
├── /includes       → Header, footer, koneksi DB
├── /assets         → (siap untuk CSS/JS/gambar custom)
├── index.php       → Halaman beranda
└── database.sql    → Script setup database
```

## Fitur
- ✅ Halaman publik: Beranda, Tentang, Pendaftaran
- ✅ Formulir pendaftaran anggota dengan validasi
- ✅ Login admin
- ✅ Dashboard admin dengan statistik
- ✅ CRUD data mahasiswa
- ✅ Filter & search data
- ✅ Update status pendaftaran (pending/diterima/ditolak)
- ✅ Tema hijau NU, responsif mobile
- ✅ Keamanan: bcrypt hash, prepared statements

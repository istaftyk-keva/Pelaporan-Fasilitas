# SIPERUM - Sistem Pelaporan Fasilitas Umum Rusak

## Cara Install

### 1. Import Database
- Buka phpMyAdmin
- Import file `database/pelaporan_fasilitas.sql`

### 2. Konfigurasi Database
Edit file `config/database.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";       // sesuaikan password MySQL kamu
$db   = "pelaporan_fasilitas";
```

### 3. Upload ke Server
- Taruh folder project di `htdocs/` (XAMPP) atau `www/` (WAMP)
- Akses via: `http://localhost/pelaporan fasilitas/`

### 4. Akun Default
- **Admin:** admin@siperum.com / admin123
- Register akun masyarakat baru via halaman register

## Struktur Folder
```
pelaporan fasilitas/
├── auth/           Login, Register, Logout
├── admin/          Panel admin
├── masyarakat/     Panel masyarakat
├── config/         Konfigurasi DB & auth
├── includes/       Header & sidebar reusable
├── uploads/laporan/ Foto laporan (auto-created)
└── database/       File SQL
```

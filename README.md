# E-Catalog Pariwisata Kabupaten Magetan

Aplikasi web berbasis Laravel untuk mengelola dan mempromosikan informasi destinasi wisata, agenda event, serta berita pariwisata Kabupaten Magetan. Dikembangkan sebagai produk Kerja Praktek / Magang di Dinas Pariwisata dan Kebudayaan Kabupaten Magetan.

## Fitur Utama

### Halaman Publik (Pengunjung & Wisatawan)
- **Beranda**: Slideshow banner utama, wisata unggulan, daftar wisata terbaru, agenda event, berita terkini, dan statistik singkat.
- **Destinasi Wisata**: Daftar destinasi dengan pencarian, filter kategori & kecamatan, galeri foto, peta lokasi, rating, dan ulasan pengunjung.
- **Event & Agenda**: Kalender kegiatan wisata daerah beserta filter status (Mendatang / Terlewat) dan halaman detail acara.
- **Berita Terkini**: Artikel dan informasi kegiatan pariwisata daerah.
- **Tentang**: Profil singkat platform dan informasi kontak dinas.
- **Akun Pengguna**: Registrasi/login, profil pengguna, manajemen wisata disukai (wishlist), serta riwayat ulasan.

### Panel Admin
- **Dashboard**: Ringkasan statistik data wisata, event, ulasan, dan aktivitas terbaru.
- **Manajemen Wisata**: CRUD destinasi wisata, galeri foto, dan fitur pin wisata unggulan.
- **Manajemen Event**: CRUD agenda event beserta validasi tanggal pelaksanaan.
- **Manajemen Berita, Banner, & Galeri**: Pengelolaan artikel, banner beranda, dan dokumentasi foto.
- **Manajemen Ulasan**: Moderasi serta tanggapan resmi pengelola terhadap ulasan wisatawan.
- **Laporan**: Rekap dan export laporan data pariwisata ke format PDF.

## Teknologi yang Digunakan

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Blade Template, Bootstrap 5 (v5.3.3), Custom CSS, FontAwesome
- **Database**: MySQL (atau SQLite untuk pengujian)
- **Autentikasi & Hak Akses**: Laravel Breeze (multi-guard web & admin), Spatie Laravel Permission
- **Export PDF**: barryvdh/laravel-dompdf

## Panduan Menjalankan Proyek

### 1. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan konfigurasi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=magang_ecatalog
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Instalasi Dependensi (Jika folder `vendor` belum ada)
```bash
composer install
php artisan key:generate
```

### 3. Persiapan Database
Buat database `magang_ecatalog` di MySQL, lalu import `database/dump.sql` atau jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

### 4. Storage Link & Jalankan Server
```bash
php artisan storage:link
php artisan serve
```

Aplikasi dapat diakses melalui `http://localhost:8000`.

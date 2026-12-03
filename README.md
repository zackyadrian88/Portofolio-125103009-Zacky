# Laravel Belajar — Website Portofolio (Adaptasi Copy_Porto)

Aplikasi web portofolio pribadi berbasis **Laravel 13**, **PHP 8.5+**, dan **MySQL** (`portfolio_db`), hasil adaptasi dari project PHP Native `Copy_Porto`.

## Ringkasan Perubahan & Struktur Utama

- **Routing & Controller:**
  - `routes/web.php` & `app/Http/Controllers/PortfolioController.php`:
    - `GET /` (`/index.php`) → Halaman Beranda / Resume
    - `GET /portfolio` (`/portfolio.php`) → Halaman Proyek & Daftar Keterampilan
    - `GET /contact` (`/contact.php`) → Halaman Informasi Kontak & Form Kirim Pesan
    - `POST /contact` → Validasi dan penyimpanan pesan form ke tabel `Pesan_masuk` (AJAX JSON / redirect fallback)
- **Views & Aset Frontend:**
  - `resources/views/layouts/app.blade.php`, `index.blade.php`, `portfolio.blade.php`, `contact.blade.php`
  - `public/style.css`, `public/script.js`, `public/assets/profile.jpg` (menggunakan CDN Bootstrap 5.3.3, Google Fonts, dan jQuery 3.7.1; tanpa build NPM/Vite)
- **Database & Seeder (`portfolio_db`):**
  - `database/migrations/2026_11_26_000001_create_portfolio_tables.php`: `tbl_data_pribadi`, `tbl_pendidikan`, `tbl_pengalaman`, `tbl_portofolio`, `tbl_skill`, `tbl_kontak`
  - `database/migrations/2026_11_26_000002_create_pesan_masuk_table.php`: `Pesan_masuk`
  - `database/seeders/PortfolioSeeder.php` (dipanggil oleh `DatabaseSeeder.php`)
  - `database/db_portofolio.sql` (referensi skema & data awal asli)
- **Testing & Dokumentasi:**
  - `tests/Feature/ExampleTest.php` (menguji route `/`, `/portfolio`, `/contact`, dan `POST /contact` ke `Pesan_masuk`)
  - `DESIGN.md` & `MODUL_PRAKTIKUM_MVC_JAWABAN.md`

## Menjalankan Secara Lokal

1. Pastikan service **MySQL** aktif dan database `portfolio_db` sudah dibuat, lalu sesuaikan `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portfolio_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
2. Jalankan migrasi, seeder, dan server lokal:
   ```powershell
   php artisan migrate --seed
   php artisan serve
   ```
3. Buka `http://127.0.0.1:8000`.
4. Jalankan pengujian:
   ```powershell
   php artisan test
   ```

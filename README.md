# Laravel Belajar — Website Portofolio (Adaptasi Copy_Porto)

Aplikasi web portofolio pribadi berbasis **Laravel 13**, **PHP 8.5+**, dan **MySQL** (`portfolio_db`), hasil adaptasi dari project PHP Native `Copy_Porto`.

## Ringkasan Perubahan & Struktur Utama

- **Routing & Controller:**
  - `routes/web.php` & `app/Http/Controllers/PortfolioController.php`:
    - `GET /` (`/index.php`) → Halaman Beranda / Resume + Banner Cuaca Jakarta (Open-Meteo API dengan fallback offline)
    - `GET /portfolio` (`/portfolio.php`) → Halaman Proyek & Daftar Keterampilan
    - `GET /contact` (`/contact.php`) → Halaman Informasi Kontak & Form Kirim Pesan dengan dropdown Provinsi & Kota (API Wilayah Indonesia)
    - `GET /contact/kota/{id}` → Endpoint proxy daftar Kota/Kabupaten berdasarkan ID Provinsi
    - `POST /contact` → Validasi dan penyimpanan pesan form (termasuk `provinsi` dan `kota`) ke tabel `Pesan_masuk`
    - `GET /api-explorer` → Antarmuka web interaktif untuk menguji seluruh endpoint REST API & melihat status API pihak ketiga
  - `routes/api.php` & `app/Http/Controllers/Api/`:
    - `GET|POST|PUT|PATCH|DELETE /api/portofolio` (`PortofolioApiController`, `PortofolioResource`, mendukung `?search=`)
    - `GET|POST|PUT|PATCH|DELETE /api/skills` (`SkillApiController`, `SkillResource`, mendukung `?search=`)
- **Postman Collection:**
  - `postman/portofolio-api.postman_collection.json` (siap diimpor ke Postman untuk menguji seluruh endpoint Unit 1, 2, dan 3)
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
  - `tests/Feature/ApiPracticeTest.php` (menguji API Wilayah, Open-Meteo + fallback offline, REST API `/api/portofolio` & `/api/skills`, validasi 422, 404, `?search=`, dan `/api-explorer`)
  - `DESIGN.md` & `MODUL_PRAKTIKUM_MVC_JAWABAN.md`

## Menjalankan Secara Lokal

1. Pastikan service **MySQL** aktif dan database `portfolio_db` sudah dibuat (atau gunakan SQLite lokal untuk pengujian cepat), lalu sesuaikan `.env`:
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
3. Buka `http://127.0.0.1:8000` (atau `/api-explorer` untuk antarmuka uji API).
4. Jalankan pengujian:
   ```powershell
   php artisan test
   ```

## Screenshot Antarmuka Implementasi API

- Beranda + Banner Cuaca Jakarta (`Open-Meteo API`): [`docs/screenshots/01-beranda-weather-banner.png`](docs/screenshots/01-beranda-weather-banner.png)
- Form Kontak + Dropdown Provinsi & Kota (`API Wilayah Indonesia`): [`docs/screenshots/02-contact-wilayah-api.png`](docs/screenshots/02-contact-wilayah-api.png)
- API Explorer — `GET /api/portofolio` (`200 OK`): [`docs/screenshots/03-api-explorer-get-200.png`](docs/screenshots/03-api-explorer-get-200.png)
- API Explorer — `GET /api/portofolio/9999` (`404 Not Found`): [`docs/screenshots/04-api-explorer-get-404.png`](docs/screenshots/04-api-explorer-get-404.png)
- API Explorer — `POST /api/portofolio` Invalid (`422 Unprocessable Content`): [`docs/screenshots/05-api-explorer-post-422.png`](docs/screenshots/05-api-explorer-post-422.png)

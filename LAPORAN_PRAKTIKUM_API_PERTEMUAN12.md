# Laporan Praktikum Pertemuan 12 — Memanfaatkan API Pihak Ketiga dan Membangun REST API

| Keterangan | Detail |
| :--- | :--- |
| **Nama** | Zacky Adrian |
| **NIM** | 125103009 |
| **Mata Kuliah** | Pemrograman Web |
| **Topik** | Praktikum API: Memanfaatkan API Pihak Ketiga dan Membangun REST API |
| **Framework / Tools** | Laravel 13, PHP 8.5, SQLite/MySQL, Postman, Git & GitHub |
| **Link Repository** | https://github.com/zackyadrian88/Portofolio-125103009-Zacky |

---

## 1. Tujuan Praktikum

1. Mengintegrasikan API pihak ketiga tanpa API key (**API Wilayah Indonesia** dan **Open-Meteo Weather API**) ke dalam aplikasi Laravel dengan penanganan *timeout* dan mode cadangan (*offline fallback*).
2. Membangun **REST API** menggunakan Eloquent ORM, `JsonResource`, validasi input, dan status code HTTP yang tepat (`200`, `201`, `204`, `404`, `422`).
3. Menambahkan fitur pencarian berbasis query parameter (`?search=`), antarmuka uji **API Explorer** (`/api-explorer`), pengujian otomatis PHPUnit, serta ekspor **Postman Collection**.

---

## 2. Unit 1 — Memanfaatkan API Pihak Ketiga

### 2.1 Layanan `ExternalApiService`

Seluruh pemanggilan API pihak ketiga dipusatkan di `app/Services/ExternalApiService.php` menggunakan Laravel `Http::timeout(5)` dan blok `try/catch` agar aplikasi tetap berjalan normal tanpa error meskipun koneksi internet terputus:

- `getProvinces()` → mengambil daftar provinsi dari `https://emsifa.github.io/api-wilayah-indonesia/api/provinces.json` (mengembalikan `[]` jika gagal).
- `getRegencies(string $provinceId)` → memvalidasi ID provinsi numerik lalu mengambil daftar kota/kabupaten dari `https://emsifa.github.io/api-wilayah-indonesia/api/regencies/{id}.json`.
- `getJakartaWeather()` → mengambil suhu dan kecepatan angin Jakarta dari `https://api.open-meteo.com/v1/forecast?latitude=-6.21&longitude=106.85&current=temperature_2m,wind_speed_10m` (mengembalikan `null` jika gagal).

### 2.2 Banner Cuaca Jakarta di Halaman Beranda (`/`)

Controller `PortfolioController::index()` memanggil `$this->externalApi->getJakartaWeather()` dan mengirimkannya ke view `resources/views/index.blade.php`:

- Jika data cuaca tersedia, banner menampilkan suhu dan kecepatan angin terkini dari Open-Meteo API.
- Jika API tidak terjangkau (*offline*), banner menampilkan pesan cadangan secara aman tanpa error.

![Beranda dengan Banner Cuaca Jakarta](docs/screenshots/01-beranda-weather-banner.png)

### 2.3 Dropdown Bertingkat Provinsi & Kota di Halaman Kontak (`/contact`)

- `PortfolioController::contact()` memuat daftar provinsi ke dropdown `#provinsi` di `resources/views/contact.blade.php`.
- Saat provinsi dipilih, `public/script.js` memanggil endpoint lokal `GET /contact/kota/{id}` (`PortfolioController::kota()`) untuk mengisi dropdown `#kota` secara dinamis.
- Migrasi `database/migrations/2026_12_17_000003_add_wilayah_to_pesan_masuk_table.php` menambahkan kolom `provinsi` dan `kota` pada tabel `Pesan_masuk` sehingga pilihan wilayah ikut tersimpan saat formulir dikirim (`POST /contact`).

![Form Kontak dengan Dropdown Provinsi dan Kota](docs/screenshots/02-contact-wilayah-api.png)

---

## 3. Unit 2 — Membangun REST API dengan Eloquent

### 3.1 Konfigurasi Route & Model

1. Menjalankan `php artisan install:api` dan `php artisan migrate` untuk mengaktifkan `routes/api.php` (terpasang di `bootstrap/app.php`) serta Laravel Sanctum.
2. Membuat model Eloquent dengan `$fillable` dan *type casting*:
   - `app/Models/Portofolio.php` (tabel `tbl_portofolio`)
   - `app/Models/Skill.php` (tabel `tbl_skill`)
   - `app/Models/PesanMasuk.php` (tabel `Pesan_masuk`)
3. Membuat `app/Http/Resources/PortofolioResource.php` dan `app/Http/Resources/SkillResource.php` untuk memformat output JSON pada kunci `data`.
4. Mendaftarkan resource route di `routes/api.php`:
   ```php
   Route::apiResource('portofolio', PortofolioApiController::class);
   Route::apiResource('skills', SkillApiController::class);
   ```

### 3.2 Tabel Pengujian Endpoint REST API (`/api/portofolio`)

| No | Method & Endpoint | Payload / Keterangan | Status Code | Hasil |
| :--- | :--- | :--- | :---: | :--- |
| 1 | `GET /api/portofolio` | Header `Accept: application/json` | `200 OK` | Daftar seluruh portofolio di dalam kunci `data` |
| 2 | `GET /api/portofolio/1` | ID valid | `200 OK` | Detail satu data portofolio |
| 3 | `GET /api/portofolio/9999` | ID tidak ditemukan | `404 Not Found` | JSON `NotFoundHttpException` |
| 4 | `POST /api/portofolio` | Body JSON valid (`judul`, `tahun`, `kategori`, `deskripsi`) | `201 Created` | Data baru tersimpan beserta ID-nya |
| 5 | `POST /api/portofolio` | Body JSON tidak valid (`{"judul":"","tahun":""}`) | `422 Unprocessable Content` | Pesan kesalahan validasi JSON |
| 6 | `PUT /api/portofolio/{id}` | Update field tertentu (mis. `kategori`) | `200 OK` | Data diperbarui di database |
| 7 | `DELETE /api/portofolio/{id}` | Hapus berdasarkan ID | `204 No Content` | Data terhapus tanpa isi body |

### 3.3 Screenshot Uji Endpoint (`200`, `404`, `422`)

#### Request 1 — `GET /api/portofolio` (`200 OK`)
![API Explorer GET 200](docs/screenshots/03-api-explorer-get-200.png)

#### Request 3 — `GET /api/portofolio/9999` (`404 Not Found`)
![API Explorer GET 404](docs/screenshots/04-api-explorer-get-404.png)

#### Request 5 — `POST /api/portofolio` Invalid (`422 Unprocessable Content`)
![API Explorer POST 422](docs/screenshots/05-api-explorer-post-422.png)

---

## 4. Unit 3 — Praktikum Mandiri & PBL

### 4.1 Pencarian (`?search=`)

Method `PortofolioApiController::index()` mendukung parameter `?search=` untuk mencari berdasarkan `judul`, `kategori`, atau `deskripsi`. Jika tidak ada data yang cocok (mis. `?search=TidakAdaSamaSekali`), API tetap mengembalikan status `200 OK` dengan `{"data": []}`.

### 4.2 Tantangan Opsional — REST API Kedua (`/api/skills`)

Dengan pola yang sama, dibuat `SkillApiController` dan `SkillResource` pada endpoint `/api/skills` yang mendukung CRUD lengkap (`GET`, `POST`, `PUT`, `DELETE`) dan pencarian `?search=` pada kolom `kategori` dan `nama_skill`.

### 4.3 Antarmuka Web API Explorer (`/api-explorer`)

Ditambahkan halaman `resources/views/api-explorer.blade.php` dan `public/api-explorer.js` yang dapat diakses melalui menu navigasi **API Explorer** untuk menguji seluruh skenario REST API secara langsung dari browser dan melihat status layanan API pihak ketiga.

### 4.4 Postman Collection

Seluruh request Unit 1, Unit 2, dan Unit 3 telah diekspor ke berkas:
- `postman/portofolio-api.postman_collection.json`

---

## 5. Hasil Pengujian Otomatis (`php artisan test`)

Pengujian fitur ditulis di `tests/Feature/ExampleTest.php` dan `tests/Feature/ApiPracticeTest.php` mencakup halaman web, simulasi respons sukses & gagal API pihak ketiga (`Http::fake`), penyimpanan wilayah ke database, CRUD REST API, pencarian `?search=`, serta status code `200`, `201`, `204`, `404`, dan `422`.

```text
php artisan test
-> passed: 8 tests, 58 assertions
```

---

## 6. Kesimpulan

Implementasi integrasi API pihak ketiga (API Wilayah Indonesia dan Open-Meteo) serta pembangunan REST API Laravel (`/api/portofolio` dan `/api/skills`) beserta validasi, pencarian `?search=`, halaman interaktif `/api-explorer`, pengujian PHPUnit, dan Postman collection telah berjalan sesuai seluruh target modul praktikum Pertemuan 12.

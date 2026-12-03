# DESIGN.md — Multi-Stack Design System, Architecture & Anti-Slop Guardrail

Dokumen ini menjadi standar kerja utama untuk perancangan UI, arsitektur komponen/modul, dan kualitas kode di seluruh proyek yang menggunakan stack:
**JavaScript, Node.js, Vite, PHP, Python, React.js, Laravel, Laragon, Tailwind CSS, HTML/CSS.**

Prinsip inti dokumen ini:
1. **Isolasi Antar-Stack:** Setiap teknologi memiliki batas tanggung jawab, konvensi penamaan, dan struktur direktori masing-masing—tidak saling tumpang tindih.
2. **Atomic Design + Modular Design:** UI disusun bertingkat dari bagian terkecil hingga halaman utuh; logika dan fitur dipecah menjadi modul terpisah agar hemat konteks AI, mudah di-debug, dan minim regresi.
3. **Anti-Slop Guardrail:** Mencegah tampilan generik ala template AI, duplikasi komponen/logika, perubahan di luar cakupan (*scope creep*), dan tata letak yang tidak responsif.

---

## 1. Identitas & Arah Desain Umum (General Design Direction)

* **Nuansa Desain:** Bersih, fungsional, terstruktur, berorientasi pada kejelasan informasi dan kecepatan interaksi, tanpa hiasan visual yang tidak memiliki tujuan fungsional.
* **Hierarki & Keterbacaan:** Kontras teks dan latar belakang harus memadai; ukuran font, ketebalan, dan jarak antar-elemen harus konsisten mengikuti skala.
* **Responsivitas:** Wajib nyaman di layar mobile maupun desktop tanpa *horizontal overflow* atau elemen terpotong.
* **Konteks Realistis:** Gunakan label, data, dan teks yang sesuai domain aplikasi—hindari *placeholder* kosong atau salinan teks klise.

---

## 2. Token Desain Universal (Design Tokens)

Gunakan nilai token berikut sebagai acuan dasar (dapat disesuaikan per proyek, namun harus konsisten di seluruh lapisan UI):

* **Color Tokens:**
  * Background Utama: `[mis. #0F1115 atau #FFFFFF]`
  * Surface / Card / Panel: `[mis. #171A21 atau #F8FAFC]`
  * Border / Divider: `[mis. #262B36 atau #E2E8F0]`
  * Teks Utama: `[mis. #F3F4F6 atau #0F172A]`
  * Teks Sekunder / Muted: `[mis. #9CA3AF atau #475569]`
  * Aksen Utama: `[mis. #2563EB atau identitas brand proyek]`
  * Status (`success`, `warning`, `danger`, `info`): Konsisten dan tidak mengandalkan warna saja untuk menyampaikan status.
* **Typography Tokens:**
  * Heading: `[mis. Plus Jakarta Sans / Inter]`
  * Body: `[mis. Inter / Plus Jakarta Sans]`
  * Monospace / Angka / Kode: `[mis. JetBrains Mono]` (gunakan *tabular numerals* untuk angka, harga, metrik, dan tabel).
* **Spacing, Radius & Border:**
  * Skala Jarak (*Spacing*): Berbasis kelipatan `4px` / `8px` (`4, 8, 12, 16, 24, 32, 48`).
  * Border Radius: Konsisten per jenis elemen (mis. `6px` untuk input/tombol, `10px–12px` untuk card/modal).
  * Kedalaman (*Elevation*): Utamakan *border* tipis atau perbedaan *surface* dibanding bayangan tebal.

---

## 3. Arsitektur Atomic Design & Modular Design

### Atomic Design (Struktur Antarmuka / UI)
* **Atoms:** Komponen UI paling kecil dan berdiri sendiri (`Button`, `Input`, `Label`, `Badge`, `Icon`, `Divider`). Fokus pada tampilan dan interaksi dasar, bukan logika bisnis.
* **Molecules:** Gabungan beberapa *atom* dengan satu fungsi spesifik (`SearchBar`, `FormGroup`, `StatCardItem`, `FilterPill`).
* **Organisms:** Blok antarmuka yang lebih kompleks (`Navbar`, `Sidebar`, `DataTable`, `ModalDialog`, `PageHeader`).
* **Templates:** Kerangka tata letak (*layout shell*) yang mengatur posisi *organisms* tanpa mengikat data/domain spesifik.
* **Pages:** Halaman akhir yang menggabungkan *templates*, *organisms*, dan data/modul fitur.

### Modular Design (Struktur Logika & Fitur)
* **Mandiri (*Decoupled*):** Pisahkan fitur, layanan data (*API/service*), validasi, dan *state* ke modul masing-masing agar perubahan satu bagian tidak merusak bagian lain.
* **Bisa Dipakai Ulang (*Reusable*):** Fungsi utilitas, *formatter*, dan klien data ditulis sekali di modul yang tepat, bukan disalin-tempel.
* **Terfokus (*Scoped Editing*):** Saat menambah atau mengubah fitur, sentuh hanya *atom/molecule/organism* dan modul yang relevan.

---

## 4. Aturan Isolasi Per Stack (Dilarang Saling Bercampur)

Setiap stack memiliki batas peran yang tegas:

### A. HTML / CSS
* **HTML:** Fokus pada struktur semantik (`<header>`, `<main>`, `<section>`, `<nav>`, `<form>`, `<table>`) dan aksesibilitas dasar. Hindari *inline style* berlebih dan struktur `<div>` bersarang tanpa makna.
* **CSS:** Gunakan *custom properties* (`:root` variables) untuk token jika tidak memakai framework; pisahkan *reset/base*, *layout*, dan *komponen*. Jangan mencampur aturan CSS mentah acak ke dalam komponen React atau Blade bila sudah distandarkan dengan Tailwind/komponen.

### B. Tailwind CSS
* Gunakan *utility classes* untuk *spacing*, *layout*, warna, dan *responsive breakpoints* sesuai token proyek.
* Ekstrak pola berulang ke komponen UI atau `@layer components` secara terukur—jangan menulis ulang blok *utility* panjang yang sama berulang kali di banyak file.
* Hindari *arbitrary values* (`[...]`) yang tidak perlu jika nilai token standar sudah tersedia.

### C. JavaScript & Node.js
* **JavaScript (Browser/UI):** Fokus pada manipulasi *state* UI, interaksi, dan validasi sisi klien. Jangan menaruh logika bisnis berat atau rahasia akses di kode klien.
* **Node.js:** Fokus pada *tooling*, *build/dev scripts*, API/backend service, atau automasi lokal. Pisahkan *routes/controllers*, *services/business logic*, dan *config/env*.

### D. Vite & React.js
* **Vite:** Hanya untuk konfigurasi *bundling*, *dev server*, *aliases*, dan *build pipeline*. Jangan menaruh logika aplikasi di `vite.config.*`.
* **React.js:** Terapkan Atomic Design (`atoms/`, `molecules/`, `organisms/`, `templates/`, `pages/`) dan pisahkan logika data/state ke `hooks/` atau `modules/<fitur>/`. Komponen presentasional sebaiknya tipis dan mudah diuji/ditinjau.

### E. PHP & Laravel (dengan Laragon)
* **PHP:** Tulis kode PHP yang bersih, *typed*, dan terstruktur; hindari mencampur *query* database, logika bisnis, dan *markup* HTML dalam satu file mentah.
* **Laravel:** Ikuti konvensi MVC/service layer (`Routes` -> `Controllers` -> `FormRequests`/`Services`/`Models` -> `Blade Components/Views`). Pecah tampilan Blade menjadi komponen yang dapat dipakai ulang alih-alih satu file view raksasa.
* **Laragon:** Gunakan Laragon sebagai lingkungan lokal (*virtual host*, PHP/Node/database service). Jangan menaruh catatan konfigurasi server lokal atau *path* mesin spesifik ke dalam kode aplikasi utama.

### F. Python
* Gunakan Python untuk *scripting*, automasi, pemrosesan data, *backend/service*, atau utilitas terpisah—jangan mencampur kode Python ke dalam struktur folder frontend React/Laravel/Vite.
* Pisahkan *entry point/CLI/API*, *core logic*, dan *data/IO*, serta gunakan *virtual environment* (`venv`/sejenis) dan struktur paket yang rapi.

---

## 5. Aturan Anti-Slop (Filter Kualitas & Anti-Generik)

### Dilarang Keras (Slop Patterns)
1. **Desain AI Generik:** Gaya *template* klise yang seragam, gradien/efek visual berlebihan tanpa fungsi, atau *card* berulang yang kosong makna.
2. **Campur Aduk Stack:** Logika bisnis di dalam *view/component*, gaya CSS bertabrakan antar-lapisan, atau mencampur struktur folder lintas *framework*.
3. **Bengkak & Berantakan (*Blot / Monolith*):** Menumpuk ratusan/ribuan baris kode dalam satu file padahal bisa dipecah menjadi *atom/molecule/organism* atau modul kecil.
4. **Perubahan di Luar Cakupan (*Scope Creep*):** Mengubah komponen atau file lain yang tidak diminta saat mengerjakan satu tugas spesifik.
5. **Teks & Data Klise:** Menggunakan teks *placeholder* hampa atau salinan bahasa yang kaku dan tidak kontekstual.
6. **Rusak di Layar Kecil:** *Overflow* horizontal, elemen bertumpuk/terpotong di *mobile*, atau ukuran sentuh yang terlalu kecil.

### Standar Saat Membuat & Mengaudit
* **Kerjakan bertahap:** Susun fondasi/token dan komponen kecil terlebih dahulu sebelum merangkai halaman penuh.
* **Jaga konteks tetap fokus:** Baca dan ubah hanya berkas yang relevan dengan *atom/molecule/organism* atau modul yang sedang dikerjakan.
* **Laporkan hasil secara jelas:** Ringkas komponen/modul yang dibuat atau diubah, stack yang dipakai, dan pola *slop* yang dihindari/diperbaiki.

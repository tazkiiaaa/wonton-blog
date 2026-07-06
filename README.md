# 🌶️ Wonton Chili Oil Landing Page & Blog

Situs web modern, premium, dan interaktif untuk brand kuliner **Wonton Chili Oil**. Proyek ini dirancang menggunakan arsitektur modern berorientasi performa tinggi untuk menyajikan profil digital kedai, menu andalan interaktif, alur pemesanan cepat terintegrasi WhatsApp, serta portal blog dinamis.

---

## 🚀 Fitur Utama & Status Pengembangan

### 🎨 Fase 1: Setup & Design System (Selesai)
*   **Google Fonts Integration:** Menggunakan font premium *Outfit* (Heading) dan *Plus Jakarta Sans* (Body Text).
*   **Tailwind CSS v4 Custom Theme:** Tema warna kustom brand (Chili Crimson, Golden Amber, Obsidian Black, Warm Cream).
*   **Master Layout Blade:** Template dasar yang responsif, teroptimasi SEO, dan terintegrasi dengan bundler Vite.
*   **Dynamic WhatsApp Configuration:** Integrasi nomor WhatsApp melalui file `.env` dan `config/services.php` tanpa hardcode.
*   **Responsive Header & Footer:** Komponen Navbar dengan efek *glassmorphism* dan Footer lengkap dengan info operasional kedai.

### 🥟 Fase 2: Landing Page Frontend (Selesai)
*   **Hero Section:** Tampilan pembuka yang kuat dengan headline persuasif, CTA interaktif, dan visual wonton premium.
*   **Story Section:** Bagian bercerita (*storytelling*) yang mengisahkan resep warisan keluarga, bahan segar berkualitas, dan penjamin mutu.
*   **Menu Showcase:** Grid menu interaktif dengan penyaringan/filter kategori (Basah vs Goreng) menggunakan Alpine.js / Vanilla JS.
*   **Testimonial Slider:** Carousel testimoni pelanggan interaktif dan estetik.
*   **Location & Contact:** Peta interaktif Google Maps iframe dan jam operasional kedai.
*   **WhatsApp Order Generator:** Link pemesanan otomatis terintegrasi langsung dengan pilihan menu pelanggan.

### 🗄️ Fase 3: Database & Backend Blog ✅ (Selesai)
*   **Categories Migration (Task 16):** Migrasi database untuk tabel `categories` dengan kolom `id`, `name`, dan `slug`.
*   **Posts Migration (Task 17):** Migrasi database untuk tabel `posts` dengan kolom `id`, `title`, `slug`, `body`, `image_path`, `category_id`, `status`, `created_at`, dan `updated_at`.
*   **Models & Relations (Task 18):** Eloquent Model `Category` dan `Post` dengan relasi One-to-Many (`hasMany` / `belongsTo`).
*   **Factory & Seeder (Task 19):** `CategoryFactory`, `PostFactory`, `CategorySeeder` (3 kategori default: Promo, Resep, Kisah), dan `PostSeeder` (10 artikel blog dummy).

### 📝 Fase 4: Antarmuka Blog & Konten Dinamis ✅ (Selesai)
*   **BlogController (Task 20):** Controller `BlogController.php` dengan method `index` (daftar post terpaginasi, mendukung pencarian & filter kategori) dan `show` (detail artikel berdasarkan slug, beserta 3 artikel terkait).
*   **Blog Routes (Task 21):** Route `/blog` → `BlogController@index` dan `/blog/{slug}` → `BlogController@show` didaftarkan di `routes/web.php` dengan named routes (`blog.index` & `blog.show`).
*   **Blog Index Page (Task 22):** Halaman daftar blog `resources/views/blog/index.blade.php` dengan layout grid 3 kolom responsif, hero section bergradasi, search bar glassmorphism, filter tab kategori sticky, info bar filter aktif, empty state, card animasi fadeInUp, dan seksi CTA WhatsApp di bagian bawah.
*   **Blog Detail Page (Task 23):** Halaman detail artikel `resources/views/blog/show.blade.php` dengan optimasi tipografi premium (Drop Cap, styling blockquote/pull-quote, jarak baca ideal), progress bar pembacaan dinamis, tombol interaktif (WhatsApp Share, Salin Tautan, dan Back to Top), serta layout artikel terkait dan CTA WhatsApp Order.

### ⚡ Fase 5: Optimasi & Testing Akhir ✅ (Selesai)
*   **Asset Image Compression (Task 24):** Mengompresi seluruh gambar di folder `public/images/` menjadi format `.webp` dengan rasio kompresi tinggi (menghemat ukuran file hingga ~85%), mempercepat loading halaman, serta memperbarui referensi aset gambar di dalam template Blade dan database seeder (`PostSeeder.php`) agar menggunakan format `.webp`.
*   **SEO Meta Tags (Task 25) ✅ (Selesai):** Menambahkan SEO Meta Tags (meta description, keywords, Open Graph untuk pratinjau gambar WhatsApp/Facebook, dan Twitter Cards) secara dinamis ke dalam master layout `app.blade.php` dengan fallback yang andal serta integrasi data dinamis (kategori, gambar post, dan ringkasan isi post) pada halaman detail artikel blog `show.blade.php`.
*   **Feature Tests using Pest PHP (Task 26) ✅ (Selesai):** Menambahkan unit/feature tests di `tests/Feature/LandingPageTest.php` dan `tests/Feature/BlogTest.php` menggunakan Pest PHP untuk menguji fungsionalitas dan memastikan status response route landing page (`/`), blog index (`/blog`), dan detail blog (`/blog/{slug}`) mengembalikan response 200 (OK), serta menguji filter kategori dan fitur pencarian blog.
*   **Laravel Pint Formatting (Task 27) ✅ (Selesai):** Menjalankan Laravel Pint (`vendor/bin/pint --dirty --format agent`) untuk memformat seluruh file PHP demi memelihara standar gaya penulisan kode Laravel dan kerapian repositori.

---

## 🛠️ Tech Stack (Tumpukan Teknologi)

Proyek ini dibangun menggunakan teknologi modern pilihan berikut:
*   **Framework:** PHP 8.2+ & Laravel 12
*   **View Engine:** Laravel Blade Templates (Server-Side Rendering untuk SEO optimal)
*   **Styling:** Tailwind CSS v4.0.0 (Utility-first)
*   **Bundler:** Vite 7.0.7
*   **Database:** SQLite (Pengembangan Lokal)
*   **Testing:** Pest PHP v3 (Testing Framework)
*   **Code Quality:** Laravel Pint (PHP Code Formatter)

---

## 📦 Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal Anda:

1.  **Clone Repositori:**
    ```bash
    git clone <repository-url>
    cd wonton-blog
    ```

2.  **Instalasi Dependensi PHP & JavaScript:**
    ```bash
    composer install
    npm install
    ```

3.  **Konfigurasi Environment:**
    Salin file `.env.example` menjadi `.env`:
    ```bash
    cp .env.example .env
    ```
    Buka file `.env` dan konfigurasikan nomor WhatsApp kedai Anda:
    ```env
    WHATSAPP_NUMBER=628xxxxxxxxx
    ```

4.  **Generate Application Key & Database:**
    ```bash
    php artisan key:generate
    touch database/database.sqlite # Jika menggunakan SQLite
    php artisan migrate --seed
    ```

5.  **Jalankan Server Pengembangan:**
    Jalankan perintah kompilasi aset Vite dan server Laravel secara bersamaan:
    ```bash
    npm run dev
    ```
    Dan di terminal terpisah (atau gunakan concurrently):
    ```bash
    php artisan serve
    ```

---

## 🧪 Pengujian & Kualitas Kode

*   **Menjalankan Unit/Feature Tests (Pest PHP):**
    ```bash
    php artisan test
    ```
*   **Format Kode Otomatis (Laravel Pint):**
    ```bash
    vendor/bin/pint --dirty --format agent
    ```

---

## 📂 Dokumentasi Acuan (Source of Truth)
Untuk memahami aturan kerja, panduan visual, dan spesifikasi projek lebih mendalam, silakan merujuk pada dokumen berikut:
*   **Master Guide (ROOT):** [ROOT.md](file:///d:/kidzz/projects/wonton-blog/ROOT.md)
*   **Workflow Tambah Fitur:** [docs/workflows/add-feature.md](file:///d:/kidzz/projects/wonton-blog/docs/workflows/add-feature.md)
*   **Spesifikasi Produk (PRD):** [docs/prd.md](file:///d:/kidzz/projects/wonton-blog/docs/prd.md)
*   **Roadmap Pengembangan:** [docs/roadmap.md](file:///d:/kidzz/projects/wonton-blog/docs/roadmap.md)
*   **Panduan UI/UX:** [docs/ui_ux_guidelines.md](file:///d:/kidzz/projects/wonton-blog/docs/ui_ux_guidelines.md)
*   **Panduan Aturan & Workflow:** [.rules](file:///d:/kidzz/projects/wonton-blog/.rules)

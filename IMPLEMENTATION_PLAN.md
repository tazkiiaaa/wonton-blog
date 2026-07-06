# Implementation Plan — Wonton Chili Oil Landing Page & Blog

Rencana implementasi ini dirancang untuk membimbing proses pengembangan dari persiapan lokal hingga rilis publik secara terstruktur dan bertahap.

---

## Ringkasan Fase & Estimasi Waktu

| Fase | Fokus Utama | Target Deliverable | Estimasi Durasi |
| :--- | :--- | :--- | :--- |
| **Fase 1** | Setup Lingkungan & Design System | Boilerplate terkonfigurasi dengan CSS & Config Tailwind v4 | 1 Hari |
| **Fase 2** | Frontend & Section Landing Page | Landing page interaktif lengkap & responsif mobile-first | 3 Hari |
| **Fase 3** | Struktur Database & Backend Blog | Migrasi, Model, Factory, & Seeders artikel blog | 2 Hari |
| **Fase 4** | Halaman Blog Dinamis | Blog index & Halaman detail artikel yang SEO-friendly | 2 Hari |
| **Fase 5** | Optimasi & Verifikasi Akhir | Kompresi WebP, SEO Meta Tags, & Pengujian Unit (Pest) | 1 Hari |
| **Fase 6** | Deployment & Peluncuran | Situs web live di internet (Laravel Cloud/VPS) | 1 Hari |

**Total Estimasi Pengerjaan:** 10 Hari Kerja

---

## Rincian Teknis per Fase

### Fase 1: Setup Lingkungan & Design System
*   **Tujuan:** Menyiapkan fondasi styling dan konfigurasi dasar agar semua halaman konsisten.
*   **Langkah Teknis:**
    1.  Memasukkan Google Fonts (*Outfit* & *Plus Jakarta Sans*) ke dalam berkas CSS global.
    2.  Mengonfigurasi custom theme Tailwind CSS v4 di `resources/css/app.css` (warna Chili Crimson, Golden Amber, Obsidian Black, Warm Cream).
    3.  Membuat master layout `resources/views/layouts/app.blade.php` dengan tag meta dasar dan slot `@yield('content')`.
    4.  Mendefinisikan nomor WhatsApp di `.env` dan `config/services.php` agar tidak ada hardcode nomor HP di banyak tempat.

### Fase 2: Frontend & Section Landing Page
*   **Tujuan:** Mengimplementasikan visual yang memukau dan interaktivitas tingkat lanjut untuk menu serta ulasan.
*   **Langkah Teknis:**
    1.  Membangun komponen global `Navbar` (dengan backdrop-blur glassmorphism) dan `Footer` (informasi operasional & medsos).
    2.  Membuat Hero Section dengan layout grid responsif, teks copywriting yang kuat, visual wonton premium, dan tombol CTA.
    3.  Membuat Story Section menceritakan cita rasa wonton chili oil resep warisan.
    4.  Membuat komponen kartu menu (`x-menu-card`) yang reusable dan mendukung hover-animation.
    5.  Membuat Menu Showcase Section dilengkapi filter interaktif menggunakan JavaScript/Alpine.js untuk membedakan kategori (Basah vs Goreng).
    6.  Membuat Testimonial Slider/Carousel interaktif.
    7.  Mengintegrasikan Google Maps iframe di area kontak.

### Fase 3: Struktur Database & Backend Blog
*   **Tujuan:** Membuat basis data relasional untuk konten artikel blog.
*   **Langkah Teknis:**
    1.  Membuat migrasi untuk tabel `categories` (id, name, slug).
    2.  Membuat migrasi untuk tabel `posts` (id, title, slug, body, image_path, category_id, status, created_at, dll.).
    3.  Membuat Model `Category` dan `Post` dengan mendefinisikan relasi `hasMany` dan `belongsTo`.
    4.  Membuat Database Seeder dan Factory untuk menghasilkan data artikel tiruan secara otomatis saat pengembangan.

### Fase 4: Halaman Blog Dinamis
*   **Tujuan:** Menampilkan konten artikel dari database secara dinamis dan ramah SEO.
*   **Langkah Teknis:**
    1.  Membuat `BlogController` untuk memproses data dari database ke Blade view.
    2.  Membuat route `/blog` dan `/blog/{slug}` pada `routes/web.php`.
    3.  Membuat halaman Blog Index (`blog/index.blade.php`) dengan layout grid artikel, search bar, dan filter kategori.
    4.  Membuat halaman Detail Artikel (`blog/show.blade.php`) dengan fokus tipografi premium agar artikel nyaman dibaca.

### Fase 5: Optimasi & Verifikasi Akhir
*   **Tujuan:** Meningkatkan performa kecepatan web, SEO, dan memastikan sistem bebas dari bug.
*   **Langkah Teknis:**
    1.  Konversi semua gambar aset menu dan artikel menjadi format `.webp` untuk kompresi maksimal.
    2.  Menambahkan meta tag Open Graph (OG Tags) agar link pratinjau web saat dibagikan ke WhatsApp/sosial media tampak profesional.
    3.  Menulis unit dan feature testing menggunakan Pest PHP untuk memvalidasi route utama dan relasi database.
    4.  Menjalankan Laravel Pint (`vendor/bin/pint --dirty --format agent`) untuk membersihkan gaya penulisan kode PHP.

### Fase 6: Deployment & Peluncuran
*   **Tujuan:** Meluncurkan website ke server produksi.
*   **Langkah Teknis:**
    1.  Konfigurasi environment `.env` server produksi (memastikan debug mode mati `APP_DEBUG=false`).
    2.  Menjalankan optimasi cache Laravel (`php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`).
    3.  Menyebarkan kode ke server staging/produksi (Laravel Cloud atau VPS).

# Project Roadmap — Wonton Landing Page & Blog

Roadmap ini merinci urutan pengerjaan projek dari awal perencanaan hingga peluncuran (deployment) dan siap digunakan oleh pengguna akhir.

---

## Ringkasan Fase

```mermaid
gantt
    title Estimasi Jadwal Pengembangan Wonton Web
    dateFormat  YYYY-MM-DD
    section Fase 1
    Inisiasi & Desain Dokumen :active, 2026-06-21, 2d
    section Fase 2
    Setup Visual & Config CSS : 2026-06-23, 2d
    section Fase 3
    Frontend Landing Page    : 2026-06-25, 4d
    section Fase 4
    Database & Backend Blog  : 2026-06-29, 4d
    section Fase 5
    Polishing & Deployment    : 2026-07-03, 3d
```

---

## Detail Fase Kerja

### **Fase 1: Inisiasi, Desain, & Perencanaan**
*   **Tujuan:** Menyelaraskan kebutuhan teknis dan konsep desain sebelum mulai menulis kode.
*   **Tugas:**
    *   [x] Penyusunan dokumen inisiasi (PRD, Roadmap, UI/UX Guidelines, Tech Stack).
    *   [x] Inisialisasi Git repository dan struktur folder.
    *   [x] Riset aset gambar/foto wonton premium beresolusi tinggi menggunakan tool generator gambar.
*   **Deliverables:** Dokumen perencanaan lengkap di folder `/docs`.

### **Fase 2: Setup Visual & Konfigurasi Dasar**
*   **Tujuan:** Mempersiapkan sistem desain (design system) dan struktur dasar layout aplikasi.
*   **Tugas:**
    *   [x] Integrasi font Google (e.g., *Outfit* & *Plus Jakarta Sans*) di file CSS/HTML.
    *   [x] Konfigurasi Tailwind CSS v4 untuk skema warna utama (Chili Red, Golden Amber, Cream, Dark Obsidian).
    *   [x] Pembuatan template dasar layout global (`app.blade.php` atau sejenisnya) yang menampung Navbar responsif dan Footer.
*   **Deliverables:** Boilerplate frontend dengan styling global dan warna dasar yang siap digunakan.

### **Fase 3: Pengembangan Landing Page (Frontend)**
*   **Tujuan:** Membangun seluruh tampilan visual landing page yang dinamis dan interaktif.
*   **Tugas:**
    *   [x] **Hero Section:** Integrasi visual wonton premium, teks tajam, glassmorphic header, dan tombol CTA.
    *   [x] **Story Section:** Layout dua kolom dengan gambar wonton segar dan copywriting yang memikat.
    *   [x] **Menu Showcase (Interaktif):** Implementasi tabs/filter menu (Kukus, Goreng, Kuah) menggunakan JavaScript/Alpine.js agar pergantian kategori instan tanpa reload halaman.
    *   [x] **Testimonial Carousel:** Slider ulasan pelanggan dengan animasi transisi yang halus.
    *   [x] **Location & Contact:** Integrasi Google Maps iframe atau link peta, jam buka, dan form kontak/chat cepat WhatsApp.
*   **Deliverables:** Landing page interaktif satu halaman (single-page landing) yang responsif dan mobile-friendly.

### **Fase 4: Database & Pengembangan Backend Blog**
*   **Tujuan:** Membangun fitur manajemen konten (CMS) blog agar artikel dapat dinamis di-update dari database.
*   **Tugas:**
    *   [x] Pembuatan migrasi database untuk tabel kategori (`categories`).
    *   [ ] Pembuatan migrasi database untuk tabel artikel (`posts`) dan tag (`tags`).
    *   [ ] Pembuatan Eloquent Model, Factory untuk testing, dan Seeder untuk data artikel dummy.
    *   [ ] Pembuatan halaman daftar blog (Blog Index) dilengkapi dengan fitur pencarian dan filter kategori.
    *   [ ] Pembuatan halaman detail artikel blog (Blog Show) yang berfokus pada kejelasan membaca teks (readable typography).
    *   [ ] (Opsional) Halaman CRUD admin sederhana untuk memasukkan artikel baru atau integrasi dengan Laravel Nova/Filament.
*   **Deliverables:** Sistem blog dinamis berbasis database Laravel yang siap pakai.

### **Fase 5: Finishing, Optimasi, & Deployment**
*   **Tujuan:** Memastikan performa web maksimal, bebas bug, dan live di internet.
*   **Tugas:**
    *   [ ] Optimasi performa asset (kompresi gambar ke format WebP agar load web di HP instan).
    *   [ ] Audit SEO dasar (pengisian meta title, description, open graph tags untuk link preview WhatsApp/Twitter).
    *   [ ] Pengujian menyeluruh menggunakan Pest PHP (unit & feature testing untuk route dan database).
    *   [ ] Deployment aplikasi ke platform hosting (Laravel Cloud, VPS, atau sejenisnya).
*   **Deliverables:** Web Wonton Spot live dengan performa cepat, SEO-friendly, dan fungsional di semua ukuran layar.

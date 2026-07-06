# Task List — Wonton Chili Oil Landing Page & Blog

Gunakan checklist ini untuk melacak progres pengerjaan task demi task. Pastikan menandai task yang selesai dengan tanda `[x]` sebelum lanjut ke task berikutnya.

---

## Fase 1: Setup Lingkungan & Design System
- [ ] **Task 01:** Daftarkan Google Fonts (*Outfit* & *Plus Jakarta Sans*) di file CSS global (`resources/css/app.css`).
- [x] **Task 02:** Konfigurasikan warna custom brand (Chili Crimson, Golden Amber, Obsidian Black, Warm Cream) menggunakan Tailwind CSS v4 di `resources/css/app.css`.
- [x] **Task 03:** Buat template master layout Blade `resources/views/layouts/app.blade.php` lengkap dengan tag HTML dasar, viewport responsive, dan stylesheet compile.
- [x] **Task 04:** Tambahkan variabel environment `.env` untuk nomor WhatsApp (e.g., `WHATSAPP_NUMBER=628xxxxxxxxx`) dan daftarkan di berkas konfigurasi `config/services.php` agar dapat dipanggil secara dinamis.
- [x] **Task 05:** Buat komponen Blade Navbar responsif (`resources/views/components/navbar.blade.php`) dengan navigasi mobile burger dan efek blur transparan (*glassmorphism*).
- [x] **Task 06:** Buat komponen Blade Footer (`resources/views/components/footer.blade.php`) yang merangkum jam operasional, tautan media sosial, alamat kedai, dan copyright.

## Fase 2: Pengembangan Landing Page (Frontend)
- [x] **Task 07:** Buat view utama `resources/views/landing.blade.php` yang mewarisi master layout `app.blade.php`.
- [x] **Task 08:** Tambahkan Hero Section di `landing.blade.php` lengkap dengan headline visual yang kuat, teks pemikat rasa, tombol CTA utama ke WhatsApp, dan ruang gambar wonton premium.
- [x] **Task 09:** Tambahkan Story Section menceritakan kisah resep warisan keluarga "Wonton Chili Oil", bahan-bahan premium yang segar, serta proses pembuatan higienis.
- [x] **Task 10:** Buat komponen Blade kartu menu `resources/views/components/menu-card.blade.php` yang menerima parameter nama menu, harga, tingkat kepedasan, gambar, dan deskripsi rasa dengan transisi hover yang halus.
- [x] **Task 11:** Tambahkan Menu Showcase Section di `landing.blade.php` menggunakan layout grid responsif dan Alpine.js / Vanilla JS untuk menyaring/filter menu berdasarkan kategori (Basah vs Goreng).
- [x] **Task 12:** Siapkan data menu tiruan (dummy array/object) di controller untuk disuplai ke dalam Menu Showcase.
- [x] **Task 13:** Tambahkan Testimonial Section berupa slider/carousel testimoni pelanggan dengan ulasan interaktif yang estetik.
- [x] **Task 14:** Tambahkan Location & Contact Section berisi peta interaktif (Google Maps iframe) dan jam operasional.
- [x] **Task 15:** Buat WhatsApp Order Generator link yang secara otomatis mendeteksi menu pilihan pelanggan dan memicu direct chat dengan pesan template terstruktur (e.g., *"Halo Wonton Chili Oil, saya ingin memesan..."*).

## Fase 3: Database & Backend Blog
- [x] **Task 16:** Buat file migrasi database untuk tabel `categories` (kolom: `id`, `name`, `slug`).
- [x] **Task 17:** Buat file migrasi database untuk tabel `posts` (kolom: `id`, `title`, `slug`, `body`, `image_path`, `category_id`, `status`, `created_at`, `updated_at`).
- [x] **Task 18:** Buat Model PHP `Category.php` dan `Post.php` serta definisikan relasi satu-ke-banyak (One-to-Many) di antara keduanya.
- [x] **Task 19:** Buat file Factory dan Seeder database untuk mengisi kategori default (e.g., Promo, Resep, Kisah) dan 10 artikel blog dummy.

## Fase 4: Antarmuka Blog & Konten Dinamis
- [x] **Task 20:** Buat controller `BlogController.php` dengan fungsi `index` (mengambil semua post dengan paginasi) dan `show` (mengambil artikel berdasarkan slug).
- [x] **Task 21:** Daftarkan route `/blog` dan `/blog/{slug}` di berkas `routes/web.php` dan arahkan ke controller terkait.
- [x] **Task 22:** Buat halaman daftar blog `resources/views/blog/index.blade.php` menggunakan layout grid, lengkap dengan kolom pencarian (search bar) dan filter kategori artikel.
- [x] **Task 23:** Buat halaman detail artikel `resources/views/blog/show.blade.php` dengan optimasi typografi premium agar pembaca merasa betah membaca artikel panjang.

## Fase 5: Optimasi & Testing Akhir
- [x] **Task 24:** Kompres seluruh gambar aset wonton di folder `public/images/` menjadi format `.webp` untuk meminimalkan beban loading halaman.
- [x] **Task 25:** Tambahkan SEO Meta Tags (meta description, keyword, Open Graph tags untuk image preview WhatsApp/Facebook) di dalam tag `<head>` berkas `app.blade.php`.
- [x] **Task 26:** Buat unit/feature test menggunakan Pest PHP (`tests/Feature/LandingPageTest.php` & `tests/Feature/BlogTest.php`) untuk memastikan status response route landing page dan blog bernilai 200 (OK).
- [x] **Task 27:** Jalankan Laravel Pint (`vendor/bin/pint --dirty --format agent`) ke seluruh file PHP untuk memformat struktur kode agar sesuai standar kebersihan Laravel.

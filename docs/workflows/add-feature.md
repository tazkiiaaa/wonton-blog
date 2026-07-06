# Workflow Penambahan Fitur Baru (Add Feature Workflow)

Dokumen ini mendefinisikan alur kerja standar (workflow) yang wajib diikuti ketika menambahkan fitur baru pada proyek **Wonton Landing Page & Blog**. Workflow ini dirancang untuk memastikan keselarasan dengan spesifikasi bisnis, panduan desain, standar teknologi, dan pengujian kualitas kode.

---

## 📋 Alur Kerja 5 Tahap (5-Step Feature Workflow)

```mermaid
graph TD
    A[Tahap 1: Analisis & Perencanaan] --> B[Tahap 2: Keselarasan UI/UX]
    B --> C[Tahap 3: Implementasi Teknis]
    C --> D[Tahap 4: Verifikasi & Jaminan Kualitas]
    D --> E[Tahap 5: Dokumentasi & Update Progres]
```

### 1. Tahap 1: Analisis & Perencanaan (Research & Analysis)
Sebelum mulai menulis kode, lakukan riset dan pemetaan kebutuhan fitur terlebih dahulu:
*   **Pahami Spesifikasi Bisnis:** Rujuk ke [PRD (docs/prd.md)](file:///d:/kidzz/projects/wonton-blog/docs/prd.md) untuk memahami tujuan bisnis dari fitur tersebut, target penggunanya, dan fungsi-fungsi kunci yang harus ada.
*   **Periksa Alur Kerja Projek:** Rujuk ke [Roadmap (docs/roadmap.md)](file:///d:/kidzz/projects/wonton-blog/docs/roadmap.md) untuk mengetahui di fase mana fitur ini idealnya diimplementasikan.
*   **Definisikan Tugas:** Buka berkas [TASKS.md](file:///d:/kidzz/projects/wonton-blog/TASKS.md) dan daftarkan langkah-langkah kerja terperinci yang diperlukan sebagai sub-task baru dengan nomor urut yang sesuai jika belum terdaftar.

### 2. Tahap 2: Keselarasan UI/UX (UI/UX Alignment)
Semua perubahan visual atau penambahan komponen antarmuka pengguna wajib mengikuti identitas brand:
*   **Gunakan Palet Warna Resmi:** Rujuk ke [UI/UX Guidelines (docs/ui_ux_guidelines.md)](file:///d:/kidzz/projects/wonton-blog/docs/ui_ux_guidelines.md). Pastikan hanya menggunakan kode Hex berikut untuk konsistensi visual:
    *   **Primary Accent:** Chili Crimson (`#C62828`) untuk tombol utama, teks aktif, dan heading penting.
    *   **Secondary Accent:** Golden Amber (`#FFB300`) untuk badge promo, highlight menu, atau variasi tombol sekunder.
    *   **Dark Background:** Obsidian Black (`#121212`) untuk transisi section gelap dan mode gelap premium.
    *   **Light Background:** Warm Cream (`#FAF6EE`) sebagai warna dasar halaman atau artikel blog.
    *   **Text Color:** Charcoal Grey (`#2D2D2D`) untuk keterbacaan teks paragraf utama.
*   **Penerapan Tipografi:**
    *   Gunakan font **Outfit** untuk seluruh Heading (H1, H2, H3) dengan ketebalan Bold (700) atau Extra Bold (800) untuk memberikan dampak visual yang oriental premium.
    *   Gunakan font **Plus Jakarta Sans** atau **Inter** untuk teks body (paragraf) dengan ketebalan Regular (400) atau Medium (500) agar nyaman dibaca di layar smartphone.
*   **Gaya Desain & Efek:**
    *   Terapkan efek **Glassmorphism** (`backdrop-filter: blur(12px)` dengan border putih tipis semi-transparan) pada komponen melayang seperti navbar, kartu menu, atau popup modal.
    *   Wajib menyertakan **Micro-Animations & Transitions** (`transition: all 0.3s ease-in-out`) pada semua tombol, tautan, dan elemen interaktif lainnya ketika di-hover (misal, sedikit bergeser ke atas `translate-y-[-4px]` pada kartu menu).
*   **Copywriting (Tone of Voice):**
    *   Teks yang ditulis harus ramah (Warm), bernuansa kuliner menggugah selera (Appetizing), serta ceria & dinamis (Playful).

### 3. Tahap 3: Implementasi Teknis (Tech Stack & Coding Standards)
Gunakan tumpukan teknologi resmi proyek sesuai dengan penjelasan di [Tech Stack (docs/tech_stack.md)](file:///d:/kidzz/projects/wonton-blog/docs/tech_stack.md):
*   **Lakukan Hal Sesuai Standar Laravel (Laravel Way):**
    *   Gunakan perintah Artisan untuk membuat file baru: `php artisan make:model`, `php artisan make:migration`, `php artisan make:controller`, `php artisan make:component`, dll.
    *   Sertakan opsi `--no-interaction` ketika menjalankan perintah di environment terotomatisasi.
*   **Database & Eloquent Models:**
    *   Gunakan format `snake_case` bentuk jamak untuk penamaan file migrasi tabel database (e.g. `create_reviews_table.php`).
    *   Gunakan format `PascalCase` bentuk tunggal untuk penamaan Eloquent Model (e.g. `Review.php`).
    *   Definisikan relasi database secara eksplisit menggunakan method Eloquent (e.g., `belongsTo`, `hasMany`).
    *   Selalu sertakan **Database Factory** dan **Seeder** untuk menyuplai data uji coba (dummy data).
*   **Routing & Controller:**
    *   Gunakan named routes di `routes/web.php` dan panggil menggunakan fungsi `route('nama.route')` di views.
    *   Terapkan type-hinting pada parameter method dan deklarasikan tipe data kembalian (explicit return types) untuk menjaga kualitas kode (e.g., `public function show(string $slug): View`).
*   **Frontend Blade & Tailwind CSS v4:**
    *   Tulis tampilan layout dan komponen menggunakan Laravel Blade engine.
    *   Gunakan class utilitas bawaan dari **Tailwind CSS v4**. Hindari menulis inline CSS kustom (`style="..."`) kecuali untuk nilai dinamis yang dihitung oleh JavaScript/backend.
    *   Jika ada komponen UI yang digunakan berulang (seperti tombol kustom atau kartu produk), buatlah file Blade Component baru di folder `resources/views/components/`.
    *   **WhatsApp Integration:** Dilarang keras menulis nomor WhatsApp secara statis di view Blade. Gunakan konfigurasi dinamis `config('services.whatsapp.number')` yang bersumber dari `.env`.
    *   **Optimalisasi Gambar:** Konversi semua aset foto menu/gambar artikel baru menjadi format `.webp` dan simpan di folder `public/images/` sebelum dirujuk dalam kode. Pastikan memakai tag `loading="lazy"` demi efisiensi loading web mobile.

### 4. Tahap 4: Verifikasi & Jaminan Kualitas (QA & Quality Gate)
Sebelum menyatakan fitur selesai, ikuti langkah-langkah verifikasi berikut sesuai dengan [.rules](file:///d:/kidzz/projects/wonton-blog/.rules):
*   **Pengujian Tampilan Responsif (Mobile-First):**
    *   Uji rendering halaman pada 3 ukuran utama: Mobile (375px+), Tablet (768px+), dan Desktop (1200px+). Pastikan layout tidak pecah dan bebas dari scrollbar horizontal yang tidak diinginkan.
*   **Pengujian Fungsionalitas Otomatis (Automated Testing):**
    *   Tulis file feature test menggunakan **Pest PHP** di folder `tests/Feature/` (e.g. `tests/Feature/ReviewsTest.php`) untuk memvalidasi alur logic baru dan status respons route (wajib status 200 OK).
    *   Jalankan seluruh test suite menggunakan command:
        ```powershell
        php artisan test
        ```
        Pastikan semua test menunjukkan status `PASS`.
*   **Merapikan Format Kode (PHP Linting):**
    *   Jalankan Laravel Pint untuk memformat kode PHP agar seragam dengan standar tim:
        ```powershell
        vendor/bin/pint --dirty --format agent
        ```
*   **Pemeriksaan Konsol Browser:**
    *   Pastikan tidak ada log error berwarna merah (error JS, asset 404, atau mixed-content) pada tab Console Developer Tools browser.

### 5. Tahap 5: Dokumentasi & Update Progres**
*   **Tandai Progres:** Buka berkas [TASKS.md](file:///d:/kidzz/projects/wonton-blog/TASKS.md) dan ganti tanda kurung tugas yang selesai dari `[ ]` menjadi `[x]`.
*   **Perbarui Rencana:** Jika ada perubahan cakupan kerja atau penyesuaian detail teknis, perbarui berkas [IMPLEMENTATION_PLAN.md](file:///d:/kidzz/projects/wonton-blog/IMPLEMENTATION_PLAN.md).
*   **Laporkan kepada Pengguna:** Berikan ringkasan fungsionalitas baru yang telah berhasil diimplementasikan beserta bukti pengujian (seperti screenshot/log status test yang berhasil) kepada user.

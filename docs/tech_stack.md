# Tech Stack — Wonton Landing Page & Blog

Dokumen ini merinci tumpukan teknologi (tech stack) yang digunakan untuk membangun situs Wonton Spot, beserta alasan pemilihannya.

---

## 1. Core Stack (Backend & Framework)

*   **PHP 8.2+ & Laravel 12 (Framework Utama)**
    *   *Alasan:* Laravel 12 menawarkan performa backend yang cepat, sistem routing yang sangat kuat untuk landing page dan blog, serta ORM Eloquent yang memudahkan manipulasi data artikel blog tanpa perlu menulis query SQL manual yang rumit. Selain itu, Laravel memiliki ekosistem yang matang untuk pengembangan jangka panjang.
*   **Laravel Blade Template (View Engine)**
    *   *Alasan:* Blade sangat efisien untuk merender halaman HTML di sisi server (Server-Side Rendering / SSR) secara cepat. Ini sangat menguntungkan untuk SEO landing page dan blog karena mesin pencari (Googlebot, dll.) dapat langsung membaca konten HTML mentah yang sudah terisi data.

---

## 2. Frontend & Styling Stack

*   **Tailwind CSS v4.0.0 (Utility-First CSS)**
    *   *Alasan:* Tailwind CSS v4 terintegrasi langsung dengan Vite menggunakan `@tailwindcss/vite` untuk waktu kompilasi yang instan. Tailwind memudahkan pembuatan desain kustom yang dinamis, responsif, dan premium (seperti efek glassmorphism, flexbox, dan grid layout) langsung di dalam file HTML/Blade tanpa menulis ribuan baris CSS manual.
*   **Vite 7.0.7 (Build Tool & Asset Bundling)**
    *   *Alasan:* Menyediakan fitur Hot Module Replacement (HMR) super cepat selama pengembangan lokal dan melakukan kompilasi, minifikasi, serta optimasi aset (CSS & JS) secara otomatis saat masuk ke mode produksi.
*   **JavaScript (ES6+) & Alpine.js (Opsional untuk Interaktivitas Ringan)**
    *   *Alasan:* Untuk interaktivitas sederhana seperti toggle menu navigasi mobile, filter kategori menu makanan secara instan, dan carousel testimoni, vanilla JavaScript atau pustaka mini seperti Alpine.js jauh lebih ringan daripada menggunakan framework SPA besar (seperti React/Next.js) yang membutuhkan ukuran bundel JS sangat besar.

---

## 3. Database & Storage

*   **SQLite (Pengembangan Lokal)**
    *   *Alasan:* Sangat praktis untuk pengembangan lokal karena tidak memerlukan instalasi database server terpisah. Seluruh data disimpan dalam satu file database lokal yang ringan.
*   **MySQL / PostgreSQL (Produksi / Production)**
    *   *Alasan:* Database relasional standar industri yang stabil, aman, dan didukung penuh oleh Laravel Eloquent untuk menyimpan data artikel blog, kategori, tag, serta pesan dari form kontak secara andal.

---

## 4. Testing & Quality Assurance

*   **Pest PHP v3 (Testing Framework)**
    *   *Alasan:* Menyediakan syntax testing yang indah, ringkas, dan sangat mudah dibaca untuk menguji fungsionalitas route web, relasi database blog, serta validasi form kontak.
*   **Laravel Pint (PHP Code Formatter)**
    *   *Alasan:* Memastikan seluruh kode PHP bersih, rapi, dan mengikuti standar gaya penulisan Laravel (PSR-12 / Laravel style guide) secara otomatis sebelum kode dikirim ke repositori git.

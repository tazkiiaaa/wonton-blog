# 🌶️ Wonton Chili Oil Web Project — Master Guide (ROOT)

> [!NOTE]
> **Status Proyek Terkini:** **Selesai (Fase 1 - 5 Terpenuhi)** 🎉 (Seluruh task dari Fase 1 hingga Fase 5 telah selesai dikerjakan, termasuk pemformatan kode menggunakan Laravel Pint standar Laravel).

Selamat datang di repositori projek **Wonton Chili Oil Landing Page & Blog**. File ini berfungsi sebagai panduan utama (Master Guide) dan ringkasan seluruh aturan kerja projek. **Harap selalu lampirkan atau tunjukkan file ini kepada AI asisten coding sebelum memulai pengerjaan task apa pun.**

---

## 📂 Struktur Dokumen Acuan

Gunakan dokumen-dokumen di bawah ini sebagai sumber kebenaran (Source of Truth) untuk referensi detail:
*   **Panduan Aturan & Workflow:** [.rules](file:///d:/kidzz/projects/wonton-blog/.rules) — Aturan penamaan file, standardisasi kode, larangan utama (anti-patterns), dan alur kerja validasi sebelum selesai.
*   **Workflow Tambah Fitur:** [docs/workflows/add-feature.md](file:///d:/kidzz/projects/wonton-blog/docs/workflows/add-feature.md) — Langkah-langkah standar untuk menambah fitur baru dari analisis, UI/UX, teknis, QA, hingga dokumentasi.
*   **Spesifikasi Projek (PRD):** [docs/prd.md](file:///d:/kidzz/projects/wonton-blog/docs/prd.md) — Penjelasan produk, target pengguna, fitur utama, dan spesifikasi fungsional.
*   **Roadmap Pengembangan:** [docs/roadmap.md](file:///d:/kidzz/projects/wonton-blog/docs/roadmap.md) — Linimasa pengerjaan dan pembagian fase rilis.
*   **Panduan Desain (UI/UX):** [docs/ui_ux_guidelines.md](file:///d:/kidzz/projects/wonton-blog/docs/ui_ux_guidelines.md) — Palet warna hex, font tipografi, karakter suara tulisan (*tone of voice*), dan interaktivitas visual (*glassmorphism*).
*   **Pilihan Teknologi (Tech Stack):** [docs/tech_stack.md](file:///d:/kidzz/projects/wonton-blog/docs/tech_stack.md) — Penjelasan detail framework (Laravel 12, Tailwind CSS v4, Vite 7, Pest 3, SQLite).
*   **Rencana Implementasi:** [IMPLEMENTATION_PLAN.md](file:///d:/kidzz/projects/wonton-blog/IMPLEMENTATION_PLAN.md) — Estimasi durasi pengerjaan teknis per fase.
*   **Daftar Tugas (Tasks Checklist):** [TASKS.md](file:///d:/kidzz/projects/wonton-blog/TASKS.md) — Daftar tugas atomic terperinci yang diberi nomor urut untuk dipantau progresnya.
*   **Ringkasan Repositori & Instalasi:** [README.md](file:///d:/kidzz/projects/wonton-blog/README.md) — Panduan instalasi lokal, dependensi, dan rangkuman status pengerjaan fitur.

---

## 🎯 Cara Kerja AI di Projek Ini (Panduan Eksekusi AI)

Setiap kali Anda (AI Coding Assistant) menerima tugas baru dalam proyek ini, ikuti alur berpikir berikut:

### 1. Sebelum Menulis Kode (Research & Context)
1.  **Pahami Tugas:** Baca deskripsi tugas yang diberikan user dan temukan nomor tugas yang cocok di berkas [TASKS.md](file:///d:/kidzz/projects/wonton-blog/TASKS.md).
2.  **Periksa Desain:** Rujuk ke [docs/ui_ux_guidelines.md](file:///d:/kidzz/projects/wonton-blog/docs/ui_ux_guidelines.md) untuk memastikan elemen frontend menggunakan warna, font, dan transisi hover yang benar sesuai brand Wonton Chili Oil.
3.  **Hindari Redudansi:** Periksa file yang ada sebelum membuat file baru. Jangan membuat file boilerplate duplikat.

### 2. Aturan Menulis Kode (Coding & Anti-Patterns)
*   **WhatsApp Dynamic:** Jangan pernah menaruh nomor WhatsApp statis langsung di view Blade. Ambil nilainya melalui konfigurasi Laravel: `config('services.whatsapp.number')`.
*   **Tailwind v4 Utility:** Gunakan class utilitas Tailwind CSS v4. Hindari membuat inline style CSS kustom. Jika ada komponen berulang, buatkan komponen Blade baru di folder `resources/views/components/`.
*   **Optimalisasi Aset:** Semua gambar harus dikonversi terlebih dahulu ke ekstensi `.webp` sebelum direferensikan dalam kode.
*   **Format Standard:** Setelah Anda mengubah atau membuat file PHP baru, Anda **wajib** menjalankan formatter Laravel Pint dengan perintah:
    ```powershell
    vendor/bin/pint --dirty --format agent
    ```

### 3. Sebelum Menyelesaikan Tugas (Verification Checklist)
*   **Responsivitas:** Uji layout pada ukuran layar Mobile, Tablet, dan Desktop. Pastikan tidak ada komponen bertumpuk atau terjadi scrollbar horizontal di luar keinginan.
*   **Bebas Error:** Pastikan tidak ada error sintaksis PHP, error JavaScript di konsol browser, atau aset 404 yang gagal dimuat.
*   **Uji Otomatis:** Jika ada logika backend/database baru, jalankan test suite menggunakan Pest PHP:
    ```powershell
    php artisan test
    ```
*   **Pembaruan Checklist:** Tandai tugas yang selesai dengan mengubah `[ ]` menjadi `[x]` pada berkas [TASKS.md](file:///d:/kidzz/projects/wonton-blog/TASKS.md). Laporkan tugas mana saja yang telah berhasil Anda selesaikan kepada pengguna.

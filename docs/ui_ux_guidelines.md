# UI/UX Guidelines — Wonton Brand

Panduan ini bertujuan untuk memastikan konsistensi visual, estetika premium, dan pengalaman pengguna yang menggugah selera di seluruh halaman web Wonton Chili Oil.

---

## 1. Palet Warna (Color Palette)
Warna yang dipilih mencerminkan kehangatan, cita rasa pedas gurih yang menggugah selera, serta kesan modern oriental yang mewah.

| Peran Warna | Nama Warna | Kode Hex | Representasi & Fungsi |
| :--- | :--- | :--- | :--- |
| **Primary (🌶️)** | Chili Crimson | `#C62828` | Melambangkan rasa pedas khas chili oil, kehangatan hidangan, dan energi brand. Digunakan untuk elemen penarik perhatian utama (primary buttons, active states, accent headings). |
| **Secondary (🥟)** | Golden Amber | `#FFB300` | Melambangkan wonton goreng keemasan, kerenyahan, dan rasa gurih. Digunakan untuk highlight, badge promo, dan variasi tombol sekunder. |
| **Background Dark** | Obsidian Black | `#121212` | Warna gelap premium untuk mode gelap (dark mode) atau section transisi agar kontras foto wonton terlihat menyala. |
| **Background Light** | Warm Cream | `#FAF6EE` | Warna putih krem hangat tradisional yang nyaman di mata untuk background teks artikel blog panjang. |
| **Neutral Texts** | Charcoal Grey | `#2D2D2D` | Warna abu-abu gelap untuk keterbacaan teks utama yang ramah mata tanpa terlalu kontras tajam. |

---

## 2. Tipografi (Typography)
Tipografi yang digunakan menggabungkan karakter modern sans-serif untuk keterbacaan tinggi dengan karakter headings yang memiliki struktur tegas dan elegan.

*   **Font Heading (H1, H2, H3): `Outfit` atau `Playfair Display`**
    *   *Karakter:* Tebal, modern, geometris namun berkelas (atau serif bergaya oriental modern).
    *   *Penggunaan:* Judul hero section, nama menu, judul artikel blog.
    *   *Style:* Bold (700) atau Extra Bold (800) untuk memberikan dampak visual yang kuat.
*   **Font Body Text: `Plus Jakarta Sans` atau `Inter`**
    *   *Karakter:* Bersih, spasi proporsional, sangat nyaman dibaca pada layar mobile.
    *   *Penggunaan:* Teks paragraf, deskripsi menu, isi artikel blog, detail kontak.
    *   *Style:* Regular (400) dan Medium (500).

---

## 3. Tone of Voice (Karakter Tulisan)
Copywriting dalam website ini harus merefleksikan kepribadian brand yang ramah, bersemangat, dan penuh gairah kuliner.
*   **Warm & Welcoming (Hangat & Menyambut):** Menggunakan sapaan yang ramah bagaikan menjamu tamu langsung di kedai.
    *   *Contoh:* *"Dari dapur kami ke meja Anda, dibuat segar setiap hari dengan resep warisan keluarga."*
*   **Appetizing & Sensory-Rich (Menggugah Selera):** Menggunakan kata sifat yang mendeskripsikan tekstur dan rasa secara eksplisit.
    *   *Contoh:* *"Sensasi kulit wonton yang lembut berpadu dengan gurihnya kaldu premium dan pedasnya chili oil buatan rumah yang membakar lidah secara pas."*
*   **Playful & Energetic (Ceria & Dinamis):** Menggunakan kalimat ajakan interaktif untuk menarik audiens muda.
    *   *Contoh:* *"Siap untuk petualangan rasa? Pilih wonton favoritmu sekarang!"*

---

## 4. Gaya Desain & Interaksi (Design & Interactions)
Website ini harus terlihat premium dan hidup (dynamic design). Beberapa aturan desain yang harus diikuti:

*   **Glassmorphism Effects:**
    *   Gunakan card transparan dengan properti `backdrop-filter: blur(12px)` dan border tipis berwarna putih semi-transparan untuk menampilkan menu di atas background gradasi/foto yang samar.
*   **Micro-Animations & Transitions:**
    *   Semua elemen interaktif (tombol, tautan, kartu menu) wajib memiliki transisi halus ketika di-hover (`transition: all 0.3s ease-in-out`).
    *   Hover state pada menu card: Sedikit bergeser ke atas (`transform: translateY(-4px)`) dengan tambahan bayangan lembut (`box-shadow`).
*   **Vibrant Food Photography:**
    *   Visual adalah kunci. Semua foto wonton harus beresolusi tinggi, memiliki pencahayaan hangat, dan fokus yang tajam pada detail makanan.
    *   Gunakan efek *Lazy Loading* agar pemuatan gambar tidak menghambat kecepatan load halaman.
*   **Contrast & Spacing:**
    *   Berikan *white space* (ruang kosong) yang cukup di antara setiap section agar konten tidak terasa sesak dan navigasi terasa lega (breatheable layout).

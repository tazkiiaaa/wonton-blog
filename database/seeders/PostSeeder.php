<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promo  = Category::where('slug', 'promo')->first();
        $resep  = Category::where('slug', 'resep')->first();
        $kisah  = Category::where('slug', 'kisah')->first();

        $posts = [
            [
                'title'       => 'Promo Spesial Akhir Pekan: Buy 2 Get 1 Wonton Chili Oil',
                'slug'        => 'promo-spesial-akhir-pekan-buy-2-get-1-wonton-chili-oil',
                'body'        => 'Kabar gembira untuk para pecinta Wonton Chili Oil! Dapatkan penawaran eksklusif setiap akhir pekan. Beli 2 porsi Wonton Chili Oil favorit kamu, dan dapatkan 1 porsi gratis. Promo ini berlaku setiap Sabtu dan Minggu mulai pukul 10.00 hingga 20.00 WIB. Jangan lewatkan kesempatan emas ini untuk menikmati cita rasa premium wonton dengan harga yang lebih hemat bersama keluarga dan sahabat.',
                'image_path'  => 'images/hero_wonton_chili.webp',
                'category_id' => $promo?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Diskon 20% untuk Pemesanan Pertama via WhatsApp',
                'slug'        => 'diskon-20-persen-pemesanan-pertama-via-whatsapp',
                'body'        => 'Pesan Wonton Chili Oil untuk pertama kalinya melalui WhatsApp dan nikmati diskon 20% langsung di tagihanmu! Cukup kirimkan pesan ke nomor kami dan sebutkan kode promo WONTONBARU. Promo ini berlaku untuk semua menu pilihan, baik Wonton Basah maupun Wonton Goreng. Segera manfaatkan sebelum kuota promo habis!',
                'image_path'  => 'images/menu-rebus.webp',
                'category_id' => $promo?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Cara Membuat Chili Oil Rumahan yang Autentik',
                'slug'        => 'cara-membuat-chili-oil-rumahan-yang-autentik',
                'body'        => 'Chili oil adalah jiwa dari setiap sajian Wonton Chili Oil kami. Kali ini kami berbagi resep rahasia membuat chili oil rumahan yang kaya rasa dan aroma. Bahan utama yang dibutuhkan adalah cabai kering berkualitas, bawang putih, minyak wijen, dan rempah pilihan seperti kayu manis dan kapulaga. Panaskan minyak hingga mencapai suhu ideal, lalu tuangkan perlahan ke atas campuran bumbu. Hasilnya adalah chili oil yang harum, pedas seimbang, dan siap memanjakan lidah.',
                'image_path'  => 'images/story_ingredients.webp',
                'category_id' => $resep?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Resep Kulit Wonton Lembut Ala Restoran',
                'slug'        => 'resep-kulit-wonton-lembut-ala-restoran',
                'body'        => 'Kulit wonton yang sempurna adalah fondasi dari hidangan yang memukau. Gunakan tepung terigu protein tinggi dan campurkan dengan telur serta sedikit garam. Uleni adonan hingga elastis dan istirahatkan selama 30 menit agar gluten rileks. Giling tipis menggunakan rolling pin atau mesin pasta hingga transparan. Rahasia kelembutan terletak pada proses pengistirahatan adonan yang cukup dan ketebalan yang konsisten.',
                'image_path'  => 'images/menu-rebus.webp',
                'category_id' => $resep?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Variasi Isian Wonton Premium: Dari Udang hingga Jamur',
                'slug'        => 'variasi-isian-wonton-premium-udang-hingga-jamur',
                'body'        => 'Isian wonton tidak harus selalu daging babi atau ayam. Di Wonton Chili Oil, kami bereksperimen dengan berbagai isian premium. Udang segar cincang dengan sedikit jahe memberikan rasa manis alami yang menyegarkan. Jamur shiitake dan truffle oil menghadirkan cita rasa umami yang sophisticated. Setiap gigitan menjadi pengalaman kuliner yang tak terlupakan.',
                'image_path'  => 'images/story_ingredients.webp',
                'category_id' => $resep?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Kisah di Balik Resep Warisan Wonton Chili Oil',
                'slug'        => 'kisah-di-balik-resep-warisan-wonton-chili-oil',
                'body'        => 'Setiap mangkuk Wonton Chili Oil menyimpan cerita panjang. Resep ini pertama kali diracik oleh nenek kami lebih dari empat puluh tahun lalu di sebuah dapur kecil di sudut kota. Perpaduan antara teknik memasak tradisional dan bahan-bahan segar pilihan telah membentuk cita rasa unik yang tidak mudah ditiru. Hari ini, kami membawa warisan tersebut ke meja makan Anda dengan penuh kebanggaan dan cinta.',
                'image_path'  => 'images/hero_wonton_chili.webp',
                'category_id' => $kisah?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Perjalanan Kami: Dari Dapur Rumah ke Kedai Impian',
                'slug'        => 'perjalanan-kami-dari-dapur-rumah-ke-kedai-impian',
                'body'        => 'Membangun sebuah kedai kuliner bukan hanya tentang memasak yang enak. Ini adalah perjalanan panjang tentang keteguhan hati, ribuan percobaan resep, dan kepercayaan dari pelanggan setia kami. Kami memulai dengan berjualan dari rumah ke rumah, mengantarkan setiap pesanan dengan sepeda motor tua kami. Kini, setiap senyum kepuasan pelanggan menjadi bahan bakar semangat kami untuk terus berinovasi.',
                'image_path'  => 'images/story_ingredients.webp',
                'category_id' => $kisah?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Kenapa Kami Hanya Menggunakan Bahan Tanpa Pengawet',
                'slug'        => 'kenapa-kami-hanya-gunakan-bahan-tanpa-pengawet',
                'body'        => 'Di Wonton Chili Oil, komitmen terhadap kualitas bukan sekadar slogan. Kami secara aktif memilih supplier bahan baku yang menjamin kesegaran produk setiap harinya. Tidak ada MSG berlebih, tidak ada pengawet buatan. Pilihan ini memang membuat proses produksi lebih menantang, namun hasilnya adalah hidangan yang lebih sehat dan cita rasa yang jujur. Kesehatan pelanggan kami adalah prioritas utama.',
                'image_path'  => 'images/menu-goreng.webp',
                'category_id' => $kisah?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Menu Baru: Wonton Goreng Crispy dengan Saus Kacang',
                'slug'        => 'menu-baru-wonton-goreng-crispy-saus-kacang',
                'body'        => 'Memperkenalkan anggota baru di keluarga Wonton Chili Oil! Wonton Goreng Crispy hadir dengan balutan tepung panko yang memberikan tekstur renyah di setiap gigitan. Disajikan bersama saus kacang creamy buatan sendiri yang gurih dan sedikit manis, menu ini cocok sebagai camilan sore atau lauk pendamping makan siang. Segera coba dan bagikan pengalamanmu!',
                'image_path'  => 'images/menu-goreng.webp',
                'category_id' => $promo?->id,
                'status'      => 'published',
            ],
            [
                'title'       => 'Tips Menikmati Wonton Chili Oil: Panduan untuk Pemula',
                'slug'        => 'tips-menikmati-wonton-chili-oil-panduan-pemula',
                'body'        => 'Belum pernah mencoba Wonton Chili Oil sebelumnya? Jangan khawatir! Panduan singkat ini akan membantu Anda mendapatkan pengalaman terbaik. Pertama, aduk rata semua komponen sebelum memakan agar chili oil melapisi setiap wonton secara merata. Kedua, mulailah dengan tingkat kepedasan rendah terlebih dahulu. Ketiga, nikmati bersama teh jasmine hangat untuk menyeimbangkan rasa pedas. Selamat menikmati!',
                'image_path'  => 'images/hero_wonton_chili.webp',
                'category_id' => $kisah?->id,
                'status'      => 'draft',
            ],
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }
}

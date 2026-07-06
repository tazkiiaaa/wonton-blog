<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the landing page with dummy menu items.
     *
     * Menu item structure:
     * - name        (string)   : Nama menu
     * - price       (int)      : Harga dalam Rupiah
     * - spiciness   (int)      : Level kepedasan 0–5
     * - image       (string)   : Path relatif gambar dari public/
     * - description (string)   : Deskripsi rasa / sajian
     * - category    (string)   : Kategori menu: 'basah' | 'goreng'
     * - badge       (string|null) : Label promosi opsional (e.g. 'Best Seller', 'New', 'Promo')
     */
    public function index(): View
    {
        $menus = [
            // --- Kategori: Basah ---
            [
                'name' => 'Wonton Basah Chili Oil (Original)',
                'price' => 15000,
                'spiciness' => 3,
                'image' => 'images/menu_wonton_basah.webp',
                'description' => 'Wonton rebus lembut dengan isian daging ayam premium melimpah, disiram chili oil pedas gurih buatan rumah.',
                'category' => 'basah',
                'badge' => 'Best Seller',
            ],
            [
                'name' => 'Wonton Basah Kuah Sup',
                'price' => 15000,
                'spiciness' => 0,
                'image' => 'images/menu_wonton_sup.webp',
                'description' => 'Wonton rebus hangat dalam kuah kaldu ayam gurih bening yang kaya rempah, cocok untuk yang tidak suka pedas.',
                'category' => 'basah',
                'badge' => null,
            ],
            [
                'name' => 'Wonton Basah Keju Spesial',
                'price' => 18000,
                'spiciness' => 2,
                'image' => 'images/menu_wonton_keju.webp',
                'description' => 'Wonton rebus isian ayam berpadu lelehan keju mozzarella, disiram saus chili oil medium dengan taburan daun bawang.',
                'category' => 'basah',
                'badge' => 'New',
            ],

            // --- Kategori: Goreng ---
            [
                'name' => 'Wonton Goreng Crispy',
                'price' => 16000,
                'spiciness' => 1,
                'image' => 'images/menu_wonton_goreng.webp',
                'description' => 'Wonton goreng ekstra renyah dengan isian ayam gurih, disajikan dengan saus cocolan chili oil pedas manis.',
                'category' => 'goreng',
                'badge' => null,
            ],
            [
                'name' => 'Wonton Goreng Chili Oil',
                'price' => 17000,
                'spiciness' => 4,
                'image' => 'images/menu_wonton_goreng_chili.webp',
                'description' => 'Wonton goreng garing keemasan yang diaduk merata dengan bumbu chili oil khas yang pedas menyengat.',
                'category' => 'goreng',
                'badge' => 'Promo',
            ],
            [
                'name' => 'Wonton Goreng BBQ Smoky',
                'price' => 19000,
                'spiciness' => 2,
                'image' => 'images/menu_wonton_bbq.webp',
                'description' => 'Wonton goreng renyah sempurna dengan balutan saus BBQ smoky yang legit, paduan sempurna antara manis gurih dan sedikit pedas.',
                'category' => 'goreng',
                'badge' => 'New',
            ],
        ];

        return view('landing', compact('menus'));
    }
}

<?php

use Illuminate\Support\Facades\Config;

test('menu card component renders correctly with provided attributes', function () {
    $view = $this->blade(
        '<x-menu-card :name="$name" :price="$price" :spiciness="$spiciness" :image="$image" :description="$description" />',
        [
            'name' => 'Wonton Chili Oil Original',
            'price' => 15000,
            'spiciness' => 3,
            'image' => 'images/menu_original.webp',
            'description' => 'Wonton premium disiram chili oil pedas gurih buatan rumah.',
        ]
    );

    $view->assertSee('Wonton Chili Oil Original');
    $view->assertSee('Rp 15.000');
    $view->assertSee('Lvl 3');
    expect(substr_count((string) $view, '🌶️'))->toBe(3);
    $view->assertSee('images/menu_original.webp');
    $view->assertSee('Wonton premium disiram chili oil pedas gurih buatan rumah.');
});

test('menu card component does not render spiciness badge when spiciness is zero', function () {
    $view = $this->blade(
        '<x-menu-card :name="$name" :price="$price" :spiciness="$spiciness" :image="$image" :description="$description" />',
        [
            'name' => 'Wonton Original Gurih',
            'price' => 12000,
            'spiciness' => 0,
            'image' => 'images/menu_original_gurih.webp',
            'description' => 'Wonton premium dengan kuah kaldu gurih non-pedas.',
        ]
    );

    $view->assertSee('Wonton Original Gurih');
    $view->assertDontSee('Lvl 0');
    $view->assertDontSee('🌶️');
});

test('menu card component links to configured whatsapp number', function () {
    Config::set('services.whatsapp.number', '6289999999999');

    $view = $this->blade(
        '<x-menu-card :name="$name" :price="$price" :spiciness="$spiciness" :image="$image" :description="$description" />',
        [
            'name' => 'Wonton Goreng Premium',
            'price' => 18000,
            'spiciness' => 2,
            'image' => 'images/menu_goreng.webp',
            'description' => 'Wonton goreng renyah dengan isian tebal.',
        ]
    );

    $view->assertSee('https://wa.me/6289999999999');
    $view->assertSee(urlencode('Wonton Goreng Premium'));
});

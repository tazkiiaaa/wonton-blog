<?php

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('blog index page returns a successful response and lists published posts', function () {
    $category = Category::factory()->create(['name' => 'Resep', 'slug' => 'resep']);

    // Create published post
    $publishedPost = Post::factory()->published()->create([
        'title' => 'Cara Membuat Chili Oil Enak',
        'category_id' => $category->id,
    ]);

    // Create draft post
    $draftPost = Post::factory()->draft()->create([
        'title' => 'Resep Rahasia Wonton Sup',
        'category_id' => $category->id,
    ]);

    $response = $this->get(route('blog.index'));

    $response->assertStatus(200);
    $response->assertSee('Cara Membuat Chili Oil Enak');
    $response->assertDontSee('Resep Rahasia Wonton Sup');
});

test('blog index page can filter posts by category', function () {
    $category1 = Category::factory()->create(['name' => 'Promo', 'slug' => 'promo']);
    $category2 = Category::factory()->create(['name' => 'Resep', 'slug' => 'resep']);

    $promoPost = Post::factory()->published()->create([
        'title' => 'Promo Wonton Hari Raya',
        'category_id' => $category1->id,
    ]);

    $resepPost = Post::factory()->published()->create([
        'title' => 'Cara Mengukus Wonton',
        'category_id' => $category2->id,
    ]);

    $response = $this->get(route('blog.index', ['category' => 'promo']));

    $response->assertStatus(200);
    $response->assertSee('Promo Wonton Hari Raya');
    $response->assertDontSee('Cara Mengukus Wonton');
});

test('blog index page can search posts by title', function () {
    $category = Category::factory()->create();

    $post1 = Post::factory()->published()->create([
        'title' => 'Kisah Sukses Usaha Wonton',
        'category_id' => $category->id,
    ]);

    $post2 = Post::factory()->published()->create([
        'title' => 'Cara Membuat Chili Oil',
        'category_id' => $category->id,
    ]);

    $response = $this->get(route('blog.index', ['search' => 'Sukses']));

    $response->assertStatus(200);
    $response->assertSee('Kisah Sukses Usaha Wonton');
    $response->assertDontSee('Cara Membuat Chili Oil');
});

test('blog detail page returns a successful response for published post', function () {
    $category = Category::factory()->create();
    $post = Post::factory()->published()->create([
        'title' => 'Cara Membuat Chili Oil Enak',
        'slug' => 'cara-membuat-chili-oil-enak',
        'category_id' => $category->id,
    ]);

    $response = $this->get(route('blog.show', ['slug' => 'cara-membuat-chili-oil-enak']));

    $response->assertStatus(200);
    $response->assertSee('Cara Membuat Chili Oil Enak');
});

test('blog detail page returns 404 for draft post', function () {
    $category = Category::factory()->create();
    $post = Post::factory()->draft()->create([
        'title' => 'Draft Artikel Wonton',
        'slug' => 'draft-artikel-wonton',
        'category_id' => $category->id,
    ]);

    $response = $this->get(route('blog.show', ['slug' => 'draft-artikel-wonton']));

    $response->assertStatus(404);
});

test('blog detail page returns 404 for non-existent post', function () {
    $response = $this->get(route('blog.show', ['slug' => 'slug-tidak-ada']));

    $response->assertStatus(404);
});

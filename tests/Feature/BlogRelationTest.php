<?php

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a category has many posts and a post belongs to a category', function () {
    $category = Category::create([
        'name' => 'Resep',
        'slug' => 'resep',
    ]);

    $post1 = Post::create([
        'title' => 'Cara Membuat Chili Oil',
        'slug' => 'cara-membuat-chili-oil',
        'body' => 'Langkah-langkah membuat chili oil yang lezat.',
        'image_path' => 'images/chili_oil.webp',
        'category_id' => $category->id,
        'status' => 'published',
    ]);

    $post2 = Post::create([
        'title' => 'Rahasia Wonton Lembut',
        'slug' => 'rahasia-wonton-lembut',
        'body' => 'Gunakan daging segar berkualitas tinggi.',
        'image_path' => 'images/wonton_lembut.webp',
        'category_id' => $category->id,
        'status' => 'draft',
    ]);

    // Check relationship from Category to Posts
    expect($category->posts)->toHaveCount(2);
    expect($category->posts->first()->title)->toBe('Cara Membuat Chili Oil');

    // Check relationship from Post to Category
    expect($post1->category->name)->toBe('Resep');
    expect($post2->category->name)->toBe('Resep');
});

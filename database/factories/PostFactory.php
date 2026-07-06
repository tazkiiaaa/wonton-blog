<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(6, true);

        return [
            'title'      => $title,
            'slug'       => Str::slug($title).'-'.Str::random(4),
            'body'       => $this->faker->paragraphs(5, true),
            'image_path' => $this->faker->randomElement([
                'images/hero_wonton_chili.webp',
                'images/menu-goreng.png',
                'images/menu-rebus.png',
                'images/story_ingredients.png',
            ]),
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'status'      => $this->faker->randomElement(['published', 'published', 'draft']),
        ];
    }

    /**
     * Indicate that the post is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    /**
     * Indicate that the post is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }
}

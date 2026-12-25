<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'body' => fake()->paragraphs(3, true),
            'image' => null,
            'type' => Post::TYPE_BERITA,
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn () => ['type' => Post::TYPE_BERITA]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn () => ['type' => Post::TYPE_PENGUMUMAN]);
    }

    public function terbit(): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function draf(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}

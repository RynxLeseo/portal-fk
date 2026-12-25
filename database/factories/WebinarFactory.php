<?php

namespace Database\Factories;

use App\Models\Webinar;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Webinar>
 */
class WebinarFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Webinar '.fake()->unique()->sentence(5);
        $startsAt = now()->addDays(fake()->numberBetween(3, 60))->setTime(9, 0);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraphs(2, true),
            'speaker' => 'dr. '.fake()->name(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'location' => 'Daring (Zoom)',
            'quota' => 100,
            'registration_deadline' => $startsAt->copy()->subDays(2),
            'poster' => null,
            'is_published' => true,
        ];
    }

    public function terbit(): static
    {
        return $this->state(fn () => ['is_published' => true]);
    }

    public function draf(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    public function penuh(): static
    {
        return $this->state(fn () => ['quota' => 2]);
    }

    public function lewatBatas(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_deadline' => now()->subDay(),
            'starts_at' => now()->addDays(14)->setTime(9, 0),
        ]);
    }

    public function selesai(): static
    {
        return $this->state(function () {
            $startsAt = now()->subDays(7)->setTime(9, 0);

            return [
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours(3),
                'registration_deadline' => $startsAt->copy()->subDays(2),
            ];
        });
    }
}

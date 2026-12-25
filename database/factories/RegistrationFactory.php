<?php

namespace Database\Factories;

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'webinar_id' => Webinar::factory(),
            'name' => fake('id_ID')->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '08'.fake()->numerify('##########'),
            'institution' => fake()->randomElement([
                'Universitas Jagat Nusantara Gerhana',
                'RSUD Kota Nusantara',
                'Puskesmas Melati',
                'Universitas Indonesia',
            ]),
            'participant_type' => fake()->randomElement(array_keys(Registration::PARTICIPANT_TYPES)),
            'status' => Registration::STATUS_TERDAFTAR,
        ];
    }

    public function terdaftar(): static
    {
        return $this->state(fn () => ['status' => Registration::STATUS_TERDAFTAR]);
    }

    public function dibatalkan(): static
    {
        return $this->state(fn () => ['status' => Registration::STATUS_DIBATALKAN]);
    }
}

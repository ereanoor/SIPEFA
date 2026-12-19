<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'building' => fake()->randomElement([
                'Gedung Fakultas Teknik',
                'Gedung Laboratorium Informatika',
                'Gedung Dekanat Teknik',
            ]),
            'room' => 'Ruang '.fake()->unique()->numberBetween(100, 999),
        ];
    }
}

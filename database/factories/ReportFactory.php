<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'location_id' => Location::factory(),
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(2),
            'photo_path' => null,
            'category' => fake()->randomElement(Report::CATEGORIES),
            'priority' => fake()->randomElement(Report::PRIORITIES),
            'status' => Report::STATUS_BARU,
            'duplicate_of' => null,
        ];
    }

    public function diverifikasi(): static
    {
        return $this->state(fn () => [
            'status' => Report::STATUS_DIVERIFIKASI,
        ]);
    }

    public function diproses(): static
    {
        return $this->state(fn () => [
            'status' => Report::STATUS_DIPROSES,
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn () => [
            'status' => Report::STATUS_SELESAI,
        ]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => [
            'status' => Report::STATUS_DITOLAK,
        ]);
    }
}

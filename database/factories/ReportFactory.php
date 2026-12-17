<?php

namespace Database\Factories;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Report;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(ReportStatus::cases());

        return [
            'code' => 'CT-' . now()->format('Y') . '-' . fake()->unique()->numerify('#####'),
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(3),
            'category_id' => Category::inRandomOrder()->value('id') ?? 1,
            'sector_id' => Sector::inRandomOrder()->value('id') ?? 1,
            'user_id' => User::inRandomOrder()->value('id') ?? 1,
            'address_reference' => 'Calle ' . fake()->streetName() . ' y Av. Giovanni Calles',
            'latitude' => fake()->latitude(-0.125, -0.070),
            'longitude' => fake()->longitude(-78.455, -78.395),
            'is_public' => true,
            'show_exact_location' => false,
            'priority' => fake()->randomElement(ReportPriority::cases()),
            'status' => $status,
            'reported_at' => fake()->dateTimeBetween('-4 months', 'now'),
            'resolved_at' => $status === ReportStatus::RESUELTO ? now() : null,
        ];
    }
}

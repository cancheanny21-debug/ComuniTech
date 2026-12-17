<?php

namespace Database\Factories;

use App\Enums\AnnouncementType;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numerify('###'),
            'type' => fake()->randomElement(AnnouncementType::cases()),
            'content' => fake()->paragraphs(3, true),
            'source' => 'GAD Parroquial de Calderón (Demostración)',
            'author_id' => User::inRandomOrder()->value('id') ?? 1,
            'is_published' => true,
            'is_pinned' => false,
            'published_at' => now()->subDays(rand(0, 15)),
        ];
    }
}

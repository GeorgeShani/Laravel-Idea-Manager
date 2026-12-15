<?php

declare(strict_types=1);

namespace Database\Factories;

use App\IdeaStatus;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Idea>
 */
class IdeaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(IdeaStatus::cases()),
            'image_path' => null,
            'links' => fake()->randomElements([
                fake()->url(),
                fake()->url(),
                fake()->url(),
            ], fake()->numberBetween(0, 3)),
        ];
    }

    /**
     * Indicate that the idea is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => IdeaStatus::PENDING,
        ]);
    }

    /**
     * Indicate that the idea is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => IdeaStatus::IN_PROGRESS,
        ]);
    }

    /**
     * Indicate that the idea is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => IdeaStatus::COMPLETED,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\GameReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameReview>
 */
class GameReviewFactory extends Factory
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
            'title' => fake()->sentence(3),
            'platform' => fake()->randomElement(['PC', 'Switch', 'PS5', 'Xbox']),
            'genre' => fake()->randomElement(GameReview::GENRES),
            'rating' => fake()->numberBetween(1, 5),
            'review' => fake()->paragraph(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Problem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Problem>
 */
class ProblemFactory extends Factory
{
    protected $model = Problem::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(3),
            'description' => fake()->paragraph(5),
            'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
            'time_limit' => 2.00,
            'memory_limit' => 256,
            'is_published' => true,
            'user_id' => User::factory(),
        ];
    }
}

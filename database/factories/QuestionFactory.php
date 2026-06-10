<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'type' => fake()->randomElement(['short_answer', 'multiple_choice']),
            'question_text' => fake()->sentence(6) . '?',
            'points' => fake()->numberBetween(1, 5),
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}

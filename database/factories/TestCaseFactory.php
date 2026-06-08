<?php

namespace Database\Factories;

use App\Models\Problem;
use App\Models\TestCase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TestCase>
 */
class TestCaseFactory extends Factory
{
    protected $model = TestCase::class;

    public function definition(): array
    {
        return [
            'problem_id' => Problem::factory(),
            'input' => "1\n",
            'expected_output' => "1\n",
            'is_sample' => true,
            'order' => 0,
        ];
    }
}

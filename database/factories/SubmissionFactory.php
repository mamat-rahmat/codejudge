<?php

namespace Database\Factories;

use App\Enums\SubmissionStatus;
use App\Models\Language;
use App\Models\Problem;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Submission>
 */
class SubmissionFactory extends Factory
{
    protected $model = Submission::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'problem_id' => Problem::factory(),
            'language_id' => Language::factory(),
            'code' => 'print("hello")',
            'status' => SubmissionStatus::Pending,
        ];
    }
}

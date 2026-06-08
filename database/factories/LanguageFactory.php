<?php

namespace Database\Factories;

use App\Models\Language;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Language>
 */
class LanguageFactory extends Factory
{
    protected $model = Language::class;

    public function definition(): array
    {
        return [
            'name' => 'Python',
            'slug' => 'python',
            'extension' => '.py',
            'compile_command' => null,
            'run_command' => 'python3 {file}',
            'docker_image' => 'python:3.12-slim',
            'is_active' => true,
        ];
    }
}

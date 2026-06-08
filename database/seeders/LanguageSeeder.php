<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        Language::create([
            'name' => 'Python',
            'slug' => 'python',
            'extension' => '.py',
            'compile_command' => null,
            'run_command' => 'python3 {file}',
            'docker_image' => 'python:3.12-slim',
        ]);

        Language::create([
            'name' => 'C++',
            'slug' => 'cpp',
            'extension' => '.cpp',
            'compile_command' => 'g++ -o {exec} {file} -O2 -std=c++17 -lm',
            'run_command' => './{exec}',
            'docker_image' => 'gcc:14-bookworm',
        ]);
    }
}

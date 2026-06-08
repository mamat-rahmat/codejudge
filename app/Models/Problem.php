<?php

namespace App\Models;

use App\Enums\Difficulty;
use Database\Factories\ProblemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'description', 'difficulty', 'time_limit', 'memory_limit', 'is_published', 'user_id'])]
class Problem extends Model
{
    /** @use HasFactory<ProblemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'difficulty' => Difficulty::class,
            'time_limit' => 'decimal:2',
            'memory_limit' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function testCases(): HasMany
    {
        return $this->hasMany(TestCase::class)->orderBy('order');
    }

    public function sampleTestCases(): HasMany
    {
        return $this->hasMany(TestCase::class)->where('is_sample', true)->orderBy('order');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}

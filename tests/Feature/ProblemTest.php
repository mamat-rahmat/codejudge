<?php

namespace Tests\Feature;

use App\Enums\Difficulty;
use App\Models\Language;
use App\Models\Problem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProblemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Language::factory()->create(['slug' => 'python', 'is_active' => true]);
    }

    public function test_guest_cannot_view_problems(): void
    {
        $response = $this->get(route('problems.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_problems(): void
    {
        $user = User::factory()->create();
        Problem::factory()->create(['is_published' => true]);

        $response = $this->actingAs($user)->get(route('problems.index'));
        $response->assertOk();
    }

    public function test_unpublished_problems_return_404(): void
    {
        $user = User::factory()->create();
        $problem = Problem::factory()->create(['is_published' => false]);

        $response = $this->actingAs($user)->get(route('problems.show', $problem));
        $response->assertNotFound();
    }
}

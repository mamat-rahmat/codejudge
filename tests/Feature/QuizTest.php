<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_view_quizzes(): void
    {
        $response = $this->get(route('quizzes.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_quizzes(): void
    {
        $user = User::factory()->create();
        Quiz::factory()->create(['is_published' => true]);

        $response = $this->actingAs($user)->get(route('quizzes.index'));

        $response->assertOk();
    }

    public function test_unpublished_quiz_returns_404(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['is_published' => false]);

        $response = $this->actingAs($user)->get(route('quizzes.show', $quiz));

        $response->assertNotFound();
    }

    public function test_published_quiz_is_visible(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['is_published' => true]);

        $response = $this->actingAs($user)->get(route('quizzes.show', $quiz));

        $response->assertOk();
    }

    public function test_user_can_take_quiz(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['is_published' => true]);

        $response = $this->actingAs($user)->get(route('quizzes.take', $quiz));

        $response->assertOk();
    }

    public function test_user_can_submit_quiz(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $user = User::factory()->create();
        $quiz = Quiz::factory()->create(['is_published' => true]);
        $question = $quiz->questions()->create([
            'type' => 'short_answer',
            'question_text' => 'What is 2+2?',
            'points' => 1,
            'order' => 0,
        ]);
        $question->options()->create([
            'option_text' => '4',
            'is_correct' => true,
            'order' => 0,
        ]);

        $response = $this->actingAs($user)->post(route('quizzes.submit', $quiz), [
            'answers' => [
                $question->id => ['text' => '4'],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_quiz_show_displays_time_limit(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create([
            'is_published' => true,
            'time_limit' => 15,
        ]);

        $response = $this->actingAs($user)->get(route('quizzes.show', $quiz));

        $response->assertOk();
        $response->assertSee('15 min');
    }

    public function test_quiz_without_time_limit_does_not_show_timer_badge(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create([
            'is_published' => true,
            'time_limit' => null,
        ]);

        $response = $this->actingAs($user)->get(route('quizzes.show', $quiz));

        $response->assertOk();
        $response->assertDontSee('questions &middot;');
    }

    public function test_submit_after_time_limit_is_rejected(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $user = User::factory()->create();
        $quiz = Quiz::factory()->create([
            'is_published' => true,
            'time_limit' => 1,
        ]);
        $question = $quiz->questions()->create([
            'type' => 'short_answer',
            'question_text' => 'Test?',
            'points' => 1,
            'order' => 0,
        ]);
        $question->options()->create([
            'option_text' => 'A',
            'is_correct' => true,
            'order' => 0,
        ]);

        $startedAt = (now()->getTimestamp() - ($quiz->time_limit * 60 + 10)) * 1000;

        $response = $this->actingAs($user)->post(route('quizzes.submit', $quiz), [
            'started_at' => $startedAt,
            'answers' => [
                $question->id => ['text' => 'A'],
            ],
        ]);

        $response->assertRedirect(route('quizzes.show', $quiz));
        $response->assertSessionHas('error');
    }

    public function test_take_view_has_timer_data_when_time_limit_set(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::factory()->create([
            'is_published' => true,
            'time_limit' => 10,
        ]);

        $response = $this->actingAs($user)->get(route('quizzes.take', $quiz));

        $response->assertOk();
        $response->assertSee('Time remaining:', false);
        $response->assertSee('remaining: 600', false);
    }
}

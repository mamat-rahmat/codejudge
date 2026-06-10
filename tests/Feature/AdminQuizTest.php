<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQuizTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_quizzes(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.quizzes.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_admin_quizzes(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.quizzes.index'));

        $response->assertOk();
    }

    public function test_admin_can_create_quiz(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.quizzes.store'), [
            'title' => 'Test Quiz',
            'description' => 'A test quiz description.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('quizzes', ['title' => 'Test Quiz']);
    }

    public function test_admin_can_delete_quiz(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $quiz = Quiz::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.quizzes.destroy', $quiz));

        $response->assertRedirect();
        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
    }

    public function test_admin_can_edit_question(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $quiz = Quiz::factory()->create();
        $question = $quiz->questions()->create([
            'type' => 'multiple_choice',
            'question_text' => 'Original question?',
            'points' => 2,
            'order' => 0,
        ]);
        $question->options()->createMany([
            ['option_text' => 'A1', 'is_correct' => true, 'order' => 0],
            ['option_text' => 'A2', 'is_correct' => false, 'order' => 1],
        ]);

        $response = $this->actingAs($admin)->get(route('admin.quizzes.questions.edit', [$quiz, $question]));

        $response->assertOk();
        $response->assertJsonFragment(['question_text' => 'Original question?']);
    }

    public function test_admin_can_update_question(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $admin = User::factory()->create(['is_admin' => true]);
        $quiz = Quiz::factory()->create();
        $question = $quiz->questions()->create([
            'type' => 'multiple_choice',
            'question_text' => 'Original question?',
            'points' => 2,
            'order' => 0,
        ]);
        $question->options()->createMany([
            ['option_text' => 'A1', 'is_correct' => true, 'order' => 0],
            ['option_text' => 'A2', 'is_correct' => false, 'order' => 1],
        ]);

        $response = $this->actingAs($admin)->put(route('admin.quizzes.questions.update', [$quiz, $question]), [
            'type' => 'multiple_choice',
            'question_text' => 'Updated question?',
            'points' => 3,
            'options' => [
                ['text' => 'B1'],
                ['text' => 'B2'],
            ],
            'correct_option' => 1,
        ]);

        $response->assertRedirect();
        $question->refresh();
        $this->assertEquals('Updated question?', $question->question_text);
        $this->assertEquals(3, $question->points);
        $this->assertFalse($question->options[0]->is_correct);
        $this->assertTrue($question->options[1]->is_correct);
    }
}

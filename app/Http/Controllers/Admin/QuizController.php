<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuestionType;
use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::with('author')
            ->withCount('questions')
            ->latest()
            ->paginate(20);

        return view('admin.quizzes.index', compact('quizzes'));
    }

    public function create(): View
    {
        return view('admin.quizzes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1|max:180',
        ]);

        $quiz = Quiz::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(4),
            'description' => $validated['description'],
            'time_limit' => $validated['time_limit'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.quizzes.edit', $quiz)
            ->with('status', 'Quiz created. Add questions below.');
    }

    public function edit(Quiz $quiz): View
    {
        $quiz->load('questions.options');

        return view('admin.quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1|max:180',
        ]);

        $quiz->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'time_limit' => $validated['time_limit'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.quizzes.index')
            ->with('status', 'Quiz updated successfully.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()->route('admin.quizzes.index')
            ->with('status', 'Quiz deleted successfully.');
    }

    public function togglePublish(Quiz $quiz): RedirectResponse
    {
        $quiz->update(['is_published' => !$quiz->is_published]);

        return redirect()->route('admin.quizzes.index')
            ->with('status', 'Quiz visibility toggled.');
    }

    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:short_answer,multiple_choice',
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
            'options' => 'required_if:type,multiple_choice|array|min:2',
            'options.*.text' => 'required|string',
            'correct_option' => 'required_if:type,multiple_choice|integer',
            'correct_answer' => 'required_if:type,short_answer|string|nullable',
        ]);

        $question = $quiz->questions()->create([
            'type' => $validated['type'],
            'question_text' => $validated['question_text'],
            'points' => $validated['points'],
            'order' => $quiz->questions()->count(),
        ]);

        if ($validated['type'] === 'multiple_choice') {
            foreach ($validated['options'] as $i => $option) {
                $question->options()->create([
                    'option_text' => $option['text'],
                    'is_correct' => (int) $validated['correct_option'] === $i,
                    'order' => $i,
                ]);
            }
        } else {
            $question->options()->create([
                'option_text' => $validated['correct_answer'],
                'is_correct' => true,
                'order' => 0,
            ]);
        }

        return redirect()->route('admin.quizzes.edit', $quiz)
            ->with('status', 'Question added successfully.');
    }

    public function editQuestion(Quiz $quiz, Question $question): JsonResponse
    {
        $question->load('options');

        return response()->json($question);
    }

    public function updateQuestion(Request $request, Quiz $quiz, Question $question): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:short_answer,multiple_choice',
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
            'options' => 'required_if:type,multiple_choice|array|min:2',
            'options.*.text' => 'required|string',
            'correct_option' => 'required_if:type,multiple_choice|integer',
            'correct_answer' => 'required_if:type,short_answer|string|nullable',
        ]);

        $question->update([
            'type' => $validated['type'],
            'question_text' => $validated['question_text'],
            'points' => $validated['points'],
        ]);

        $question->options()->delete();

        if ($validated['type'] === 'multiple_choice') {
            foreach ($validated['options'] as $i => $option) {
                $question->options()->create([
                    'option_text' => $option['text'],
                    'is_correct' => (int) $validated['correct_option'] === $i,
                    'order' => $i,
                ]);
            }
        } else {
            $question->options()->create([
                'option_text' => $validated['correct_answer'],
                'is_correct' => true,
                'order' => 0,
            ]);
        }

        return redirect()->route('admin.quizzes.edit', $quiz)
            ->with('status', 'Question updated successfully.');
    }

    public function destroyQuestion(Quiz $quiz, Question $question): RedirectResponse
    {
        $question->delete();

        return redirect()->route('admin.quizzes.edit', $quiz)
            ->with('status', 'Question deleted successfully.');
    }
}

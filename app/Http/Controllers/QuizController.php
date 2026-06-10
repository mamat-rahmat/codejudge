<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = Quiz::withCount('questions')
            ->where('is_published', true)
            ->latest()
            ->paginate(20);

        return view('quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz): View
    {
        if (!$quiz->is_published) {
            abort(404);
        }

        $quiz->load('questions.options');

        $userAttempts = $quiz->attempts()
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('quizzes.show', compact('quiz', 'userAttempts'));
    }

    public function start(Quiz $quiz): View
    {
        if (!$quiz->is_published) {
            abort(404);
        }

        $quiz->load('questions.options');

        return view('quizzes.take', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz): RedirectResponse
    {
        if (!$quiz->is_published) {
            abort(404);
        }

        $quiz->load('questions.options');

        if ($quiz->time_limit && $request->filled('started_at')) {
            $startedAt = (int) $request->started_at;
            $elapsed = now()->getTimestamp() - (int) floor($startedAt / 1000);
            if ($elapsed > $quiz->time_limit * 60) {
                return redirect()->route('quizzes.show', $quiz)
                    ->with('error', 'Time limit exceeded.');
            }
        }

        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required_without:answers.*.option_id',
        ]);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $request->user()->id,
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        $totalScore = 0;

        foreach ($quiz->questions as $question) {
            $answerData = $validated['answers'][$question->id] ?? null;

            if (!$answerData) {
                continue;
            }

            $isCorrect = null;
            $pointsEarned = 0;
            $selectedOptionId = null;
            $givenAnswer = null;

            if ($question->type->value === 'multiple_choice') {
                $selectedOptionId = $answerData['option_id'] ?? null;
                $selectedOption = $question->options->firstWhere('id', $selectedOptionId);

                if ($selectedOption) {
                    $isCorrect = $selectedOption->is_correct;
                    $pointsEarned = $isCorrect ? $question->points : 0;
                }
            } else {
                $givenAnswer = $answerData['text'] ?? '';
                $correctOption = $question->options->firstWhere('is_correct', true);

                if ($correctOption) {
                    $isCorrect = strtolower(trim($givenAnswer)) === strtolower(trim($correctOption->option_text));
                    $pointsEarned = $isCorrect ? $question->points : 0;
                }
            }

            if ($isCorrect) {
                $totalScore += $pointsEarned;
            }

            QuizAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'given_answer' => $givenAnswer,
                'question_option_id' => $selectedOptionId,
                'is_correct' => $isCorrect,
                'points_earned' => $pointsEarned,
            ]);
        }

        $attempt->update(['score' => $totalScore]);

        return redirect()->route('quizzes.results', $attempt)
            ->with('status', 'Quiz submitted successfully.');
    }

    public function results(QuizAttempt $attempt): View
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403);
        }

        $attempt->load(['quiz.questions.options', 'answers.question.options']);

        return view('quizzes.results', compact('attempt'));
    }
}

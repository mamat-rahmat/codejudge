<?php

use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\ProblemController as AdminProblemController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\LandingPageController::class, 'index']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/problems', [ProblemController::class, 'index'])->name('problems.index');
    Route::get('/problems/{problem}', [ProblemController::class, 'show'])->name('problems.show');

    Route::post('/problems/{problem}/submit', [SubmissionController::class, 'store'])->name('problems.submit');
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');

    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/take', [QuizController::class, 'start'])->name('quizzes.take');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/attempts/{attempt}', [QuizController::class, 'results'])->name('quizzes.results');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/problems', [AdminProblemController::class, 'index'])->name('problems.index');
    Route::get('/problems/create', [AdminProblemController::class, 'create'])->name('problems.create');
    Route::post('/problems', [AdminProblemController::class, 'store'])->name('problems.store');
    Route::get('/problems/{problem}/edit', [AdminProblemController::class, 'edit'])->name('problems.edit');
    Route::put('/problems/{problem}', [AdminProblemController::class, 'update'])->name('problems.update');
    Route::delete('/problems/{problem}', [AdminProblemController::class, 'destroy'])->name('problems.destroy');
    Route::post('/problems/{problem}/toggle-publish', [AdminProblemController::class, 'togglePublish'])->name('problems.toggle-publish');

    Route::get('/languages', [LanguageController::class, 'index'])->name('languages.index');
    Route::post('/languages/{language}/toggle-active', [LanguageController::class, 'toggleActive'])->name('languages.toggle-active');

    Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [AdminSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/rejudge', [AdminSubmissionController::class, 'rejudge'])->name('submissions.rejudge');

    Route::get('/quizzes', [AdminQuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/create', [AdminQuizController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes', [AdminQuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}/edit', [AdminQuizController::class, 'edit'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [AdminQuizController::class, 'update'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/quizzes/{quiz}/toggle-publish', [AdminQuizController::class, 'togglePublish'])->name('quizzes.toggle-publish');
    Route::post('/quizzes/{quiz}/questions', [AdminQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::get('/quizzes/{quiz}/questions/{question}/edit', [AdminQuizController::class, 'editQuestion'])->name('quizzes.questions.edit');
    Route::put('/quizzes/{quiz}/questions/{question}', [AdminQuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
    Route::delete('/quizzes/{quiz}/questions/{question}', [AdminQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
});

require __DIR__.'/auth.php';

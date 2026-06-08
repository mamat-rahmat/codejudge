<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionStatus;
use App\Models\Submission;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $solved = Submission::where('user_id', $user->id)
            ->where('status', SubmissionStatus::Accepted)
            ->distinct('problem_id')
            ->count('problem_id');

        $totalSubmissions = Submission::where('user_id', $user->id)->count();

        $acceptanceRate = $totalSubmissions > 0
            ? round(($solved / $totalSubmissions) * 100, 1)
            : 0;

        $recentSubmissions = Submission::with(['problem', 'language'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $rank = null;
        if ($solved > 0) {
            $rank = User::whereHas('submissions', function ($q) {
                $q->where('status', SubmissionStatus::Accepted);
            })->count();
        }

        return view('dashboard', compact(
            'solved', 'totalSubmissions', 'acceptanceRate', 'recentSubmissions', 'rank'
        ));
    }
}

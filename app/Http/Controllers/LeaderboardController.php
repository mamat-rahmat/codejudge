<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(): View
    {
        $leaderboard = User::select([
            'users.id',
            'users.name',
            DB::raw('COUNT(DISTINCT CASE WHEN submissions.status = "' . SubmissionStatus::Accepted->value . '" THEN submissions.problem_id END) as solved_count'),
            DB::raw('COALESCE(SUM(submissions.exec_time), 0) as total_time'),
        ])
            ->leftJoin('submissions', function ($join) {
                $join->on('users.id', '=', 'submissions.user_id')
                    ->where('submissions.status', '=', SubmissionStatus::Accepted->value);
            })
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('solved_count')
            ->orderBy('total_time')
            ->limit(100)
            ->get();

        return view('leaderboard', compact('leaderboard'));
    }
}

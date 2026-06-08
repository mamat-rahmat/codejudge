<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SubmissionStatus;
use App\Http\Controllers\Controller;
use App\Jobs\JudgeSubmission;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(): View
    {
        $submissions = Submission::with(['user', 'problem', 'language'])
            ->latest()
            ->paginate(20);
        return view('admin.submissions.index', compact('submissions'));
    }

    public function show(Submission $submission): View
    {
        $submission->load(['user', 'problem', 'language', 'problem.testCases']);
        return view('admin.submissions.show', compact('submission'));
    }

    public function rejudge(Submission $submission): RedirectResponse
    {
        $submission->update([
            'status' => SubmissionStatus::Pending,
            'score' => null,
            'exec_time' => null,
            'exec_memory' => null,
            'compile_output' => null,
            'judge_log' => null,
            'submitted_at' => null,
        ]);

        JudgeSubmission::dispatch($submission);

        return redirect()->back()->with('status', 'Submission #' . $submission->id . ' queued for rejudge.');
    }
}

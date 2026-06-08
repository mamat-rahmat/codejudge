<?php

namespace App\Http\Controllers;

use App\Enums\SubmissionStatus;
use App\Jobs\JudgeSubmission;
use App\Models\Problem;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(): View
    {
        $submissions = Submission::with(['problem', 'language'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('submissions.index', compact('submissions'));
    }

    public function show(Submission $submission): View
    {
        if ($submission->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $submission->load(['problem', 'language', 'problem.testCases']);

        return view('submissions.show', compact('submission'));
    }

    public function store(Request $request, Problem $problem): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string',
            'language_id' => 'required|exists:languages,id',
        ]);

        $submission = Submission::create([
            'user_id' => auth()->id(),
            'problem_id' => $problem->id,
            'language_id' => $request->language_id,
            'code' => $request->code,
            'status' => SubmissionStatus::Pending,
        ]);

        JudgeSubmission::dispatch($submission);

        return redirect()->route('submissions.show', $submission);
    }
}

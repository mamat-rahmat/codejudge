<?php

namespace App\Jobs;

use App\Models\Submission;
use App\Services\JudgeService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class JudgeSubmission implements ShouldQueue
{
    use Queueable;

    public Submission $submission;

    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function handle(JudgeService $judge): void
    {
        $submission = $this->submission;

        if ($submission->status->value !== 'pending') {
            return;
        }

        $submission->loadMissing(['language', 'problem.testCases']);

        $result = $judge->judge($submission);

        $submission->update([
            'status' => $result['status'],
            'compile_output' => $result['compile_output'],
            'judge_log' => $result['judge_log'],
            'score' => $result['score'],
            'exec_time' => $result['exec_time'],
            'exec_memory' => $result['exec_memory'],
            'submitted_at' => now(),
        ]);
    }
}

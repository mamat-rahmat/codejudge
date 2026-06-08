<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Problem;
use Illuminate\View\View;

class ProblemController extends Controller
{
    public function index(): View
    {
        $problems = Problem::withCount('testCases')
            ->where('is_published', true)
            ->latest()
            ->paginate(20);

        return view('problems.index', compact('problems'));
    }

    public function show(Problem $problem): View
    {
        if (!$problem->is_published) {
            abort(404);
        }

        $problem->load(['sampleTestCases', 'testCases']);
        $languages = Language::where('is_active', true)->get();

        return view('problems.show', compact('problem', 'languages'));
    }
}

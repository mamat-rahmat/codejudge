<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Difficulty;
use App\Http\Controllers\Controller;
use App\Models\Problem;
use App\Models\TestCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProblemController extends Controller
{
    public function index(): View
    {
        $problems = Problem::with('author')->latest()->paginate(20);
        return view('admin.problems.index', compact('problems'));
    }

    public function create(): View
    {
        return view('admin.problems.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'time_limit' => 'required|numeric|min:0.1|max:60',
            'memory_limit' => 'required|integer|min:16|max:1024',
            'test_cases' => 'required|array|min:1',
            'test_cases.*.input' => 'required|string',
            'test_cases.*.output' => 'required|string',
            'test_cases.*.is_sample' => 'boolean',
        ]);

        $problem = Problem::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(4),
            'description' => $validated['description'],
            'difficulty' => $validated['difficulty'],
            'time_limit' => $validated['time_limit'],
            'memory_limit' => $validated['memory_limit'],
            'is_published' => $request->boolean('is_published'),
            'user_id' => $request->user()->id,
        ]);

        foreach ($validated['test_cases'] as $i => $tc) {
            $problem->testCases()->create([
                'input' => $tc['input'],
                'expected_output' => $tc['output'],
                'is_sample' => $tc['is_sample'] ?? ($i === 0),
                'order' => $i,
            ]);
        }

        return redirect()->route('admin.problems.index')
            ->with('status', 'Problem created successfully.');
    }

    public function edit(Problem $problem): View
    {
        $problem->load('testCases');
        return view('admin.problems.edit', compact('problem'));
    }

    public function update(Request $request, Problem $problem): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'difficulty' => 'required|in:easy,medium,hard',
            'time_limit' => 'required|numeric|min:0.1|max:60',
            'memory_limit' => 'required|integer|min:16|max:1024',
            'test_cases' => 'required|array|min:1',
            'test_cases.*.input' => 'required|string',
            'test_cases.*.output' => 'required|string',
            'test_cases.*.is_sample' => 'boolean',
        ]);

        $problem->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'difficulty' => $validated['difficulty'],
            'time_limit' => $validated['time_limit'],
            'memory_limit' => $validated['memory_limit'],
            'is_published' => $request->boolean('is_published'),
        ]);

        $problem->testCases()->delete();
        foreach ($validated['test_cases'] as $i => $tc) {
            $problem->testCases()->create([
                'input' => $tc['input'],
                'expected_output' => $tc['output'],
                'is_sample' => $tc['is_sample'] ?? ($i === 0),
                'order' => $i,
            ]);
        }

        return redirect()->route('admin.problems.index')
            ->with('status', 'Problem updated successfully.');
    }

    public function destroy(Problem $problem): RedirectResponse
    {
        $problem->delete();
        return redirect()->route('admin.problems.index')
            ->with('status', 'Problem deleted successfully.');
    }

    public function togglePublish(Problem $problem): RedirectResponse
    {
        $problem->update(['is_published' => !$problem->is_published]);
        return redirect()->route('admin.problems.index')
            ->with('status', 'Problem visibility toggled.');
    }
}

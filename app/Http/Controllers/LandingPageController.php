<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Problem;
use App\Models\Submission;
use App\Models\User;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function index(): View
    {
        $problemCount = Problem::where('is_published', true)->count();
        $languageCount = Language::where('is_active', true)->count();
        $submissionCount = Submission::count();
        $userCount = User::count();

        return view('landing', compact(
            'problemCount', 'languageCount', 'submissionCount', 'userCount'
        ));
    }
}

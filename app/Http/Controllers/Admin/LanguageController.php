<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LanguageController extends Controller
{
    public function index(): View
    {
        $languages = Language::all();
        return view('admin.languages.index', compact('languages'));
    }

    public function toggleActive(Language $language): RedirectResponse
    {
        $language->update(['is_active' => !$language->is_active]);
        return redirect()->route('admin.languages.index')
            ->with('status', 'Language updated.');
    }
}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CodeJudge - Competitive Programming Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">

<nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/" class="font-bold text-xl bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
            CodeJudge
        </a>

        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="text-slate-600">Login</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white">
                    Get Started
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="text-slate-600">Dashboard</a>
            @endguest
        </div>
    </div>
</nav>

<section class="pt-32 pb-24 bg-gradient-to-br from-slate-50 via-white to-indigo-50">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-flex px-4 py-2 rounded-full bg-indigo-50 text-indigo-600 font-semibold">
                Competitive Programming & Olympiads
            </span>

            <h1 class="mt-6 text-5xl lg:text-7xl font-bold leading-tight">
                Master Competitive Programming
                <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
                    with Instant Online Judging
                </span>
            </h1>

            <p class="mt-6 text-xl text-slate-600">
                Solve algorithmic challenges, receive instant feedback,
                track your progress, and prepare for contests,
                interviews, and informatics olympiads.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('register') }}" class="px-8 py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-semibold">
                    Start Solving Free
                </a>

                <a href="{{ route('problems.index') }}" class="px-8 py-4 rounded-xl border bg-white">
                    Explore Problems
                </a>
            </div>
        </div>

        <div class="bg-slate-900 rounded-3xl overflow-hidden shadow-2xl">
            <div class="bg-slate-800 p-3 flex gap-2">
                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                <div class="w-3 h-3 rounded-full bg-green-400"></div>
            </div>
            <pre class="p-6 text-green-400 overflow-auto">
#include <iostream>
using namespace std;

int main() {
    cout << "Accepted";
    return 0;
}
            </pre>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-8 shadow text-center">
            <div class="text-5xl font-bold text-indigo-600">{{ $problemCount ?? 500 }}</div>
            <div>Problems</div>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow text-center">
            <div class="text-5xl font-bold text-violet-600">{{ $submissionCount ?? 50000 }}</div>
            <div>Submissions</div>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow text-center">
            <div class="text-5xl font-bold text-emerald-600">{{ $userCount ?? 1200 }}</div>
            <div>Users</div>
        </div>
        <div class="bg-white rounded-2xl p-8 shadow text-center">
            <div class="text-5xl font-bold text-amber-600">99.9%</div>
            <div>Uptime</div>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-100">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-12">How It Works</h2>
        <div class="grid md:grid-cols-5 gap-6">
            @foreach(['Choose Problem','Write Code','Submit','Get Feedback','Track Progress'] as $step)
                <div class="bg-white rounded-2xl p-6 shadow">
                    <h3 class="font-bold">{{ $step }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-12">Practice by Topic</h2>
        <div class="flex flex-wrap justify-center gap-3">
            @foreach(['Implementation','Sorting','Binary Search','Greedy','DP','Graph','Math','Strings'] as $topic)
                <span class="px-4 py-2 rounded-full bg-indigo-50 text-indigo-700">{{ $topic }}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 bg-slate-100">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12">Featured Problems</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow">A+B (Easy)</div>
            <div class="bg-white rounded-2xl p-6 shadow">Binary Search (Medium)</div>
            <div class="bg-white rounded-2xl p-6 shadow">Shortest Path (Hard)</div>
        </div>
    </div>
</section>

<footer class="bg-slate-900 text-slate-400 py-12">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <div class="text-white font-bold text-xl mb-4">CodeJudge</div>
        <p>Build your programming skills through practice and competition.</p>
        <p class="mt-4">&copy; {{ date('Y') }} CodeJudge</p>
    </div>
</footer>

</body>
</html>

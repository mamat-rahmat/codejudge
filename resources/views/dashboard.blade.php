<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-indigo-600">{{ $solved }}</div>
                    <div class="text-sm text-gray-500 mt-1">Problems Solved</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-gray-800">{{ $totalSubmissions }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Submissions</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-3xl font-bold {{ $acceptanceRate >= 50 ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ $acceptanceRate }}%
                    </div>
                    <div class="text-sm text-gray-500 mt-1">Acceptance Rate</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-3xl font-bold text-gray-800">{{ $rank ? "#{$rank}" : '-' }}</div>
                    <div class="text-sm text-gray-500 mt-1">Leaderboard Rank</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="font-semibold text-lg">Recent Submissions</h3>
                </div>
                @if ($recentSubmissions->isEmpty())
                    <div class="p-6 text-gray-500 text-center">
                        No submissions yet.
                        <a href="{{ route('problems.index') }}" class="text-indigo-600 hover:text-indigo-900 ml-1">Browse problems</a>
                    </div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">Problem</th>
                                <th class="px-6 py-3 text-left">Language</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Score</th>
                                <th class="px-6 py-3 text-left">When</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentSubmissions as $submission)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('submissions.show', $submission) }}" class="text-indigo-600 hover:text-indigo-900">
                                            {{ $submission->problem->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">{{ $submission->language->name }}</td>
                                    <td class="px-6 py-4">
                                        <span class="font-medium
                                            {{ $submission->status === \App\Enums\SubmissionStatus::Accepted ? 'text-green-600' : '' }}
                                            {{ in_array($submission->status->value, ['pending', 'judging']) ? 'text-yellow-600' : '' }}
                                            {{ !in_array($submission->status->value, ['pending', 'judging', 'accepted']) ? 'text-red-600' : '' }}">
                                            {{ str_replace('_', ' ', ucfirst($submission->status->value)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $submission->score ?? '-' }}</td>
                                    <td class="px-6 py-4 text-xs text-gray-500">{{ $submission->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-4 border-t text-center">
                        <a href="{{ route('submissions.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm">View all submissions &rarr;</a>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <a href="{{ route('problems.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 flex items-center gap-3">
                    <span class="text-2xl">&#x1F4DD;</span>
                    <div>
                        <div class="font-medium">Browse Problems</div>
                        <div class="text-xs text-gray-500">Solve coding challenges</div>
                    </div>
                </a>
                <a href="{{ route('submissions.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 flex items-center gap-3">
                    <span class="text-2xl">&#x1F4CB;</span>
                    <div>
                        <div class="font-medium">My Submissions</div>
                        <div class="text-xs text-gray-500">Review your past submissions</div>
                    </div>
                </a>
                <a href="{{ route('leaderboard') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:bg-gray-50 flex items-center gap-3">
                    <span class="text-2xl">&#x1F3C6;</span>
                    <div>
                        <div class="font-medium">Leaderboard</div>
                        <div class="text-xs text-gray-500">See how you rank</div>
                    </div>
                </a>
            </div>

            @auth
                @if (Auth::user()->is_admin)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-semibold text-lg mb-3">Admin Overview</h3>
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="font-bold">{{ \App\Models\User::count() }}</span>
                                <span class="text-gray-500"> users</span>
                            </div>
                            <div>
                                <span class="font-bold">{{ \App\Models\Submission::count() }}</span>
                                <span class="text-gray-500"> submissions</span>
                            </div>
                            <div>
                                <span class="font-bold">{{ \App\Models\Submission::where('status', \App\Enums\SubmissionStatus::Pending)->count() }}</span>
                                <span class="text-gray-500"> pending</span>
                            </div>
                            <div>
                                <a href="{{ route('admin.problems.index') }}" class="text-indigo-600 hover:text-indigo-900">Go to Admin Panel &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</x-app-layout>

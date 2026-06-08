<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Submissions</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($submissions->isEmpty())
                    <div class="p-6 text-gray-500 text-center">No submissions yet.</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">ID</th>
                                <th class="px-6 py-3 text-left">Problem</th>
                                <th class="px-6 py-3 text-left">Language</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Score</th>
                                <th class="px-6 py-3 text-left">Time</th>
                                <th class="px-6 py-3 text-left">When</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submissions as $submission)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('submissions.show', $submission) }}" class="text-indigo-600 hover:text-indigo-900">#{{ $submission->id }}</a>
                                    </td>
                                    <td class="px-6 py-4">{{ $submission->problem->title }}</td>
                                    <td class="px-6 py-4">{{ $submission->language->name }}</td>
                                    <td class="px-6 py-4">
                                        <span class="font-medium
                                            {{ $submission->status === \App\Enums\SubmissionStatus::Accepted ? 'text-green-600' : 'text-red-600' }}
                                            {{ in_array($submission->status->value, ['pending', 'judging']) ? 'text-yellow-600' : '' }}">
                                            {{ str_replace('_', ' ', ucfirst($submission->status->value)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $submission->score ?? '-' }}</td>
                                    <td class="px-6 py-4">{{ $submission->exec_time ? $submission->exec_time . 'ms' : '-' }}</td>
                                    <td class="px-6 py-4 text-xs">{{ $submission->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div class="mt-4">{{ $submissions->links() }}</div>
        </div>
    </div>
</x-app-layout>

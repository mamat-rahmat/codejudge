<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-6">All Submissions</h1>

            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('status') }}</div>
            @endif

            <div class="bg-white rounded shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Problem</th>
                            <th class="px-4 py-3 text-left">Language</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Time</th>
                            <th class="px-4 py-3 text-left">When</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr class="border-t">
                                <td class="px-4 py-3">#{{ $submission->id }}</td>
                                <td class="px-4 py-3">{{ $submission->user->name }}</td>
                                <td class="px-4 py-3">{{ $submission->problem->title }}</td>
                                <td class="px-4 py-3">{{ $submission->language->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="font-medium {{ $submission->status === \App\Enums\SubmissionStatus::Accepted ? 'text-green-600' : 'text-red-600' }}">
                                        {{ str_replace('_', ' ', ucfirst($submission->status->value)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $submission->exec_time ? $submission->exec_time . 'ms' : '-' }}</td>
                                <td class="px-4 py-3 text-xs">{{ $submission->created_at->diffForHumans() }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.submissions.show', $submission) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                    <form method="POST" action="{{ route('admin.submissions.rejudge', $submission) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-yellow-600 hover:text-yellow-900 ml-2">Rejudge</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $submissions->links() }}</div>
        </div>
    </div>
</x-layouts.admin>

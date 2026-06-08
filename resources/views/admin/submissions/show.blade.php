<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.submissions.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Back to Submissions</a>
            </div>

            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('status') }}</div>
            @endif

            <div class="bg-white rounded shadow p-6 space-y-4">
                <div class="flex justify-between items-start">
                    <h1 class="text-2xl font-bold">Submission #{{ $submission->id }}</h1>
                    <form method="POST" action="{{ route('admin.submissions.rejudge', $submission) }}">
                        @csrf
                        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded text-sm hover:bg-yellow-600">Rejudge</button>
                    </form>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><strong>User:</strong> {{ $submission->user->name }}</div>
                    <div><strong>Language:</strong> {{ $submission->language->name }}</div>
                    <div><strong>Problem:</strong> {{ $submission->problem->title }}</div>
                    <div>
                        <strong>Status:</strong>
                        <span class="font-medium {{ $submission->status === \App\Enums\SubmissionStatus::Accepted ? 'text-green-600' : 'text-red-600' }}">
                            {{ str_replace('_', ' ', ucfirst($submission->status->value)) }}
                        </span>
                    </div>
                    <div><strong>Score:</strong> {{ $submission->score ?? '-' }}</div>
                    <div><strong>Time:</strong> {{ $submission->exec_time ? $submission->exec_time . 'ms' : '-' }}</div>
                </div>

                @if ($submission->compile_output)
                    <div>
                        <h2 class="font-bold mb-2">Compile Output</h2>
                        <pre class="bg-gray-900 text-green-400 p-4 rounded text-xs overflow-x-auto">{{ $submission->compile_output }}</pre>
                    </div>
                @endif

                <div>
                    <h2 class="font-bold mb-2">Submitted Code</h2>
                    <pre class="bg-gray-900 text-green-400 p-4 rounded text-xs overflow-x-auto"><code>{{ $submission->code }}</code></pre>
                </div>

                @if ($submission->judge_log)
                    <div>
                        <h2 class="font-bold mb-2">Test Case Results</h2>
                        <div class="space-y-2">
                            @foreach ($submission->judge_log ?? [] as $i => $result)
                                <div class="border rounded p-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="font-medium">Test Case {{ $i + 1 }}</span>
                                        <span class="{{ ($result['passed'] ?? false) ? 'text-green-600' : 'text-red-600' }}">
                                            {{ ($result['passed'] ?? false) ? 'Passed' : str_replace('_', ' ', ucfirst($result['status'] ?? 'failed')) }}
                                        </span>
                                    </div>
                                    <div class="text-xs mt-1">Time: {{ $result['exec_time'] ?? '-' }}ms</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>

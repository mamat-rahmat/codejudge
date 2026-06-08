<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Submission #{{ $submission->id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('submissions.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; My Submissions</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><strong>Problem:</strong> <a href="{{ route('problems.show', $submission->problem) }}" class="text-indigo-600">{{ $submission->problem->title }}</a></div>
                    <div><strong>Language:</strong> {{ $submission->language->name }}</div>
                    <div>
                        <strong>Status:</strong>
                        <span class="font-medium
                            {{ $submission->status === \App\Enums\SubmissionStatus::Accepted ? 'text-green-600' : '' }}
                            {{ in_array($submission->status->value, ['pending', 'judging']) ? 'text-yellow-600' : '' }}
                            {{ !in_array($submission->status->value, ['pending', 'judging', 'accepted']) ? 'text-red-600' : '' }}">
                            {{ str_replace('_', ' ', ucfirst($submission->status->value)) }}
                        </span>
                    </div>
                    <div><strong>Score:</strong> {{ $submission->score ?? '-' }}</div>
                    <div><strong>Time:</strong> {{ $submission->exec_time ? $submission->exec_time . 'ms' : '-' }}</div>
                    <div><strong>Submitted:</strong> {{ $submission->created_at->format('Y-m-d H:i:s') }}</div>
                </div>

                @if (!in_array($submission->status->value, ['pending', 'judging']))
                    @if ($submission->compile_output)
                        <div>
                            <h3 class="font-bold mb-2">Compile Output</h3>
                            <pre class="bg-gray-900 text-green-400 p-4 rounded text-xs overflow-x-auto">{{ $submission->compile_output }}</pre>
                        </div>
                    @endif

                    @if ($submission->judge_log)
                        <div>
                            <h3 class="font-bold mb-2">Test Case Results</h3>
                            <div class="space-y-2">
                                @foreach ($submission->judge_log as $i => $result)
                                    <div class="border rounded p-3 text-sm">
                                        <div class="flex justify-between">
                                            <span class="font-medium">Test Case {{ $i + 1 }}</span>
                                            <span class="{{ ($result['passed'] ?? false) ? 'text-green-600' : 'text-red-600' }}">
                                                {{ ($result['passed'] ?? false) ? 'Passed' : str_replace('_', ' ', ucfirst($result['status'] ?? 'failed')) }}
                                            </span>
                                        </div>
                                        <div class="text-xs mt-1 text-gray-500">Time: {{ $result['exec_time'] ?? '-' }}ms</div>
                                        @if (!($result['passed'] ?? true) && isset($result['output']) && isset($result['expected']))
                                            <div class="grid grid-cols-2 gap-2 mt-2">
                                                <div>
                                                    <div class="text-xs font-medium">Your output:</div>
                                                    <pre class="bg-red-50 p-2 rounded text-xs mt-1 overflow-x-auto">{{ $result['output'] }}</pre>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-medium">Expected:</div>
                                                    <pre class="bg-green-50 p-2 rounded text-xs mt-1 overflow-x-auto">{{ $result['expected'] }}</pre>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div>
                        <h3 class="font-bold mb-2">Your Code</h3>
                        <pre class="bg-gray-900 text-green-400 p-4 rounded text-xs overflow-x-auto"><code>{{ $submission->code }}</code></pre>
                    </div>
                @else
                    <div class="text-center py-8 text-yellow-600">
                        Judging in progress... <span class="animate-pulse">Please wait.</span>
                        <script>
                            setTimeout(function() { location.reload(); }, 3000);
                        </script>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

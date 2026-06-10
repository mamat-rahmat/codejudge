<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $quiz->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($quiz->description)
                    <p class="text-gray-600 mb-6">{{ $quiz->description }}</p>
                @endif

                <p class="text-sm text-gray-500 mb-6">
                    {{ $quiz->questions->count() }} questions
                    @if ($quiz->time_limit)
                        &middot; {{ $quiz->time_limit }} min
                    @endif
                </p>

                @if ($userAttempts->isNotEmpty())
                    <div class="mb-6">
                        <h3 class="font-semibold text-lg mb-2">Your Previous Attempts</h3>
                        <ul class="space-y-2">
                            @foreach ($userAttempts as $attempt)
                                <li class="text-sm">
                                    <a href="{{ route('quizzes.results', $attempt) }}" class="text-indigo-600 hover:text-indigo-900">
                                        {{ $attempt->created_at->format('M j, Y g:i A') }}
                                        @if ($attempt->score !== null)
                                            - Score: {{ $attempt->score }}
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <a href="{{ route('quizzes.take', $quiz) }}"
                   class="inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    Start Quiz
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

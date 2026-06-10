<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Results: {{ $attempt->quiz->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="text-center">
                    <p class="text-4xl font-bold text-indigo-600">{{ $attempt->score }}</p>
                    <p class="text-gray-500">Total Score</p>
                    <p class="text-sm text-gray-400 mt-2">Completed {{ $attempt->completed_at->format('M j, Y g:i A') }}</p>
                </div>
            </div>

            @foreach ($attempt->quiz->questions as $index => $question)
                @php
                    $answer = $attempt->answers->firstWhere('question_id', $question->id);
                @endphp
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
                    <h3 class="font-semibold text-lg mb-1">Question {{ $index + 1 }}</h3>
                    <p class="text-sm text-gray-500 mb-2">{{ $question->points }} point{{ $question->points !== 1 ? 's' : '' }}</p>
                    <p class="mb-4">{{ $question->question_text }}</p>

                    @if ($question->type->value === 'multiple_choice')
                        <div class="space-y-2">
                            @foreach ($question->options as $option)
                                <div class="p-2 border rounded
                                    {{ $option->is_correct ? 'bg-green-50 border-green-300' : '' }}
                                    {{ $answer && $answer->question_option_id === $option->id && !$option->is_correct ? 'bg-red-50 border-red-300' : '' }}">
                                    <span>{{ $option->option_text }}</span>
                                    @if ($option->is_correct)
                                        <span class="text-green-600 text-sm ml-2">(Correct)</span>
                                    @endif
                                    @if ($answer && $answer->question_option_id === $option->id && !$option->is_correct)
                                        <span class="text-red-600 text-sm ml-2">(Your answer)</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-sm">
                            <p><strong>Your answer:</strong> {{ $answer->given_answer ?? 'No answer' }}</p>
                            <p><strong>Correct answer:</strong>
                                {{ $question->options->firstWhere('is_correct', true)?->option_text ?? 'N/A' }}
                            </p>
                            @if ($answer)
                                <p class="mt-1 {{ $answer->is_correct ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $answer->is_correct ? 'Correct' : 'Incorrect' }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="text-center mt-6">
                <a href="{{ route('quizzes.show', $attempt->quiz) }}" class="text-indigo-600 hover:text-indigo-900">Back to Quiz</a>
            </div>
        </div>
    </div>
</x-app-layout>

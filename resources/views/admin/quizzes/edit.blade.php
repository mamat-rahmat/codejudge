<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('status') }}</div>
            @endif

            <h1 class="text-2xl font-bold mb-6">Edit Quiz: {{ $quiz->title }}</h1>

            <form method="POST" action="{{ route('admin.quizzes.update', $quiz) }}" class="bg-white rounded shadow p-6 mb-8">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium mb-1">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $quiz->title) }}" required
                           class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $quiz->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="time_limit" class="block text-sm font-medium mb-1">Time Limit (minutes) <span class="text-gray-400 font-normal">— optional</span></label>
                    <input type="number" name="time_limit" id="time_limit" value="{{ old('time_limit', $quiz->time_limit) }}" min="1" max="180"
                           class="w-32 border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('time_limit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_published" value="1" {{ $quiz->is_published ? 'checked' : '' }}
                               class="text-indigo-600 rounded">
                        <span class="text-sm">Published</span>
                    </label>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.quizzes.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-900 mr-2">Cancel</a>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update Quiz</button>
                </div>
            </form>

            <h2 class="text-xl font-bold mb-4">Questions</h2>

            @if ($quiz->questions->isNotEmpty())
                <div class="space-y-4 mb-8">
                    @foreach ($quiz->questions as $index => $question)
                        @php
                            $correctIdx = $question->options->search(fn($o) => $o->is_correct);
                            $qdata = [
                                'id' => $question->id,
                                'type' => $question->type->value,
                                'question_text' => $question->question_text,
                                'points' => $question->points,
                                'options' => $question->options->values()->map(fn($o) => [
                                    'text' => $o->option_text,
                                    'is_correct' => $o->is_correct,
                                ]),
                                'correctOption' => $correctIdx !== false ? $correctIdx : 0,
                                'correctAnswer' => $question->options->firstWhere('is_correct', true)?->option_text ?? '',
                            ];
                        @endphp

                        <script id="qdata-{{ $question->id }}" type="application/json">@json($qdata)</script>

                        <div x-data="{
                            editing: false,
                            type: '',
                            questionText: '',
                            points: 1,
                            options: [],
                            correctOption: 0,
                            correctAnswer: '',
                            init() {
                                const d = JSON.parse(document.getElementById('qdata-{{ $question->id }}').textContent);
                                this.type = d.type;
                                this.questionText = d.question_text;
                                this.points = d.points;
                                this.options = d.options;
                                this.correctOption = d.correctOption;
                                this.correctAnswer = d.correctAnswer;
                            }
                        }">
                            <div x-show="!editing" class="bg-white rounded shadow p-4">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-semibold">Question {{ $index + 1 }}</h3>
                                            <span class="text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-600"
                                                  x-text="type === 'multiple_choice' ? 'Multiple Choice' : 'Short Answer'"></span>
                                            <span class="text-xs text-gray-400" x-text="`${points} pt${points !== 1 ? 's' : ''}`"></span>
                                        </div>
                                        <p class="mt-1" x-text="questionText"></p>
                                    </div>
                                    <div class="flex gap-2 ml-4">
                                        <button @click="editing = true" type="button" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                                        <form method="POST" action="{{ route('admin.quizzes.questions.destroy', [$quiz, $question]) }}"
                                              onsubmit="return confirm('Delete this question?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                        </form>
                                    </div>
                                </div>

                                <template x-if="type === 'multiple_choice'">
                                    <ul class="mt-2 space-y-1">
                                        <template x-for="(option, i) in options" :key="i">
                                            <li class="text-sm" :class="option.is_correct ? 'text-green-700 font-medium' : ''">
                                                <span x-text="option.is_correct ? '\u2713' : '\u25CB'"></span>
                                                <span x-text="option.text"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </template>
                                <template x-if="type === 'short_answer'">
                                    <p class="mt-2 text-sm">
                                        <strong>Answer:</strong> <span x-text="correctAnswer"></span>
                                    </p>
                                </template>
                            </div>

                            <div x-show="editing" class="bg-white rounded shadow p-4 border-2 border-indigo-200">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-semibold">Edit Question {{ $index + 1 }}</h3>
                                    <button @click="editing = false" type="button" class="text-gray-500 hover:text-gray-700 text-sm">Cancel</button>
                                </div>

                                <form method="POST" action="{{ route('admin.quizzes.questions.update', [$quiz, $question]) }}">
                                    @csrf @method('PUT')

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium mb-1">Question Type</label>
                                        <select x-model="type" name="type" required
                                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="multiple_choice">Multiple Choice</option>
                                            <option value="short_answer">Short Answer</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium mb-1">Question Text</label>
                                        <textarea x-model="questionText" name="question_text" rows="3" required
                                                  class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-medium mb-1">Points</label>
                                        <input type="number" x-model="points" name="points" min="1" required
                                               class="w-24 border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>

                                    <div x-show="type === 'multiple_choice'" class="mb-4">
                                        <label class="block text-sm font-medium mb-2">Options</label>
                                        <template x-for="(option, i) in options" :key="i">
                                            <div class="flex items-center gap-2 mb-2">
                                                <input type="text" x-model="options[i].text" :name="`options[${i}][text]`" required
                                                       class="flex-1 border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                                <label class="flex items-center gap-1 text-sm whitespace-nowrap">
                                                    <input type="radio" x-model="correctOption" :value="i" name="correct_option" class="text-indigo-600">
                                                    Correct
                                                </label>
                                                <button type="button" @click="options.splice(i, 1); if (correctOption >= options.length) correctOption = options.length - 1"
                                                        class="text-red-500 hover:text-red-700 text-sm" x-show="options.length > 2">x</button>
                                            </div>
                                        </template>
                                        <button type="button" @click="options.push({ text: '', is_correct: false })"
                                                class="text-sm text-indigo-600 hover:text-indigo-900 mt-1">+ Add Option</button>
                                    </div>

                                    <div x-show="type === 'short_answer'" class="mb-4">
                                        <label class="block text-sm font-medium mb-1">Correct Answer</label>
                                        <input type="text" x-model="correctAnswer" name="correct_answer"
                                               class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                                    </div>

                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="editing = false" class="px-4 py-2 text-gray-600 hover:text-gray-900">Cancel</button>
                                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Save Question</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 mb-8">No questions yet. Add one below.</p>
            @endif

            <h2 class="text-xl font-bold mb-4">Add Question</h2>

            <form method="POST" action="{{ route('admin.quizzes.questions.store', $quiz) }}" class="bg-white rounded shadow p-6"
                  x-data="{ type: 'multiple_choice', options: [{ text: '' }, { text: '' }], correctOption: 0 }">
                @csrf

                <div class="mb-4">
                    <label for="type" class="block text-sm font-medium mb-1">Question Type</label>
                    <select name="type" id="type" x-model="type" required
                            class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="short_answer">Short Answer</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="question_text" class="block text-sm font-medium mb-1">Question Text</label>
                    <textarea name="question_text" id="question_text" rows="3" required
                              class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('question_text') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="points" class="block text-sm font-medium mb-1">Points</label>
                    <input type="number" name="points" id="points" value="{{ old('points', 1) }}" min="1" required
                           class="w-24 border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div x-show="type === 'multiple_choice'" class="mb-4">
                    <label class="block text-sm font-medium mb-2">Options</label>
                    <template x-for="(option, i) in options" :key="i">
                        <div class="flex items-center gap-2 mb-2">
                            <input type="text" x-model="options[i].text" :name="`options[${i}][text]`" placeholder="Option text" required
                                   class="flex-1 border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <label class="flex items-center gap-1 text-sm whitespace-nowrap">
                                <input type="radio" x-model="correctOption" :value="i" name="correct_option" class="text-indigo-600">
                                Correct
                            </label>
                            <button type="button" @click="options.splice(i, 1); if (correctOption >= options.length) correctOption = options.length - 1"
                                    class="text-red-500 hover:text-red-700 text-sm" x-show="options.length > 2">x</button>
                        </div>
                    </template>
                    <button type="button" @click="options.push({ text: '' })"
                            class="text-sm text-indigo-600 hover:text-indigo-900 mt-1">+ Add Option</button>
                </div>

                <div x-show="type === 'short_answer'" class="mb-4">
                    <label for="correct_answer" class="block text-sm font-medium mb-1">Correct Answer</label>
                    <input type="text" name="correct_answer" id="correct_answer" value="{{ old('correct_answer') }}"
                           class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add Question</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>

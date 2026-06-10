<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $quiz->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @php $totalQuestions = $quiz->questions->count(); @endphp

            <form method="POST" action="{{ route('quizzes.submit', $quiz) }}"
                  x-data="{
                    currentQuestion: 0,
                    saved: {},
                    selectedOptions: {},
                    textAnswers: {},
                    totalQuestions: {{ $totalQuestions }},
                    @if ($quiz->time_limit)
                    remaining: {{ $quiz->time_limit * 60 }},
                    expired: false,
                    startTime: 0,
                    @endif

                    @if ($quiz->time_limit)
                    init() {
                        this.startTime = Date.now();
                        this.$refs.startedAt.value = this.startTime.toString();
                        this.tick();
                    },
                    tick() {
                        const elapsed = Math.floor((Date.now() - this.startTime) / 1000);
                        this.remaining = Math.max(0, {{ $quiz->time_limit * 60 }} - elapsed);
                        if (this.remaining <= 0) {
                            this.expired = true;
                            this.$el.querySelector('.submit-btn').click();
                            return;
                        }
                        setTimeout(() => this.tick(), 1000);
                    },
                    formatTime(s) {
                        const m = Math.floor(s / 60);
                        const sec = s % 60;
                        return `${m}:${sec.toString().padStart(2, '0')}`;
                    },
                    @endif

                    next() {
                        if (this.currentQuestion < this.totalQuestions - 1) this.currentQuestion++;
                    },
                    prev() {
                        if (this.currentQuestion > 0) this.currentQuestion--;
                    },
                    goTo(i) {
                        this.currentQuestion = i;
                    },
                    selectOption(index, optionId) {
                        this.selectedOptions[index] = optionId;
                        delete this.saved[index];
                    },
                    updateText(index, value) {
                        if (value.trim() !== '') {
                            this.textAnswers[index] = value;
                        } else {
                            delete this.textAnswers[index];
                        }
                        delete this.saved[index];
                    },
                    saveCurrent() {
                        const hasValue = this.selectedOptions[this.currentQuestion] !== undefined
                            || (this.textAnswers[this.currentQuestion] !== undefined && this.textAnswers[this.currentQuestion].trim() !== '');
                        if (hasValue) {
                            this.saved[this.currentQuestion] = true;
                        }
                    },
                    saveAll() {
                        for (let i = 0; i < this.totalQuestions; i++) {
                            if (this.selectedOptions[i] !== undefined
                                || (this.textAnswers[i] !== undefined && this.textAnswers[i].trim() !== '')) {
                                this.saved[i] = true;
                            }
                        }
                    }
                  }">
                @csrf

                @if ($quiz->time_limit)
                    <input type="hidden" name="started_at" x-ref="startedAt" value="">

                    <div x-show="!expired"
                         class="sticky top-0 z-50 bg-indigo-600 text-white px-4 py-2 rounded-b-lg text-center text-sm font-medium shadow-lg mb-4 transition-colors duration-500"
                         :class="{ 'bg-red-600': remaining < 60 }">
                        Time remaining: <span x-text="formatTime(remaining)"></span>
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm text-gray-500 font-medium" x-text="`Question ${currentQuestion + 1} of ${totalQuestions}`"></span>
                        <span class="text-sm text-gray-400" x-text="`${Object.keys(saved).length} of ${totalQuestions} saved`"></span>
                    </div>

                    <div class="flex flex-wrap gap-2 justify-center">
                        <template x-for="(q, i) in Array(totalQuestions).fill(0)" :key="i">
                            <button type="button"
                                    @click="goTo(i)"
                                    class="w-9 h-9 rounded-full text-sm font-medium transition-colors duration-150 border-2"
                                    :class="{
                                        'bg-indigo-600 text-white border-indigo-600': currentQuestion === i,
                                        'bg-green-500 text-white border-green-500': saved[i] && currentQuestion !== i,
                                        'bg-white text-gray-500 border-gray-300 hover:border-gray-400': !saved[i] && currentQuestion !== i
                                    }"
                                    x-text="i + 1">
                            </button>
                        </template>
                    </div>
                </div>

                @foreach ($quiz->questions as $index => $question)
                    <div x-show="currentQuestion === {{ $index }}" x-cloak
                         class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs font-medium px-2 py-0.5 rounded bg-indigo-100 text-indigo-700">
                                {{ $question->type->value === 'multiple_choice' ? 'Multiple Choice' : 'Short Answer' }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $question->points }} pt{{ $question->points !== 1 ? 's' : '' }}</span>
                        </div>
                        <h3 class="font-semibold text-lg mb-4">{{ $question->question_text }}</h3>

                        @if ($question->type->value === 'multiple_choice')
                            <div class="space-y-2">
                                @foreach ($question->options as $option)
                                    <label class="flex items-center gap-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition-colors"
                                           :class="{ 'ring-2 ring-indigo-500 border-indigo-500 bg-indigo-50': selectedOptions[{{ $index }}] === '{{ $option->id }}' }">
                                        <input type="radio"
                                               name="answers[{{ $question->id }}][option_id]"
                                               value="{{ $option->id }}"
                                               class="text-indigo-600 mt-0.5"
                                               @change="selectOption({{ $index }}, '{{ $option->id }}')">
                                        <span>{{ $option->option_text }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <input type="text"
                                   name="answers[{{ $question->id }}][text]"
                                   placeholder="Type your answer..."
                                   class="w-full border-gray-300 rounded-lg px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500"
                                   x-model="textAnswers[{{ $index }}]"
                                   @input="updateText({{ $index }}, $event.target.value)">
                        @endif

                        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                            <button type="button"
                                    @click="saveCurrent()"
                                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors"
                                    :class="{
                                        'bg-green-600 text-white hover:bg-green-700': saved[currentQuestion],
                                        'bg-indigo-600 text-white hover:bg-indigo-700': !saved[currentQuestion] && (selectedOptions[currentQuestion] !== undefined || (textAnswers[currentQuestion] !== undefined && textAnswers[currentQuestion].trim() !== '')),
                                        'bg-gray-100 text-gray-400 cursor-not-allowed': !saved[currentQuestion] && selectedOptions[currentQuestion] === undefined && (textAnswers[currentQuestion] === undefined || textAnswers[currentQuestion].trim() === '')
                                    }"
                                    :disabled="selectedOptions[currentQuestion] === undefined && (textAnswers[currentQuestion] === undefined || textAnswers[currentQuestion].trim() === '')">
                                <span x-text="saved[currentQuestion] ? 'Saved' : 'Save Answer'"></span>
                            </button>
                            <span x-show="saved[currentQuestion]"
                                  class="text-xs text-green-600 font-medium">Answer saved</span>
                            <span x-show="!saved[currentQuestion] && (selectedOptions[currentQuestion] !== undefined || (textAnswers[currentQuestion] !== undefined && textAnswers[currentQuestion].trim() !== ''))"
                                  class="text-xs text-amber-600 font-medium">Not yet saved</span>
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center justify-between bg-white rounded-lg shadow-sm p-4">
                    <button type="button"
                            @click="prev()"
                            x-show="currentQuestion > 0"
                            class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        &larr; Previous
                    </button>

                    <span x-show="currentQuestion > 0" class="text-sm text-gray-400 mx-4" x-text="`Question ${currentQuestion + 1}`"></span>

                    <div class="ml-auto flex gap-3">
                        <button type="button"
                                @click="next()"
                                x-show="currentQuestion < totalQuestions - 1"
                                class="px-5 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors">
                            Next &rarr;
                        </button>

                        <button type="submit"
                                @click="saveAll()"
                                x-show="currentQuestion === totalQuestions - 1"
                                class="submit-btn px-6 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                            Submit Quiz
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>

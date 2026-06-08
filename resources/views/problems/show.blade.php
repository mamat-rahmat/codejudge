<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $problem->title }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-2 py-1 rounded text-xs font-medium capitalize
                            {{ $problem->difficulty->value === 'easy' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $problem->difficulty->value === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $problem->difficulty->value === 'hard' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $problem->difficulty->value }}
                        </span>
                        <span class="text-xs text-gray-500">Time: {{ $problem->time_limit }}s | Memory: {{ $problem->memory_limit }}MB</span>
                    </div>
                    <div class="prose prose-sm max-w-none">
                        {!! str($problem->description)->markdown() !!}
                    </div>
                </div>

                @if ($problem->sampleTestCases->isNotEmpty())
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="font-bold mb-3">Sample Test Cases</h3>
                        @foreach ($problem->sampleTestCases as $i => $tc)
                            <div class="mb-4">
                                <div class="text-xs font-medium text-gray-500 mb-1">Sample {{ $i + 1 }}</div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <div class="text-xs font-medium mb-1">Input:</div>
                                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto">{{ $tc->input }}</pre>
                                    </div>
                                    <div>
                                        <div class="text-xs font-medium mb-1">Output:</div>
                                        <pre class="bg-gray-100 p-2 rounded text-xs overflow-x-auto">{{ $tc->expected_output }}</pre>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form method="POST" action="{{ route('problems.submit', $problem) }}" id="submit-form">
                        @csrf
                        <div class="mb-3 flex items-center justify-between">
                            <select name="language_id" id="language-select" class="border rounded px-3 py-1.5 text-sm">
                                @foreach ($languages as $lang)
                                    <option value="{{ $lang->id }}" data-mode="{{ $lang->slug === 'python' ? 'python' : 'cpp' }}">{{ $lang->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-1.5 rounded text-sm hover:bg-indigo-700">Submit</button>
                        </div>

                        <div id="editor-container" class="border rounded" style="height: 500px;"></div>
                        <textarea name="code" id="code-textarea" class="hidden"></textarea>

                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        @error('language_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </form>
                </div>
            </div>
        </div>
    </div>

    @vite(['resources/js/editor.js'])
</x-app-layout>

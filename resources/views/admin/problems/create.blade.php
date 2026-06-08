<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-6">Create Problem</h1>

            <form method="POST" action="{{ route('admin.problems.store') }}" class="bg-white rounded shadow p-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full border rounded px-3 py-2">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description (Markdown)</label>
                    <textarea name="description" rows="10" required class="w-full border rounded px-3 py-2 font-mono text-sm">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Difficulty</label>
                        <select name="difficulty" class="w-full border rounded px-3 py-2">
                            <option value="easy" @selected(old('difficulty') === 'easy')>Easy</option>
                            <option value="medium" @selected(old('difficulty') === 'medium')>Medium</option>
                            <option value="hard" @selected(old('difficulty') === 'hard')>Hard</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Time Limit (seconds)</label>
                        <input type="number" step="0.01" name="time_limit" value="{{ old('time_limit', 2) }}" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Memory Limit (MB)</label>
                        <input type="number" name="memory_limit" value="{{ old('memory_limit', 256) }}" class="w-full border rounded px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published'))>
                        <span class="text-sm font-medium">Publish immediately</span>
                    </label>
                </div>

                <div x-data="{ cases: [{ input: '', output: '', is_sample: true }] }">
                    <label class="block text-sm font-medium mb-2">Test Cases</label>
                    <template x-for="(tc, i) in cases" :key="i">
                        <div class="border rounded p-4 mb-3 space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm font-medium" x-text="'Test Case ' + (i + 1)"></span>
                                <button type="button" @click="cases.splice(i, 1)" class="text-red-500 text-sm" x-show="cases.length > 1">Remove</button>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-xs">Input</label>
                                    <textarea x-model="tc.input" :name="'test_cases[' + i + '][input]'" rows="3" class="w-full border rounded px-2 py-1 text-xs font-mono" required></textarea>
                                </div>
                                <div>
                                    <label class="text-xs">Expected Output</label>
                                    <textarea x-model="tc.output" :name="'test_cases[' + i + '][output]'" rows="3" class="w-full border rounded px-2 py-1 text-xs font-mono" required></textarea>
                                </div>
                            </div>
                            <label class="flex items-center gap-1 text-xs">
                                <input type="checkbox" x-model="tc.is_sample" :name="'test_cases[' + i + '][is_sample]'" value="1">
                                Sample (visible to users)
                            </label>
                        </div>
                    </template>
                    <button type="button" @click="cases.push({ input: '', output: '', is_sample: false })" class="text-indigo-600 text-sm">+ Add Test Case</button>
                    @error('test_cases') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Create</button>
                    <a href="{{ route('admin.problems.index') }}" class="px-6 py-2 border rounded hover:bg-gray-50">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</x-layouts.admin>

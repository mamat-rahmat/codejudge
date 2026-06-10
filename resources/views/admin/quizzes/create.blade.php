<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-6">Create Quiz</h1>

            <form method="POST" action="{{ route('admin.quizzes.store') }}" class="bg-white rounded shadow p-6">
                @csrf

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium mb-1">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                           class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="time_limit" class="block text-sm font-medium mb-1">Time Limit (minutes) <span class="text-gray-400 font-normal">— optional</span></label>
                    <input type="number" name="time_limit" id="time_limit" value="{{ old('time_limit') }}" min="1" max="180"
                           class="w-32 border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('time_limit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                               class="text-indigo-600 rounded">
                        <span class="text-sm">Publish immediately</span>
                    </label>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.quizzes.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-900 mr-2">Cancel</a>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Create Quiz</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>

<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Quizzes</h1>
                <a href="{{ route('admin.quizzes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Create Quiz</a>
            </div>

            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('status') }}</div>
            @endif

            <div class="bg-white rounded shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Title</th>
                            <th class="px-4 py-3 text-left">Questions</th>
                            <th class="px-4 py-3 text-left">Author</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quizzes as $quiz)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $quiz->title }}</td>
                                <td class="px-4 py-3">{{ $quiz->questions_count }}</td>
                                <td class="px-4 py-3">{{ $quiz->author->name }}</td>
                                <td class="px-4 py-3">
                                    @if ($quiz->is_published)
                                        <span class="text-green-600">Published</span>
                                    @else
                                        <span class="text-yellow-600">Draft</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 flex gap-2">
                                    <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <form method="POST" action="{{ route('admin.quizzes.toggle-publish', $quiz) }}">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-900">
                                            {{ $quiz->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}" onsubmit="return confirm('Delete this quiz?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $quizzes->links() }}</div>
        </div>
    </div>
</x-layouts.admin>

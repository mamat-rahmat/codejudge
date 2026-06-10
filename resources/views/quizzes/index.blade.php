<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Quizzes</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($quizzes->isEmpty())
                    <div class="p-6 text-gray-500 text-center">No quizzes published yet.</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">Title</th>
                                <th class="px-6 py-3 text-left">Questions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($quizzes as $quiz)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('quizzes.show', $quiz) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            {{ $quiz->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">{{ $quiz->questions_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div class="mt-4">{{ $quizzes->links() }}</div>
        </div>
    </div>
</x-app-layout>

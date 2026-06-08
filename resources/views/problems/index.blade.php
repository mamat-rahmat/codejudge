<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Problems</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($problems->isEmpty())
                    <div class="p-6 text-gray-500 text-center">No problems published yet.</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">Title</th>
                                <th class="px-6 py-3 text-left">Difficulty</th>
                                <th class="px-6 py-3 text-left">Test Cases</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($problems as $problem)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('problems.show', $problem) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            {{ $problem->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 capitalize">
                                        <span class="px-2 py-1 rounded text-xs font-medium
                                            {{ $problem->difficulty->value === 'easy' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $problem->difficulty->value === 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $problem->difficulty->value === 'hard' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ $problem->difficulty->value }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $problem->test_cases_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div class="mt-4">{{ $problems->links() }}</div>
        </div>
    </div>
</x-app-layout>

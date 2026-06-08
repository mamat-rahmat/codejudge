<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Leaderboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @if ($leaderboard->isEmpty())
                    <div class="p-6 text-gray-500 text-center">No submissions yet. Be the first!</div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left w-12">#</th>
                                <th class="px-6 py-3 text-left">User</th>
                                <th class="px-6 py-3 text-center">Solved</th>
                                <th class="px-6 py-3 text-right">Total Time (ms)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($leaderboard as $i => $entry)
                                <tr class="border-t hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold {{ $i === 0 ? 'text-yellow-500' : ($i === 1 ? 'text-gray-400' : ($i === 2 ? 'text-amber-700' : '')) }}">
                                        {{ $i + 1 }}
                                    </td>
                                    <td class="px-6 py-4">{{ $entry->name }}</td>
                                    <td class="px-6 py-4 text-center font-medium">{{ $entry->solved_count }}</td>
                                    <td class="px-6 py-4 text-right">{{ number_format($entry->total_time, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

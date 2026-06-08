<x-layouts.admin>
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-6">Languages</h1>

            @if (session('status'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('status') }}</div>
            @endif

            <div class="bg-white rounded shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Slug</th>
                            <th class="px-4 py-3 text-left">Docker Image</th>
                            <th class="px-4 py-3 text-left">Active</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($languages as $language)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $language->name }}</td>
                                <td class="px-4 py-3">{{ $language->slug }}</td>
                                <td class="px-4 py-3 text-xs font-mono">{{ $language->docker_image }}</td>
                                <td class="px-4 py-3">
                                    @if ($language->is_active)
                                        <span class="text-green-600">Yes</span>
                                    @else
                                        <span class="text-red-600">No</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.languages.toggle-active', $language) }}">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:text-indigo-900">
                                            {{ $language->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>

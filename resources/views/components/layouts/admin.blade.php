<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }} - Admin</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <nav class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center gap-8">
                            <a href="{{ route('admin.problems.index') }}" class="font-bold text-lg">Admin Panel</a>
                            <div class="flex gap-4 text-sm">
                                <a href="{{ route('admin.problems.index') }}" class="hover:text-indigo-600">Problems</a>
                                <a href="{{ route('admin.quizzes.index') }}" class="hover:text-indigo-600">Quizzes</a>
                                <a href="{{ route('admin.languages.index') }}" class="hover:text-indigo-600">Languages</a>
                                <a href="{{ route('admin.submissions.index') }}" class="hover:text-indigo-600">Submissions</a>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <a href="{{ route('problems.index') }}">View Site</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="hover:text-red-600">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>

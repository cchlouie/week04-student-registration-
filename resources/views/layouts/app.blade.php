<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Student Registration System')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-pink-50 text-gray-900 antialiased dark:bg-gray-950 dark:text-pink-50">
        <div class="flex min-h-screen flex-col">
            <header class="border-b border-pink-200 bg-white dark:border-pink-900/40 dark:bg-gray-900">
                <div class="mx-auto flex max-w-4xl items-center justify-between px-6 py-4">
                    <a href="{{ route('students.create') }}" class="text-lg font-bold text-pink-600 dark:text-pink-300">
                        College of Computer Studies
                    </a>
                    <nav class="flex gap-2 text-sm font-medium">
                        <a href="{{ route('students.create') }}" class="rounded-full px-4 py-1.5 text-pink-700 transition hover:bg-pink-100 dark:text-pink-200 dark:hover:bg-pink-900/40">Register</a>
                        <a href="{{ route('students.index') }}" class="rounded-full px-4 py-1.5 text-pink-700 transition hover:bg-pink-100 dark:text-pink-200 dark:hover:bg-pink-900/40">Students</a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto w-full max-w-4xl flex-1 px-6 py-10">
                @if (session('success'))
                    <div class="mb-6 rounded-lg border border-pink-300 bg-pink-100 px-4 py-3 text-sm font-medium text-pink-800 dark:border-pink-800 dark:bg-pink-950/60 dark:text-pink-100" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-pink-200 bg-white py-6 text-center text-sm text-pink-700 dark:border-pink-900/40 dark:bg-gray-900 dark:text-pink-300">
                Student Registration System &mdash; ITST 302 Mini Project 03
            </footer>
        </div>
    </body>
</html>

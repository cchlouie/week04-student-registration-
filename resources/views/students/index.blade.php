@extends('layouts.app')

@section('title', 'Registered Students')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-pink-700 dark:text-pink-200">Registered Students</h1>
        <a href="{{ route('students.create') }}" class="rounded-md bg-pink-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700">
            + Register Student
        </a>
    </div>

    @if ($students->isEmpty())
        <div class="mt-8 rounded-xl border border-dashed border-pink-300 bg-white p-12 text-center text-sm text-pink-700 dark:border-pink-800 dark:bg-gray-900 dark:text-pink-300">
            No students have registered yet.
        </div>
    @else
        <div class="mt-6 overflow-hidden rounded-xl border border-pink-200 bg-white shadow-sm dark:border-pink-900/40 dark:bg-gray-900">
            <ul class="divide-y divide-pink-200 dark:divide-pink-900/40">
                @foreach ($students as $student)
                    <li>
                        <a href="{{ route('students.show', $student) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-pink-50 dark:hover:bg-gray-800">
                            <img
                                src="{{ asset('storage/' . $student->profile_picture) }}"
                                alt="Profile picture of {{ $student->full_name }}"
                                class="h-10 w-10 rounded-full border border-pink-300 object-cover dark:border-pink-700"
                            >
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-gray-900 dark:text-pink-50">{{ $student->full_name }}</p>
                                <p class="truncate text-xs text-pink-700 dark:text-pink-400">{{ $student->student_id }} &middot; {{ $student->program->name }}</p>
                            </div>
                            <span class="text-xs text-pink-600 dark:text-pink-400">View &rarr;</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-6">
            {{ $students->links() }}
        </div>
    @endif
@endsection

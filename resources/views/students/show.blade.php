@extends('layouts.app')

@section('title', $student->full_name . ' — Student Profile')

@section('content')
    <div class="overflow-hidden rounded-xl border border-pink-200 bg-white shadow-sm dark:border-pink-900/40 dark:bg-gray-900">
        <div class="flex flex-col items-center gap-6 border-b border-pink-200 bg-pink-50 p-8 sm:flex-row dark:border-pink-900/40 dark:bg-gray-800">
            <img
                src="{{ asset('storage/' . $student->profile_picture) }}"
                alt="Profile picture of {{ $student->full_name }}"
                class="h-32 w-32 rounded-full border-2 border-pink-300 object-cover shadow-sm dark:border-pink-700"
            >
            <div class="text-center sm:text-left">
                <h1 class="text-2xl font-bold text-pink-700 dark:text-pink-200">{{ $student->full_name }}</h1>
                <p class="text-sm text-pink-800 dark:text-pink-300">{{ $student->student_id }}</p>
                <p class="mt-1 text-sm text-pink-800 dark:text-pink-300">{{ $student->program->name }} &middot; {{ $student->yearLevel->name }}</p>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-x-8 gap-y-6 p-8 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-400">Email Address</dt>
                <dd class="mt-1 text-sm">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-400">Mobile Number</dt>
                <dd class="mt-1 text-sm">{{ $student->mobile_number }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-400">Date of Birth</dt>
                <dd class="mt-1 text-sm">{{ $student->date_of_birth->format('F j, Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-400">Gender</dt>
                <dd class="mt-1 text-sm">{{ $student->gender->name }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-400">Address</dt>
                <dd class="mt-1 text-sm">{{ $student->address }}</dd>
            </div>
        </dl>

        <div class="flex justify-between border-t border-pink-200 px-8 py-6 dark:border-pink-900/40">
            <a href="{{ route('students.index') }}" class="text-sm font-medium text-pink-700 hover:text-pink-800 dark:text-pink-300 dark:hover:text-pink-200">
                &larr; View all students
            </a>
            <a href="{{ route('students.create') }}" class="text-sm font-medium text-pink-700 hover:text-pink-800 dark:text-pink-300 dark:hover:text-pink-200">
                Register another student
            </a>
        </div>
    </div>
@endsection

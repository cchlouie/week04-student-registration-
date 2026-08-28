@extends('layouts.app')

@section('title', 'Register a Student')

@section('content')
    <div class="rounded-xl border border-pink-200 bg-white p-8 shadow-sm dark:border-pink-900/40 dark:bg-gray-900">
        <h1 class="text-2xl font-bold text-pink-700 dark:text-pink-200">Student Registration</h1>
        <p class="mt-1 text-sm text-pink-800 dark:text-pink-300">
            Fields marked with <span class="text-rose-600 dark:text-rose-400">*</span> are required.
        </p>

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200" role="alert">
                <p class="font-semibold">Please fix the following errors:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
            @csrf

            <fieldset class="space-y-4">
                <legend class="text-sm font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-300">Identification</legend>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-field name="student_id" label="Student ID" required />
                    <x-field name="email" type="email" label="Email Address" required />
                </div>
            </fieldset>

            <fieldset class="space-y-4">
                <legend class="text-sm font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-300">Personal Information</legend>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <x-field name="first_name" label="First Name" required />
                    <x-field name="middle_name" label="Middle Name" />
                    <x-field name="last_name" label="Last Name" required />
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <x-field name="mobile_number" type="tel" label="Mobile Number" required />
                    <x-field name="date_of_birth" type="date" label="Date of Birth" required />
                    <x-select-field name="gender" label="Gender" required :options="$genders" />
                </div>
                <x-textarea-field name="address" label="Address" required />
            </fieldset>

            <fieldset class="space-y-4">
                <legend class="text-sm font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-300">Academic Information</legend>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-select-field name="program" label="Program" required :options="$programs" />
                    <x-select-field name="year_level" label="Year Level" required :options="$yearLevels" />
                </div>
            </fieldset>

            <fieldset class="space-y-4">
                <legend class="text-sm font-semibold uppercase tracking-wide text-pink-700 dark:text-pink-300">Profile Picture</legend>
                <div>
                    <label for="profile_picture" class="block text-sm font-medium text-pink-800 dark:text-pink-200">
                        Profile Picture <span class="text-rose-600 dark:text-rose-400">*</span>
                    </label>
                    <input
                        type="file"
                        id="profile_picture"
                        name="profile_picture"
                        accept="image/png,image/jpeg"
                        required
                        class="mt-1 block w-full text-sm text-pink-800 file:mr-4 file:rounded-md file:border-0 file:bg-pink-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-pink-700 hover:file:bg-pink-200 dark:text-pink-200 dark:file:bg-pink-900/40 dark:file:text-pink-200"
                    >
                    <p class="mt-1 text-xs text-pink-700 dark:text-pink-400">JPG or PNG, up to 2MB.</p>
                    @error('profile_picture')
                        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            <div class="flex justify-end border-t border-pink-200 pt-6 dark:border-pink-900/40">
                <button type="submit" class="rounded-md bg-pink-600 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-400 focus:ring-offset-2">
                    Register Student
                </button>
            </div>
        </form>
    </div>
@endsection

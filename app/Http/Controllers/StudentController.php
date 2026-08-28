<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Gender;
use App\Models\Program;
use App\Models\Student;
use App\Models\YearLevel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudentController extends Controller
{
    /**
     * Display a listing of registered students.
     */
    public function index(): View
    {
        $students = Student::with(['gender', 'program', 'yearLevel'])->latest()->paginate(10);

        return view('students.index', ['students' => $students]);
    }

    /**
     * Show the student registration form.
     */
    public function create(): View
    {
        return view('students.create', [
            'genders' => Gender::orderBy('name')->pluck('name'),
            'programs' => Program::orderBy('name')->pluck('name'),
            'yearLevels' => YearLevel::orderBy('sort_order')->pluck('name'),
        ]);
    }

    /**
     * Store a newly registered student.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');

        $student = Student::create([
            ...$request->safe()->except(['profile_picture', 'gender', 'program', 'year_level']),
            'gender_id' => Gender::where('name', $request->validated('gender'))->value('id'),
            'program_id' => Program::where('name', $request->validated('program'))->value('id'),
            'year_level_id' => YearLevel::where('name', $request->validated('year_level'))->value('id'),
            'profile_picture' => $path,
        ]);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student registered successfully!');
    }

    /**
     * Display the registered student's profile.
     */
    public function show(Student $student): View
    {
        $student->load(['gender', 'program', 'yearLevel']);

        return view('students.show', ['student' => $student]);
    }
}

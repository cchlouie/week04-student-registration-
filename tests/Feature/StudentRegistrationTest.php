<?php

use App\Models\Student;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function validStudentPayload(array $overrides = []): array
{
    return array_merge([
        'student_id' => '23-0001-001',
        'first_name' => 'Juan',
        'middle_name' => 'Santos',
        'last_name' => 'Dela Cruz',
        'email' => 'juan.delacruz@example.com',
        'mobile_number' => '09171234567',
        'date_of_birth' => '2002-05-14',
        'gender' => 'Male',
        'program' => 'BS Computer Science',
        'year_level' => '2nd Year',
        'address' => '123 Rizal Street, Manila',
        'profile_picture' => UploadedFile::fake()->image('profile.jpg'),
    ], $overrides);
}

beforeEach(function () {
    // Registration validates gender/program/year level against these lookup
    // tables, so every test needs the same reference data the app seeds.
    $this->seed();
});

test('the registration form renders with options from the database', function () {
    $response = $this->get(route('students.create'));

    $response->assertOk();
    $response->assertViewIs('students.create');
    $response->assertSee('Student Registration');
    $response->assertSee('BS Computer Science');
    $response->assertSee('2nd Year');
});

test('a student can register with valid data', function () {
    Storage::fake('public');

    $response = $this->post(route('students.store'), validStudentPayload());

    $student = Student::sole();

    $response->assertRedirect(route('students.show', $student));
    $response->assertSessionHas('success', 'Student registered successfully!');

    expect($student)
        ->student_id->toBe('23-0001-001')
        ->email->toBe('juan.delacruz@example.com');
    expect($student->gender->name)->toBe('Male');
    expect($student->program->name)->toBe('BS Computer Science');
    expect($student->yearLevel->name)->toBe('2nd Year');

    Storage::disk('public')->assertExists($student->profile_picture);
});

test('registration fails when required fields are missing', function () {
    $response = $this->post(route('students.store'), []);

    $response->assertSessionHasErrors([
        'student_id',
        'first_name',
        'last_name',
        'email',
        'mobile_number',
        'date_of_birth',
        'gender',
        'program',
        'year_level',
        'address',
        'profile_picture',
    ]);

    expect(Student::count())->toBe(0);
});

test('registration allows an empty middle name', function () {
    Storage::fake('public');

    $this->post(route('students.store'), validStudentPayload(['middle_name' => '']));

    $this->assertDatabaseHas('students', ['middle_name' => null]);
});

test('registration rejects a duplicate student id', function () {
    Storage::fake('public');
    Student::factory()->create(['student_id' => '23-0001-001']);

    $response = $this->post(route('students.store'), validStudentPayload(['email' => 'another@example.com']));

    $response->assertSessionHasErrors('student_id');
});

test('registration rejects a duplicate email', function () {
    Storage::fake('public');
    Student::factory()->create(['email' => 'juan.delacruz@example.com']);

    $response = $this->post(route('students.store'), validStudentPayload(['student_id' => '23-0001-002']));

    $response->assertSessionHasErrors('email');
});

test('registration rejects a non-numeric mobile number', function () {
    $response = $this->post(route('students.store'), validStudentPayload(['mobile_number' => 'not-a-number']));

    $response->assertSessionHasErrors('mobile_number');
});

test('registration rejects a gender that does not exist in the database', function () {
    $response = $this->post(route('students.store'), validStudentPayload(['gender' => 'Robot']));

    $response->assertSessionHasErrors('gender');
});

test('registration rejects a program that does not exist in the database', function () {
    $response = $this->post(route('students.store'), validStudentPayload(['program' => 'BS Astrology']));

    $response->assertSessionHasErrors('program');
});

test('registration rejects a non-image profile picture', function () {
    $response = $this->post(route('students.store'), validStudentPayload([
        'profile_picture' => UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf'),
    ]));

    $response->assertSessionHasErrors('profile_picture');
});

test('registration rejects a profile picture over the size limit', function () {
    $response = $this->post(route('students.store'), validStudentPayload([
        'profile_picture' => UploadedFile::fake()->image('profile.jpg')->size(3000),
    ]));

    $response->assertSessionHasErrors('profile_picture');
});

test('a registered student profile can be viewed', function () {
    $student = Student::factory()->create();

    $response = $this->get(route('students.show', $student));

    $response->assertOk();
    $response->assertViewIs('students.show');
    $response->assertSee($student->full_name);
    $response->assertSee($student->student_id);
});

test('the student index lists registered students', function () {
    $students = Student::factory()->count(3)->create();

    $response = $this->get(route('students.index'));

    $response->assertOk();
    $students->each(fn ($student) => $response->assertSee($student->full_name));
});

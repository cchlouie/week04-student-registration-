# Student Registration System

**ITST 302 — Client-Server Technologies | Week 4 Laboratory Activity | Mini Project 03**

A Laravel-based student registration module built for the College of Computer Studies. It
collects student information through a validated web form, stores it in MySQL, uploads a
profile picture through Laravel Storage, and displays the registered student's profile.

**Stack:** Laravel 13 · PHP 8.5 · MySQL · Tailwind CSS 4 · Pest

---

## Table of Contents

1. [Introduction](#1-introduction)
2. [Objectives](#2-objectives)
3. [Laravel Request Lifecycle](#3-laravel-request-lifecycle)
4. [Validation Rules](#4-validation-rules)
5. [Database Design](#5-database-design)
6. [Registration Flowchart](#6-registration-flowchart)
7. [Screenshots](#7-screenshots)
8. [Problems Encountered](#8-problems-encountered)
9. [Solutions](#9-solutions)
10. [Reflection](#10-reflection)
11. [References](#11-references)
12. [Getting Started](#12-getting-started)

---

## 1. Introduction

A **student registration system** is one of the first pieces of infrastructure any
educational institution needs before it can run anything else — advising, enrollment,
grading, billing — because every one of those processes depends on having accurate,
structured records of who the students are. The College of Information Technology in this
scenario is moving that process from paper forms to a web application, which is exactly the
kind of "digitize the intake form" project that shows up constantly in enterprise software:
HR onboarding, hospital patient intake, bank account opening, and government ID
registration all share the same shape — collect personal data, verify it, store it
reliably, and give the user a receipt.

**Why validation matters here** is not a formality. A paper form can be illegible, a phone
number can be missing a digit, an email address can be typo'd — and if the system accepts
that record anyway, every downstream process built on top of it inherits the error. Server-
side validation is the point where the application refuses to let bad data become a
permanent record, before it ever reaches the database.

**In enterprise applications**, registration systems are the entry point into the
organization's data. They are usually the most-used form in the whole system (everyone
registers once, but the system depends on that data forever), which is why this activity
pairs registration with the exact concerns real systems care about: uniqueness (no two
students sharing an ID or email), referential integrity (a student's program has to be a
program the college actually offers), and secure file handling (a profile picture is
still a file upload, with all the risk that implies).

## 2. Objectives

This activity accomplished the following learning objectives:

- Built HTML forms using Blade templates (`resources/views/students/create.blade.php`),
  including reusable field components.
- Processed client requests using a resource-style Laravel controller
  (`StudentController`).
- Implemented server-side validation using a Form Request class
  (`StoreStudentRequest`), including database-backed rules.
- Displayed flash messages for both successful registration and validation failure.
- Uploaded and securely stored a profile picture using Laravel Storage's public disk.
- Designed and implemented a relational database schema — a `students` table with
  foreign keys into three lookup tables (`genders`, `programs`, `year_levels`).
- Documented the development process, including diagrams, in Markdown.
- Applied Git version control with a meaningful commit history and pushed the result to a
  public GitHub repository.

## 3. Laravel Request Lifecycle

A registration submission moves through the same seven stages every Laravel request does.
The diagram below traces `POST /students` specifically:

![Laravel Request Lifecycle Diagram](documentation/request-lifecycle-diagram.svg)

| Stage | What happens |
|---|---|
| **Browser** | The registration form submits as `multipart/form-data` (required because of the file upload) to `POST /students`. |
| **Route** | `routes/web.php` maps that URI to `StudentController::store` via the `students.store` named route. |
| **Controller** | `StudentController::store()` receives the request, already type-hinted to `StoreStudentRequest`. |
| **Validation** | Laravel resolves `StoreStudentRequest` before the controller body runs. If any rule fails, the request never reaches the controller logic — Laravel redirects back with `$errors` and old input instead. |
| **Model** | On success, the controller stores the uploaded file via `Storage::disk('public')`, resolves the submitted Gender/Program/Year Level names to their foreign keys, and calls `Student::create()`. |
| **Database** | Eloquent issues the `INSERT` against MySQL's `students` table, which enforces the same uniqueness and foreign-key constraints at the schema level. |
| **Response** | The controller redirects to `students.show` with a flashed `success` message, which the browser follows as a fresh `GET` request that renders the student's profile. |

Every request in the app also passes through the HTTP kernel's global middleware (session
handling, CSRF verification, cookie encryption) both on the way in and on the way back out
— that layer is what makes the flashed success message and the `@csrf` token in the form
work at all.

## 4. Validation Rules

All validation lives in `app/Http/Requests/StoreStudentRequest.php`:

```php
'student_id'      => ['required', 'string', 'max:50', Rule::unique('students', 'student_id')],
'first_name'       => ['required', 'string', 'max:100'],
'middle_name'      => ['nullable', 'string', 'max:100'],
'last_name'        => ['required', 'string', 'max:100'],
'email'            => ['required', 'string', 'email', 'max:255', Rule::unique('students', 'email')],
'mobile_number'    => ['required', 'numeric', 'digits_between:7,15'],
'date_of_birth'    => ['required', 'date', 'before:today'],
'gender'           => ['required', Rule::exists('genders', 'name')],
'program'          => ['required', Rule::exists('programs', 'name')],
'year_level'       => ['required', Rule::exists('year_levels', 'name')],
'address'          => ['required', 'string', 'max:500'],
'profile_picture'  => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
```

| Rule | Why it matters |
|---|---|
| **Required fields** | Guarantees every record has the minimum information the college actually needs to identify and contact a student — an incomplete record is often worse than no record, because it looks complete. |
| **Unique constraints** (`student_id`, `email`) | Prevents duplicate enrollment and the ambiguity of two students sharing a login identity. Enforced both by the validator (for a friendly error) and by a database `UNIQUE` index (so a race condition can't slip a duplicate past the validator). |
| **Email validation** | Confirms the address is at least structurally deliverable before it's used for account recovery, notifications, or official correspondence. |
| **Numeric validation** (`mobile_number`) | Rejects letters or symbols in a field that downstream systems (SMS gateways, dialers) will treat as a phone number. |
| **`Rule::exists()`** (`gender`, `program`, `year_level`) | Rather than hardcoding the allowed options in PHP, each of these is checked against the actual `genders`/`programs`/`year_levels` tables in MySQL — the value has to exist as a real row, not just match a string in code. |
| **Image validation** (`image`, `mimes:jpg,jpeg,png`) | `image` confirms the upload is actually a decodable image (not a renamed script), and `mimes` restricts it to the three formats the UI advertises. |
| **File size restriction** (`max:2048`) | Caps the upload at 2MB so a single profile picture can't exhaust disk space or bog down the page that lists many students. |

## 5. Database Design

### Entity Relationship Diagram

![Database ER Diagram](documentation/database-erd.svg)

`students` stores its Gender, Program, and Year Level as foreign keys instead of free-text
strings — that's what lets the registration form and its validation read the *allowed*
values from MySQL instead of a hardcoded list in the application code.

### Table structure

**`students`**

| Column | Type | Constraints |
|---|---|---|
| `id` | `BIGINT UNSIGNED` | Primary key, auto-increment |
| `student_id` | `VARCHAR(50)` | Unique, not null |
| `first_name` | `VARCHAR(100)` | Not null |
| `middle_name` | `VARCHAR(100)` | Nullable |
| `last_name` | `VARCHAR(100)` | Not null |
| `email` | `VARCHAR(255)` | Unique, not null |
| `mobile_number` | `VARCHAR(20)` | Not null |
| `date_of_birth` | `DATE` | Not null |
| `gender_id` | `BIGINT UNSIGNED` | Foreign key → `genders.id`, restrict on delete |
| `program_id` | `BIGINT UNSIGNED` | Foreign key → `programs.id`, restrict on delete |
| `year_level_id` | `BIGINT UNSIGNED` | Foreign key → `year_levels.id`, restrict on delete |
| `address` | `TEXT` | Not null |
| `profile_picture` | `VARCHAR(255)` | Not null — storage-relative path, not the file itself |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable |

**`genders`** / **`programs`** — `id` (PK), `name` (`VARCHAR`, unique), timestamps.
**`year_levels`** — the same, plus `sort_order` (`TINYINT UNSIGNED`) to keep 1st–4th Year
in order in the dropdown.

`restrictOnDelete()` means a lookup row (e.g. a Program) can't be deleted while any student
still references it — the database refuses the delete rather than silently orphaning
student records.

## 6. Registration Flowchart

![Registration Flowchart](documentation/registration-flowchart.svg)

The form only ever leads to one of two outcomes: invalid input redisplays the same form
with the specific errors and everything the student already typed preserved (`old()`), so
nothing has to be re-entered; valid input is persisted, the picture is uploaded, and the
student lands on their own profile page with a success banner.

## 7. Screenshots

**Registration Form**
![Registration form](screenshots/registrationform.png)

**Validation Errors**
![Validation errors](screenshots/validationerrors.png)

**Successful Registration & Student Profile Page**
![Successful registration and student profile](screenshots/successfulregistration.png)

**Flash Message**
![Flash success message](screenshots/flashmessage.png)

**Uploaded Profile Picture**
![Uploaded profile picture](screenshots/uploadedprofilepicture.png)

**Registered Students List**
![Registered students list](screenshots/studentprofilepage.png)

**Database Table** (`SHOW TABLES` and `SELECT * FROM students` against the live MySQL database)
![Database table](screenshots/databasetable.png)

**VS Code Project Structure**
![VS Code project structure](screenshots/VScodeprojectstructure.png)

**GitHub Repository**
![GitHub repository](screenshots/githubrepository.png)

## 8. Problems Encountered

1. **PHP extensions weren't enabled for MySQL or image handling.** The local PHP
   installation shipped with `pdo_mysql` and `gd` present but commented out in `php.ini`,
   so the app couldn't open a MySQL connection (`could not find driver`) and any test that
   generated a fake image for upload failed with `GD extension is not installed.`
2. **An emoji-decorated Blade view got silently corrupted.** An early version of the layout
   used raw emoji characters for decoration; a later formatting pass rewrote the file and
   the multi-byte emoji characters were dropped, leaving empty `<span>` tags with no
   visible error — the page still rendered, just missing the icons.
3. **The Gender/Program/Year Level dropdowns started out as hardcoded PHP arrays.**
   That meant the "source of truth" for valid values lived in code, not in the database —
   changing the offered programs would have meant a code change and a deployment instead of
   an `INSERT` statement.
4. **Feature tests needed real reference data.** Once Gender/Program/Year Level moved to
   database-backed validation (`Rule::exists`), every test that submitted a registration
   started failing validation unless the corresponding lookup rows existed first.

## 9. Solutions

1. Uncommented `extension=pdo_mysql` and `extension=gd` in `php.ini` and confirmed both
   loaded with `php -m`. The test suite uses an in-memory SQLite connection (configured in
   `phpunit.xml`) specifically so the test suite doesn't depend on a live MySQL server, but
   `gd` is still needed there because Laravel's fake file uploads generate real image data.
2. Replaced the emoji with numeric HTML character references (e.g. `&#127872;` for 🎀)
   in the affected file, which are immune to the same byte-level corruption since they're
   plain ASCII in the source file. The corrupted view was ultimately redesigned without
   emoji at all for readability, per design feedback.
3. Added `genders`, `programs`, and `year_levels` migrations, models, and seeders; changed
   `students` to reference them by foreign key; and changed `StoreStudentRequest` to
   validate with `Rule::exists()` against those tables instead of a hardcoded `Rule::in()`
   list. The registration form's dropdowns are now populated by querying those tables in
   `StudentController::create()`.
4. Used Pest's `$this->seed()` in a `beforeEach()` hook so every test in
   `StudentRegistrationTest` runs against the same `GenderSeeder`/`ProgramSeeder`/
   `YearLevelSeeder` data the real application seeds — one source of truth for what
   "Male", "BS Computer Science", and "2nd Year" mean, shared by the app and its tests.

## 10. Reflection

Building this registration system made the difference between client-side and server-side
validation concrete in a way that's easy to state abstractly but harder to feel until
something breaks. Client-side validation is a convenience — it gives instant feedback
without a round trip to the server, which matters for user experience. But it runs in a
browser the user controls completely. Anyone can disable JavaScript, use a tool like curl,
or simply edit the HTML before submitting, and the client-side rules disappear with it.
Server-side validation is the only validation that can't be bypassed by the person sending
the request, because it runs in an environment they don't control. Every rule in
`StoreStudentRequest` — the uniqueness checks, the `Rule::exists()` lookups against the
database, the image MIME sniffing — exists precisely because the server has to assume the
incoming data could be anything, regardless of what the form's HTML `required` attributes
suggest.

The lesson about handling user input that stuck the most was how much of "validation" is
actually about handling the *failure* path well, not just rejecting bad data. Laravel makes
it easy to bounce a request back with errors, but a registration form that wipes everything
the student typed the moment one field is wrong is a worse experience than no validation at
all. Preserving input with `old()` and pointing each error at the specific field it belongs
to (rather than one generic "something went wrong" message) turned out to matter as much as
the rules themselves. The same is true of the shift from hardcoded dropdown options to
database-backed ones: a validation rule is only as trustworthy as the thing it checks
against, and a `Rule::in(['Male', 'Female', 'Other'])` hardcoded in a PHP file is a second,
easy-to-forget place that has to change every time the first one (the actual list of
offered programs, for instance) does. Moving that list into `programs` and `year_levels`
tables made the database the single source of truth, which is exactly the kind of
normalization a "real" enterprise system would need the moment more than one part of the
application needed to agree on what a valid program is.

File security was the other concern that felt different once actually implemented rather
than just read about. A profile picture upload is a file from an untrusted source landing
on the server's disk, and the `image` and `mimes` rules exist because a browser's
`Content-Type` header and even a file's `.jpg` extension are both things an attacker can
lie about — Laravel's `image` rule actually decodes the file to confirm it's a real image,
which is a meaningfully stronger check than trusting the filename. Storing only the
`Storage`-relative path in the database, and letting Laravel generate the on-disk filename
rather than trusting the uploader's original filename, closes off directory-traversal and
overwrite risks that come from using user-supplied names directly.

Registration is the front door of almost every enterprise system — a hospital's patient
intake, a bank's account opening, an HR system's onboarding flow — because it's the moment
an external actor's data first becomes an internal record the organization will rely on
for everything downstream. Getting that one form right, with real validation, real
constraints, and a database designed to enforce the same rules the application does, is a
small-scale version of a problem every one of those systems has to solve at a much larger
scale.

## 11. References

Laravel. (2025). *Laravel 13.x documentation*. Laravel LLC. https://laravel.com/docs

MDN Web Docs. (2025). *HTML forms*. Mozilla Foundation. https://developer.mozilla.org/en-US/docs/Learn/Forms

MySQL. (2025). *MySQL 8.0 reference manual*. Oracle Corporation. https://dev.mysql.com/doc/refman/8.0/en/

PHP Group. (2025). *PHP manual*. https://www.php.net/manual/en/

Tailwind Labs. (2025). *Tailwind CSS documentation* (v4). https://tailwindcss.com/docs

## 12. Getting Started

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
# set DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env for a MySQL connection

php artisan migrate --seed
php artisan storage:link

npm run build   # or `npm run dev` while developing
php artisan serve
```

Run the test suite (uses an isolated in-memory SQLite database, configured in
`phpunit.xml` — no MySQL required):

```bash
php artisan test --compact
```

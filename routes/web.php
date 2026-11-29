<?php

use Illuminate\Support\Facades\Route;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


// Welcome Page
Route::get('/', function () {
    return view('welcome');
});


// Display All Students
Route::get('/students', function () {

    $students = Student::all();

    return view('student.list', [
        'students' => $students
    ]);

})->name('students.index');


// Display Create Student Form
Route::get('/students/create', function () {

    return view('student.create');

});


// Store New Student
Route::post('/students', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student = Student::create($validated);

    return redirect()->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");

});


// Display Individual Student Details
Route::get('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.detail', [
        'student' => $student
    ]);

});


// Display Edit Student Form
Route::get('/students/{id}/edit', function ($id) {

    $student = Student::findOrFail($id);

    return view('student.edit', [
        'student' => $student
    ]);

});


// Update Student
Route::put('/students/{id}', function (Request $request, $id) {

    $student = Student::findOrFail($id);

    $validated = $request->validate([

        'name' => 'required|string|max:255',

        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students')->ignore($student->id)
        ],

        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',

    ]);

    $student->update($validated);

    return redirect('/students/' . $student->id)
        ->with('success', 'Student updated successfully!');

});


// Delete Student
Route::delete('/students/{id}', function ($id) {

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect('/students')
        ->with('success', 'Student deleted successfully!');

});
// ================= COURSE CRUD =================

// Display All Courses
Route::get('/courses', function () {

    $courses = \App\Models\Course::all();

    return view('course.list', [
        'courses' => $courses
    ]);

})->name('courses.index');


// Display Create Course Form
Route::get('/courses/create', function () {

    return view('course.create');

});


// Store New Course
Route::post('/courses', function (Request $request) {

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'course_code' => 'required|string|max:50|unique:courses,course_code',
        'description' => 'nullable|string|max:1000',
        'credits' => 'nullable|integer|min:1|max:100',
    ]);

    $course = \App\Models\Course::create($validated);

    return redirect('/courses')
        ->with('success', 'Course created successfully!');

});


// Display Course Details
Route::get('/courses/{id}', function ($id) {

    $course = \App\Models\Course::findOrFail($id);

    return view('course.detail', [
        'course' => $course
    ]);

});


// Display Edit Course Form
Route::get('/courses/{id}/edit', function ($id) {

    $course = \App\Models\Course::findOrFail($id);

    return view('course.edit', [
        'course' => $course
    ]);

});


// Update Course
Route::put('/courses/{id}', function (Request $request, $id) {

    $course = \App\Models\Course::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'course_code' => [
            'required',
            'string',
            'max:50',
            Rule::unique('courses', 'course_code')->ignore($course->id),
        ],
        'description' => 'nullable|string|max:1000',
        'credits' => 'nullable|integer|min:1|max:100',
    ]);

    $course->update($validated);

    return redirect('/courses/' . $course->id)
        ->with('success', 'Course updated successfully!');

});


// Delete Course
Route::delete('/courses/{id}', function ($id) {

    $course = \App\Models\Course::findOrFail($id);

    $course->delete();

    return redirect('/courses')
        ->with('success', 'Course deleted successfully!');

});
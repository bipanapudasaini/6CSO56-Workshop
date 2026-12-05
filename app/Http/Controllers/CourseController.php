<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        $courses = Course::all();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    // Display create form
    public function create()
    {
        return view('course.create');
    }

    // Store new course
    public function store(Request $request)
    {
        $course = Course::create(
    $request->validate($this->rules())
);
        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Display individual course
    public function show(Course $course)
    {
        return view('course.detail', [
            'course' => $course,
        ]);
    }

    // Display edit form
    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $course->update(
        $request->validate($this->rules($course))
    );

        return redirect()
            ->route('courses.show', $course->id)
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
    private function rules(?Course $course = null): array
{
    return [
        'name' => 'required|string|max:255',
        'course_code' => [
            'required',
            'string',
            'max:50',
            Rule::unique('courses', 'course_code')->ignore($course?->id),
        ],
        'description' => 'nullable|string|max:1000',
        'credits' => 'nullable|integer|min:1|max:100',
    ];
}
}
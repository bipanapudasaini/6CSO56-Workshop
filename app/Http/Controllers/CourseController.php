<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display all courses
    // Display all courses
public function index()
{
    /** @var User $user */
    $user = User::findOrFail(Auth::id());

    if ($user->role === 'admin') {
        $courses = Course::all();
    } else {
        $courses = $user->courses()->get();
    }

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
    // Store new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

            /** @var User $user */
        $user = User::findOrFail(Auth::id());

        $user->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Display individual course
   public function show(Course $course)
{
    Gate::authorize('manage-course', $course);

    return view('course.detail', [
        'course' => $course,
    ]);
}

    // Display edit form
   public function edit(Course $course)
{
    Gate::authorize('manage-course', $course);

    return view('course.edit', [
        'course' => $course,
    ]);
}

   // Update course
public function update(Request $request, Course $course)
{
    Gate::authorize('manage-course', $course);

    $validated = $request->validate($this->rules($course));

    $course->update($validated);

    return redirect()
        ->route('courses.show', $course->id)
        ->with('success', 'Course updated successfully!');
}

    // Delete course
    // Delete course
public function destroy(Course $course)
{
    Gate::authorize('manage-course', $course);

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
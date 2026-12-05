<?php

namespace App\Http\Requests\Courses;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'name' => 'sometimes|required|string|max:255',
            'course_code' => [
                'sometimes',
                'required',
                'string',
                Rule::unique('courses', 'course_code')->ignore($course),
            ],
            'description' => 'nullable|string',
            'credits' => 'nullable|integer',
        ];
    }
}

<?php

namespace App\Http\Requests\Courses;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'course_code' => 'required|string|unique:courses,course_code',
            'description' => 'nullable|string',
            'credits' => 'nullable|integer',
        ];
    }
}

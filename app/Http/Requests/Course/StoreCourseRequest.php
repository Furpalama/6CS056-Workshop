<?php

namespace App\Http\Requests\Course;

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
            'course_code' => 'nullable|string|max:255|unique:courses,course_code',
            'description' => 'nullable|string',
            'duration' => 'required|string|max:255',
            'fee' => 'nullable|numeric|min:0',
            'difficulty' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
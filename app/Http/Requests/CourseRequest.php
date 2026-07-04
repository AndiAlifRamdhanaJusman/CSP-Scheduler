<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_code' => 'required|max:20',
            'course_name' => 'required|max:100',
            'semester' => 'required|integer|min:1|max:14',
            'credits' => 'required|integer|min:1|max:6',
            'course_type' => 'required',
            'status' => 'required'
        ];
    }
}

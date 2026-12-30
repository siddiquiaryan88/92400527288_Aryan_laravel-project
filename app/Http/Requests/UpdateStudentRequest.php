<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isActive() && ! auth()->user()->isStudent();
    }

    public function rules(): array
    {
        $student = $this->route('student');
        $studentId = is_object($student) ? $student->id : $student;

        return [
            'student_id' => ['nullable', 'string', 'max:50', Rule::unique('students', 'student_id')->ignore($studentId)],
            'enrollment_number' => ['nullable', 'string', 'max:50', Rule::unique('students', 'enrollment_number')->ignore($studentId)],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('students', 'email')->ignore($studentId)],
            'mobile_number' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'address' => ['nullable', 'string', 'max:1000'],
            'department_id' => ['required', 'exists:departments,id'],
            'course_id' => ['required', 'exists:courses,id'],
            'semester' => ['required', 'integer', 'min:1', 'max:12'],
            'admission_date' => ['required', 'date'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'department_id.required' => 'Please select a valid department.',
            'course_id.required' => 'Please select a valid course.',
            'student_id.unique' => 'This Student ID is already in use.',
            'enrollment_number.unique' => 'This Enrollment Number is already assigned to another student.',
            'profile_photo.max' => 'The profile photo must not exceed 5 MB.',
        ];
    }
}

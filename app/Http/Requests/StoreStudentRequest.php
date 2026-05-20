<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'age' => ['required', 'integer', 'between:5,25'],
            'gender' => ['required', 'in:male,female,other'],
            'caste' => ['required', 'in:SC,ST,OBC,General'],
            'class' => ['required', 'integer', 'between:1,12'],
            'section' => ['required', 'string', 'max:5'],
            'school_id' => ['nullable', 'integer', 'exists:schools,id'],
            'enrollment_date' => ['required', 'date'],
            'family_income' => ['nullable', 'numeric', 'min:0'],
            'parent_education' => ['nullable', 'string', 'max:255'],
            'parent_occupation' => ['nullable', 'string', 'max:255'],
            'marks_percentage' => ['required', 'numeric', 'between:0,100'],
            'attendance_percentage' => ['required', 'numeric', 'between:0,100'],
            'status' => ['required', 'in:active,dropout,transferred'],
            'dropout_date' => ['nullable', 'date'],
            'dropout_reason' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}

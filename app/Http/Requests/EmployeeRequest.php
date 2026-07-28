<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules.
     */
    public function rules(): array
    {
        return [

            'role_id' => [
                'required',
                'integer',
                'exists:roles,id'
            ],

            'department_id' => [
                'required',
                'integer',
                'exists:departments,id'
            ],

            'designation_id' => [
                'required',
                'integer',
                'exists:designations,id'
            ],

            'full_name' => [
                'required',
                'string',
                'max:150'
            ],

            'official_email' => [
                'required',
                'email',
                'max:255'
            ],

            'mobile_number' => [
                'required',
                'digits:10'
            ],

            'gender' => [
                'required',
                'in:Male,Female,Other'
            ],

            'date_of_birth' => [
                'required',
                'date'
            ],

            'joining_date' => [
                'required',
                'date'
            ],

            'salary' => [
                'required',
                'numeric',
                'min:0'
            ],

            'password' => $this->isMethod('post')
    ? ['required', 'string', 'min:8']
    : ['nullable', 'string', 'min:8'],
        ];
    }

    /**
     * Custom Validation Messages.
     */
    public function messages(): array
    {
        return [

            'role_id.required' => 'Role is required.',
            'role_id.exists' => 'Selected role does not exist.',

            'department_id.required' => 'Department is required.',
            'department_id.exists' => 'Selected department does not exist.',

            'designation_id.required' => 'Designation is required.',
            'designation_id.exists' => 'Selected designation does not exist.',

            'full_name.required' => 'Full name is required.',

            'official_email.required' => 'Official email is required.',
            'official_email.email' => 'Please enter a valid email address.',

            'mobile_number.required' => 'Mobile number is required.',
            'mobile_number.digits' => 'Mobile number must contain exactly 10 digits.',

            'gender.required' => 'Gender is required.',

            'date_of_birth.required' => 'Date of birth is required.',

            'joining_date.required' => 'Joining date is required.',

            'salary.required' => 'Salary is required.',
            'salary.numeric' => 'Salary must be a valid number.',

            'password.required' => 'Password is required.',
            'password.min' => 'Password must contain at least 8 characters.'
        ];
    }
}
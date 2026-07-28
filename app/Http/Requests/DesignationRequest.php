<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DesignationRequest extends FormRequest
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

            'department_id' => [
                'required',
                'integer',
                'exists:departments,id'
            ],

            'designation_name' => [
                'required',
                'string',
                'max:100'
            ],

            'description' => [
                'nullable',
                'string'
            ]

        ];
    }

    /**
     * Custom Validation Messages.
     */
    public function messages(): array
    {
        return [

            'department_id.required' => 'Department is required.',

            'department_id.exists' => 'Selected department does not exist.',

            'designation_name.required' => 'Designation name is required.',

            'designation_name.max' => 'Designation name cannot exceed 100 characters.'
        ];
    }
}
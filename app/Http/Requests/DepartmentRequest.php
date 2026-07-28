<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules.
     */
    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'department_name' => 'required|string|max:100|unique:departments,department_name,' . $id,
            'description' => 'nullable|string',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'department_name.required' => 'Department name is required.',
            'department_name.unique' => 'Department already exists.',
            'department_name.max' => 'Department name cannot exceed 100 characters.',
        ];
    }
}
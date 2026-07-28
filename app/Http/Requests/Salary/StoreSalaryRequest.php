<?php

namespace App\Http\Requests\Salary;

use Illuminate\Foundation\Http\FormRequest;

class StoreSalaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
        return [
            'employee_id' => 'required|integer|exists:employees,id',
            'monthly_salary' => 'required|numeric|min:1',
            'effective_from' => 'required|date',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'employee_id.required' => 'Employee is required.',
            'employee_id.exists' => 'Employee does not exist.',

            'monthly_salary.required' => 'Monthly salary is required.',
            'monthly_salary.numeric' => 'Monthly salary must be a valid number.',
            'monthly_salary.min' => 'Monthly salary must be greater than zero.',

            'effective_from.required' => 'Effective date is required.',
            'effective_from.date' => 'Effective date must be a valid date.',
        ];
    }
}
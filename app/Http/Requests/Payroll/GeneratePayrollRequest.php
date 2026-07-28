<?php

namespace App\Http\Requests\Payroll;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePayrollRequest extends FormRequest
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
        return [

            'month' => [
                'required',
                'integer',
                'between:1,12'
            ],

            'year' => [
                'required',
                'integer',
                'digits:4'
            ]

        ];
    }

    /**
     * Validation messages.
     */
    public function messages(): array
    {
        return [

            'month.required' => 'Month is required.',

            'month.between' => 'Month must be between 1 and 12.',

            'year.required' => 'Year is required.',

            'year.digits' => 'Year must contain 4 digits.'

        ];
    }
}
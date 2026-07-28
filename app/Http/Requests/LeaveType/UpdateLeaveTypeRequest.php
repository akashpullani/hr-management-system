<?php

namespace App\Http\Requests\LeaveType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeaveTypeRequest extends FormRequest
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

            'leave_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('leave_types', 'leave_name')
                    ->ignore($this->route('leave_type')),
            ],

            'yearly_limit' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_paid' => [
                'required',
                'boolean',
            ],

            'requires_medical_certificate' => [
                'required',
                'boolean',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'status' => [
                'required',
                'boolean',
            ],

        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [

            'leave_name.required' => 'Leave name is required.',
            'leave_name.unique' => 'Leave type already exists.',

            'yearly_limit.integer' => 'Yearly limit must be a whole number.',
            'yearly_limit.min' => 'Yearly limit cannot be negative.',

            'is_paid.required' => 'Please specify whether the leave is paid.',
            'requires_medical_certificate.required' => 'Please specify whether a medical certificate is required.',

            'status.required' => 'Status is required.',
        ];
    }
}
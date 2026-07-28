<?php

namespace App\Http\Requests\LeaveRequest;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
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
            'leave_type_id' => 'required|integer|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_half_day' => 'nullable|boolean',
            'reason' => 'required|string|max:1000',
            'medical_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'leave_type_id.required' => 'Leave type is required.',
            'leave_type_id.exists' => 'Invalid leave type.',

            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Start date must be a valid date.',

            'end_date.required' => 'End date is required.',
            'end_date.date' => 'End date must be a valid date.',
            'end_date.after_or_equal' => 'End date must be greater than or equal to the start date.',

            'reason.required' => 'Reason is required.',
            'reason.max' => 'Reason cannot exceed 1000 characters.',

            'medical_certificate.file' => 'Medical certificate must be a file.',
            'medical_certificate.mimes' => 'Medical certificate must be a PDF, JPG, JPEG or PNG.',
            'medical_certificate.max' => 'Medical certificate must not exceed 2 MB.',
        ];
    }

    public function withValidator($validator): void
{
    $validator->after(function ($validator) {

        if (
            $this->boolean('is_half_day') &&
            $this->start_date !== $this->end_date
        ) {

            $validator->errors()->add(
                'end_date',
                'Half-day leave must have the same start and end date.'
            );

        }

    });
}
}
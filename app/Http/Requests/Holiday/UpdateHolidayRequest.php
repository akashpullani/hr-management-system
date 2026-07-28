<?php

namespace App\Http\Requests\Holiday;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHolidayRequest extends FormRequest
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

            'holiday_name' => 'required|string|max:100',

            'holiday_date' => [
    'required',
    'date',
    Rule::unique('holidays')
        ->ignore($this->route('holiday'))
],

            'description' => 'nullable|string|max:255',

            'status' => 'nullable|boolean',
        ];
    }

    /**
     * Custom messages.
     */
    public function messages(): array
    {
        return [

            'holiday_name.required' => 'Holiday name is required.',

            'holiday_date.required' => 'Holiday date is required.',

            'holiday_date.unique' => 'A holiday already exists on this date.',

            'holiday_date.date' => 'Holiday date must be a valid date.',

            'description.max' => 'Description cannot exceed 255 characters.',
        ];
    }
}
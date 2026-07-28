<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'official_email' => [
                'required',
                'email'
            ],

            'password' => [
                'required',
                'string'
            ]
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'official_email.required' => 'Official email is required.',
            'official_email.email'    => 'Please enter a valid official email address.',

            'password.required'       => 'Password is required.',
            'password.string'         => 'Password must be a valid string.'
        ];
    }
}
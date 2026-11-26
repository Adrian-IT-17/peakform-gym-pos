<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:100'],
            'phone' => ['nullable', 'regex:/^[0-9+()\-\s]{7,20}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Enter the customer’s full name.',
            'email.required' => 'Enter the customer’s email address.',
            'email.email' => 'Enter a valid email address.',
            'phone.regex' => 'Enter a valid phone number using numbers, spaces, +, -, or parentheses.',
        ];
    }
}

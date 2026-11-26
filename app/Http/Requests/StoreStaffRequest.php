<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'alpha_dash', 'max:50', 'unique:users,username'],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Enter a username for this staff account.',
            'username.alpha_dash' => 'The username may only contain letters, numbers, dashes, and underscores.',
            'username.unique' => 'That username is already in use.',
            'full_name.required' => 'Enter the staff member’s full name.',
            'password.required' => 'Enter a password for this staff account.',
            'password.min' => 'The password must be at least eight characters.',
            'password.confirmed' => 'The password confirmation does not match.',
            'avatar.image' => 'The avatar must be a valid image file.',
            'avatar.mimes' => 'The avatar must be a JPG, PNG, or WebP file.',
            'avatar.max' => 'The avatar must not exceed 2 MB.',
            'avatar.dimensions' => 'The avatar must be at least 100 × 100 pixels.',
        ];
    }
}

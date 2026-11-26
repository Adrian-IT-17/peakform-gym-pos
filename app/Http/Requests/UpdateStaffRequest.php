<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateStaffRequest extends StoreStaffRequest
{
    public function rules(): array
    {
        return [
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users')->ignore($this->route('staff'))],
            'full_name' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100'],
        ];
    }
}

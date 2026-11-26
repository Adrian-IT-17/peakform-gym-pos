<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Enter a product name.',
            'price.required' => 'Enter the product price.',
            'price.min' => 'The product price must be at least ₱0.01.',
            'stock_quantity.required' => 'Enter the available stock quantity.',
            'stock_quantity.integer' => 'Stock quantity must be a whole number.',
            'stock_quantity.min' => 'Stock quantity cannot be negative.',
            'image.image' => 'The product image must be a valid image file.',
            'image.mimes' => 'The product image must be a JPG, PNG, or WebP file.',
            'image.max' => 'The product image must not exceed 2 MB.',
            'image.dimensions' => 'The product image must be at least 100 × 100 pixels.',
        ];
    }
}

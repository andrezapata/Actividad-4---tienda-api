<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ⚠️ debe ser TRUE
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku'         => 'required|string|max:255',
            'stock'       => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'is_active'   => 'nullable|boolean',
        ];
    }
}
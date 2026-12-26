<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'sku' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'category' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', 'in:Đang bán,Sắp hết,Ngừng bán'],
            'description' => ['nullable', 'string', 'max:240'],
        ];
    }

    public function messages(): array
    {
        return (new StoreProductRequest)->messages();
    }
}

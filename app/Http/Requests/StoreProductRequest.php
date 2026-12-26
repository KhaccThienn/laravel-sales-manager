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
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'sku' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/', 'unique:products,sku'],
            'category' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', 'in:Đang bán,Sắp hết,Ngừng bán'],
            'description' => ['nullable', 'string', 'max:240'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'name.min' => 'Tên sản phẩm phải có ít nhất 3 ký tự.',
            'sku.required' => 'Vui lòng nhập mã SKU.',
            'sku.regex' => 'SKU chỉ gồm chữ in hoa, số và dấu gạch nối.',
            'sku.unique' => 'Mã SKU đã tồn tại.',
            'category.required' => 'Vui lòng nhập danh mục.',
            'price.min' => 'Giá bán tối thiểu là 1.000 VNĐ.',
            'stock.min' => 'Tồn kho không được âm.',
            'status.in' => 'Trạng thái sản phẩm không hợp lệ.',
        ];
    }
}

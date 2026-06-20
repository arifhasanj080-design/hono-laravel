<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class storeProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product');
        return [
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'product_name' =>'required|string|max:255',
            'selling_price' => 'required|numeric|min:0',
            'regular_price' => 'required|numeric|min:0|gte:selling_price',
            'product_stock' => 'required|integer|min:0',
            'product_slug' => 'required|string|max:255|unique:products,product_slug,'.($productId ? $productId->id : 'NULL'),
            'product_sku' => 'required|string|max:255|unique:products,product_sku,'.($productId ? $productId->id : 'NULL'),
            'meta_keyword' => 'nullable|string',
            'product_weight' => 'required|numeric|min:0',
            'product_length' => 'required|numeric|min:0',
            'product_width' => 'required|numeric|min:0',
            'product_height' => 'required|numeric|min:0',
            'material' => 'nullable|string|max:255',
            'product_warranty' => 'required|string|max:255',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'status' => 'required|in:0,1',

        ];
    }
}

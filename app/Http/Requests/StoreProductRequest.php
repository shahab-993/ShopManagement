<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $additionalUnits = $this->input('additional_units', []);

        if (is_array($additionalUnits)) {
            $additionalUnits = array_filter(
                $additionalUnits,
                function ($unit) {
                    return !empty($unit['unit_id'])
                        || !empty($unit['conversion_factor']);
                }
            );
        } else {
            $additionalUnits = [];
        }

        $this->merge([
            'additional_units' => array_values($additionalUnits),
        ]);
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],

            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:products,code'],

            'description' => ['nullable', 'string'],

            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],

            'quantity' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['nullable', 'numeric', 'min:0'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => ['required', 'boolean'],

            // Additional Units
            'additional_units' => ['nullable', 'array'],
            'additional_units.*.unit_id' => [
                'required',
                'distinct',
                'exists:units,id',
            ],
            'additional_units.*.conversion_factor' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'unit_id.required' => 'Please select a unit.',

            'name.required' => 'Product name is required.',
            'code.required' => 'Product code is required.',
            'code.unique' => 'This product code already exists.',

            'purchase_price.min' => 'Purchase price cannot be negative.',
            'selling_price.min' => 'Selling price cannot be negative.',

            'image.image' => 'Please select a valid image.',

            'additional_units.*.unit_id.required' =>
                'Please select an additional unit.',

            'additional_units.*.unit_id.distinct' =>
                'You cannot select the same additional unit twice.',

            'additional_units.*.conversion_factor.required' =>
                'Conversion factor is required.',

            'additional_units.*.conversion_factor.gt' =>
                'Conversion factor must be greater than zero.',
        ];
    }
}

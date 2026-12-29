<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $unit = $this->route('unit');

        return [
            'name' => ['required', 'string', 'max:100'],

            'short_name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('units', 'short_name')->ignore($unit),
            ],

            'type' => [
                'required',
                Rule::in(['weight', 'count']),
            ],

            'description' => ['nullable', 'string'],

            'status' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Unit name is required.',
            'short_name.required' => 'Short name is required.',
            'short_name.unique' => 'This unit already exists.',
            'type.required' => 'Please select unit type.',
            'type.in' => 'Invalid unit type.',
        ];
    }
}

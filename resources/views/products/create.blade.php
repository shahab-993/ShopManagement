
@extends('layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add New Product')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Add New Product
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Create and manage a new product in your shop.
            </p>
        </div>

        <a href="{{ route('products.index') }}"
           class="bg-white border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-50 transition">
            ← Back to Products
        </a>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="bg-slate-50 border-b px-6 py-5">
            <h3 class="text-lg font-bold text-gray-800">
                Product Information
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Fields marked with * are required.
            </p>
        </div>

        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="p-6 space-y-8">

            @csrf

            {{-- Basic Information --}}
            <section>
                <h4 class="text-sm font-bold text-blue-700 uppercase mb-4">
                    Basic Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Product Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Product Name *
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter product name"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                               required>

                        @error('name')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Product Code --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Product Code *
                        </label>

                        <input type="text"
                               name="code"
                               value="{{ old('code') }}"
                               placeholder="Example: PRD-001"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                               required>

                        @error('code')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Category *
                        </label>

                        <select name="category_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:border-blue-500 outline-none"
                                required>

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Base Unit --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Base Unit *
                        </label>

                        <select name="unit_id"
                                id="base_unit"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:border-blue-500 outline-none"
                                required>

                            <option value="">Select Base Unit</option>

                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}"
                                        data-type="{{ $unit->type }}"
                                    {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }} ({{ $unit->short_name }})
                                </option>
                            @endforeach

                        </select>

                        @error('unit_id')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror

                        <p class="text-xs text-gray-400 mt-1">
                            Main unit used to calculate product stock.
                        </p>
                    </div>

                </div>
            </section>

            <div class="border-t"></div>

            {{-- Additional Units --}}
            <section class="bg-blue-50 border border-blue-100 rounded-xl p-5">

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">

                    <div>
                        <h4 class="text-base font-bold text-blue-900">
                            Additional Units
                        </h4>

                        <p class="text-xs text-gray-600 mt-1">
                            Add other units. Conversion Factor is calculated automatically.
                        </p>
                    </div>

                    <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1.5 rounded-full">
                        Automatic Conversion
                    </span>

                </div>

                {{-- Examples --}}
                <div class="bg-white border border-blue-100 rounded-lg p-3 mb-4">

                    <p class="text-sm font-semibold text-gray-700">
                        Examples:
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Weight: 1 KG = 1000 GR, Half KG = 500 GR, Man = 7000 GR
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Count: 1 Carton = 12 Pieces, 1 Box = 24 Pieces
                    </p>

                </div>

                {{-- Unit Rows --}}
                <div id="additional-units" class="space-y-3">

                    <div class="unit-row bg-white border border-gray-200 rounded-lg p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Select Unit --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Select Unit
                            </label>

                            <select name="additional_units[0][unit_id]"
                                    class="additional-unit-select w-full border border-gray-300 rounded-lg px-3 py-2.5 bg-white">

                                <option value="">Select Unit</option>

                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}"
                                            data-type="{{ $unit->type }}">
                                        {{ $unit->name }} ({{ $unit->short_name }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- Unit Size --}}
                        <div>

                            <label class="block text-sm font-semibold text-gray-700 mb-2 unit-size-label">
                                Unit Size
                            </label>

                            <div class="flex gap-2">

                                <input type="number"
                                       class="unit-size-input w-full border border-gray-300 rounded-lg px-3 py-2.5"
                                       step="any"
                                       min="0.000001"
                                       placeholder="Enter unit size">

                                <button type="button"
                                        onclick="this.closest('.unit-row').remove()"
                                        class="bg-red-100 hover:bg-red-200 text-red-700 px-3 rounded-lg">
                                    Remove
                                </button>

                            </div>

                            <input type="hidden"
                                   name="additional_units[0][conversion_factor]"
                                   class="conversion-factor">

                            <p class="conversion-result text-xs text-blue-700 mt-2">
                                Conversion Factor: -
                            </p>

                        </div>

                    </div>

                </div>

                {{-- Add Unit Button --}}
                <button type="button"
                        onclick="addUnitRow()"
                        class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition">

                    + Add Another Unit

                </button>

                {{-- Error --}}
                <p id="unit-error" class="text-red-600 text-sm mt-3 hidden">
                    Please select units of the same type as the base unit.
                </p>

                @error('additional_units')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror

                @error('additional_units.*.unit_id')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror

                @error('additional_units.*.conversion_factor')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror

            </section>

            <div class="border-t"></div>

            {{-- Pricing --}}
            <section>

                <h4 class="text-sm font-bold text-blue-700 uppercase mb-4">
                    Pricing Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Purchase Price --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Purchase Price (AFN) *
                        </label>

                        <input type="number"
                               step="0.01"
                               min="0"
                               name="purchase_price"
                               value="{{ old('purchase_price', 0) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 outline-none"
                               required>

                        @error('purchase_price')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Selling Price --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Selling Price (AFN) *
                        </label>

                        <input type="number"
                               step="0.01"
                               min="0"
                               name="selling_price"
                               value="{{ old('selling_price', 0) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 outline-none"
                               required>

                        @error('selling_price')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

            </section>

            <div class="border-t"></div>

            {{-- Stock Information --}}
            <section>

                <h4 class="text-sm font-bold text-blue-700 uppercase mb-4">
                    Stock Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Minimum Stock --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Minimum Stock
                        </label>

                        <input type="number"
                               step="0.001"
                               min="0"
                               name="minimum_stock"
                               value="{{ old('minimum_stock', 0) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 outline-none">

                        @error('minimum_stock')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Initial Quantity --}}
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">

                        <p class="text-sm font-semibold text-blue-800">
                            Initial Quantity
                        </p>

                        <p class="text-2xl font-bold text-blue-700 mt-2">
                            0
                        </p>

                        <p class="text-xs text-blue-600 mt-1">
                            Stock will be added through the Purchase section.
                        </p>

                        <input type="hidden" name="quantity" value="0">

                    </div>

                </div>

            </section>

            <div class="border-t"></div>

            {{-- Additional Information --}}
            <section>

                <h4 class="text-sm font-bold text-blue-700 uppercase mb-4">
                    Additional Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Product Image --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Product Image
                        </label>

                        {{-- Image Preview --}}
                        <div class="mb-3">

                            <div id="image-placeholder"
                                 class="w-36 h-36 rounded-xl bg-gray-100 border border-gray-200 flex flex-col items-center justify-center text-gray-400">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-12 h-12"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M3 16l5-5a2 2 0 012.828 0L15 15m-2-2l1-1a2 2 0 012.828 0L21 16M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                                    <circle cx="8.5" cy="8.5" r="1.5"/>

                                </svg>

                                <span class="text-xs mt-2">
                                    Image Preview
                                </span>

                            </div>

                            <img id="image-preview"
                                 src=""
                                 alt="Product Preview"
                                 class="hidden w-36 h-36 rounded-xl object-cover border border-gray-200 shadow-sm">

                        </div>

                        <input type="file"
                               id="product-image"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white">

                        <p class="text-xs text-gray-400 mt-2">
                            JPG, PNG or WEBP. Maximum size: 2MB.
                        </p>

                        @error('image')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="3"
                                  placeholder="Write product description..."
                                  class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 outline-none">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

            </section>

            {{-- Status --}}
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">

                <input type="hidden" name="status" value="0">

                <label class="flex items-center gap-3 cursor-pointer">

                    <input type="checkbox"
                           name="status"
                           value="1"
                           {{ old('status', '1') ? 'checked' : '' }}
                           class="w-5 h-5 rounded border-gray-300 text-blue-600">

                    <span>
                        <span class="block text-sm font-semibold text-gray-800">
                            Active Product
                        </span>

                        <span class="block text-xs text-gray-500 mt-1">
                            Enable this product for purchases and sales.
                        </span>
                    </span>

                </label>

            </div>

            {{-- Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-5 border-t">

                <a href="{{ route('products.index') }}"
                   class="text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold transition">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-7 py-3 rounded-lg font-semibold shadow-sm transition">
                    Save Product
                </button>

            </div>

        </form>

    </div>

</div>

{{-- JavaScript --}}
<script>

    let unitIndex = 1;

    // Add New Unit Row
    function addUnitRow() {

        const container = document.getElementById('additional-units');

        const row = document.createElement('div');

        row.className = 'unit-row bg-white border border-gray-200 rounded-lg p-4 grid grid-cols-1 sm:grid-cols-2 gap-4';

        row.innerHTML = `
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Select Unit
                </label>

                <select name="additional_units[${unitIndex}][unit_id]"
                        class="additional-unit-select w-full border border-gray-300 rounded-lg px-3 py-2.5 bg-white">

                    <option value="">Select Unit</option>

                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}"
                                data-type="{{ $unit->type }}">
                            {{ $unit->name }} ({{ $unit->short_name }})
                        </option>
                    @endforeach

                </select>

            </div>

            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2 unit-size-label">
                    Unit Size
                </label>

                <div class="flex gap-2">

                    <input type="number"
                           class="unit-size-input w-full border border-gray-300 rounded-lg px-3 py-2.5"
                           step="any"
                           min="0.000001"
                           placeholder="Enter unit size">

                    <button type="button"
                            onclick="this.closest('.unit-row').remove()"
                            class="bg-red-100 hover:bg-red-200 text-red-700 px-3 rounded-lg">
                        Remove
                    </button>

                </div>

                <input type="hidden"
                       name="additional_units[${unitIndex}][conversion_factor]"
                       class="conversion-factor">

                <p class="conversion-result text-xs text-blue-700 mt-2">
                    Conversion Factor: -
                </p>

            </div>
        `;

        container.appendChild(row);

        unitIndex++;

    }

    // Calculate Conversion Factor
    function calculateConversion(row) {

        const baseUnit = document.getElementById('base_unit');

        const baseType = baseUnit.options[baseUnit.selectedIndex]?.dataset.type;

        const unitSelect = row.querySelector('.additional-unit-select');

        const sizeInput = row.querySelector('.unit-size-input');

        const hiddenFactor = row.querySelector('.conversion-factor');

        const label = row.querySelector('.unit-size-label');

        const result = row.querySelector('.conversion-result');

        const selectedOption = unitSelect.options[unitSelect.selectedIndex];

        const unitType = selectedOption?.dataset.type;

        const size = parseFloat(sizeInput.value);

        hiddenFactor.value = '';

        result.textContent = 'Conversion Factor: -';

        if (baseType === 'weight') {
            label.textContent = 'Unit Size (Gram)';
        } else if (baseType === 'count') {
            label.textContent = 'Unit Size (Pieces)';
        } else {
            label.textContent = 'Unit Size';
        }

        if (!unitSelect.value || !size || size <= 0) {
            return;
        }

        // Weight Units
        if (baseType === 'weight') {

            if (unitType !== 'weight') {
                return;
            }

            const factor = size / 1000;

            hiddenFactor.value = factor.toFixed(6);

            result.textContent = 'Conversion Factor: ' + factor.toFixed(6);

        }

        // Count Units
        else if (baseType === 'count') {

            if (unitType !== 'count') {
                return;
            }

            const factor = size;

            hiddenFactor.value = factor.toFixed(6);

            result.textContent = 'Conversion Factor: ' + factor.toFixed(6);

        }

    }

    // When Unit or Base Unit Changes
    document.addEventListener('change', function(event) {

        if (event.target.classList.contains('additional-unit-select')) {

            calculateConversion(event.target.closest('.unit-row'));

        }

        if (event.target.id === 'base_unit') {

            document.querySelectorAll('.unit-row').forEach(row => {

                calculateConversion(row);

            });

        }

    });

    // When Unit Size Changes
    document.addEventListener('input', function(event) {

        if (event.target.classList.contains('unit-size-input')) {

            calculateConversion(event.target.closest('.unit-row'));

        }

    });

    // Validate Before Submit
    document.querySelector('form').addEventListener('submit', function(event) {

        const baseUnit = document.getElementById('base_unit');

        const baseType = baseUnit.options[baseUnit.selectedIndex]?.dataset.type;

        const error = document.getElementById('unit-error');

        error.classList.add('hidden');

        const rows = document.querySelectorAll('.unit-row');

        const selectedUnits = [];

        for (const row of rows) {

            const select = row.querySelector('.additional-unit-select');

            const factor = row.querySelector('.conversion-factor');

            if (!select.value) {
                continue;
            }

            const option = select.options[select.selectedIndex];

            // Check Unit Type
            if (option.dataset.type !== baseType || !factor.value) {

                event.preventDefault();

                error.textContent = 'Please select units of the same type and enter a valid size.';

                error.classList.remove('hidden');

                select.focus();

                return;

            }

            // Base Unit Cannot Be Additional Unit
            if (select.value === baseUnit.value) {

                event.preventDefault();

                error.textContent = 'Base unit cannot be selected as an additional unit.';

                error.classList.remove('hidden');

                select.focus();

                return;

            }

            // Prevent Duplicate Units
            if (selectedUnits.includes(select.value)) {

                event.preventDefault();

                error.textContent = 'You cannot select the same additional unit twice.';

                error.classList.remove('hidden');

                select.focus();

                return;

            }

            selectedUnits.push(select.value);

        }

    });

    // Product Image Preview
    document.addEventListener('DOMContentLoaded', function() {

        const imageInput = document.getElementById('product-image');

        const imagePreview = document.getElementById('image-preview');

        const imagePlaceholder = document.getElementById('image-placeholder');

        imageInput.addEventListener('change', function() {

            const file = this.files[0];

            if (!file) {
                imagePreview.src = '';
                imagePreview.classList.add('hidden');
                imagePlaceholder.classList.remove('hidden');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                alert('Please select a JPG, PNG or WEBP image.');

                this.value = '';

                return;

            }

            if (file.size > 2 * 1024 * 1024) {

                alert('Image size must not exceed 2MB.');

                this.value = '';

                return;

            }

            const reader = new FileReader();

            reader.onload = function(event) {

                imagePreview.src = event.target.result;

                imagePreview.classList.remove('hidden');

                imagePlaceholder.classList.add('hidden');

            };

            reader.readAsDataURL(file);

        });

    });

</script>

@endsection

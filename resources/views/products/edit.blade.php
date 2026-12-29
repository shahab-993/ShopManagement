
@extends('layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Edit Product</h2>
        <p class="text-sm text-gray-500 mt-1">
            Update the product information below.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <form action="{{ route('products.update', $product) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Product Name --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Product Name *
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $product->name) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                           required>

                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Product Code --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Product Code *
                    </label>

                    <input type="text"
                           name="code"
                           value="{{ old('code', $product->code) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                           required>

                    @error('code')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Category *
                    </label>

                    <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                            required>

                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Base Unit --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Base Unit *
                    </label>

                    <select name="unit_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                            required>

                        <option value="">Select Unit</option>

                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}"
                                {{ old('unit_id', $product->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }} ({{ $unit->short_name }})
                            </option>
                        @endforeach

                    </select>

                    @error('unit_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Purchase Price --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Purchase Price (AFN) *
                    </label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="purchase_price"
                           value="{{ old('purchase_price', $product->purchase_price) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                           required>

                    @error('purchase_price')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Selling Price --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Selling Price (AFN) *
                    </label>

                    <input type="number"
                           step="0.01"
                           min="0"
                           name="selling_price"
                           value="{{ old('selling_price', $product->selling_price) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none"
                           required>

                    @error('selling_price')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Minimum Stock --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Minimum Stock
                    </label>

                    <input type="number"
                           step="0.001"
                           min="0"
                           name="minimum_stock"
                           value="{{ old('minimum_stock', $product->minimum_stock) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none">

                    @error('minimum_stock')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Product Image --}}
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Product Image
                    </label>

                    {{-- Current Image Preview --}}
                    <div class="mb-3">

                        @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))

                            <img id="image-preview"
                                 src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-32 h-32 rounded-xl object-cover border border-gray-200 shadow-sm">

                        @else

                            <div id="image-placeholder"
                                 class="w-32 h-32 rounded-xl bg-gray-100 border border-gray-200 flex flex-col items-center justify-center text-gray-400">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-10 h-10"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M3 16l5-5a2 2 0 012.828 0L15 15m-2-2l1-1a2 2 0 012.828 0L21 16M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00 2 2z"/>

                                    <circle cx="8.5" cy="8.5" r="1.5"/>

                                </svg>

                                <span class="text-xs mt-1">No Image</span>
                            </div>

                            <img id="image-preview"
                                 src=""
                                 alt="New product image preview"
                                 class="hidden w-32 h-32 rounded-xl object-cover border border-gray-200 shadow-sm">

                        @endif

                    </div>

                    <input type="file"
                           id="product-image"
                           name="image"
                           accept="image/jpeg,image/png,image/webp"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm">

                    <p class="text-xs text-gray-400 mt-2">
                        JPG, PNG or WEBP. Maximum size: 2MB.
                    </p>

                    @error('image')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-semibold mb-2">
                        Description
                    </label>

                    <textarea name="description"
                              rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Status --}}
                <div class="md:col-span-2">

                    <label class="flex items-center gap-2 cursor-pointer">

                        <input type="checkbox"
                               name="status"
                               value="1"
                               {{ old('status', $product->status) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 rounded">

                        <span class="text-sm font-semibold text-gray-700">
                            Active Product
                        </span>

                    </label>

                    @error('status')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-100">

                <a href="{{ route('products.index') }}"
                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold transition">
                    Update Product
                </button>

            </div>

        </form>

    </div>

</div>

{{-- Image Preview Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const imageInput = document.getElementById('product-image');
        const imagePreview = document.getElementById('image-preview');
        const imagePlaceholder = document.getElementById('image-placeholder');

        if (imageInput && imagePreview) {

            imageInput.addEventListener('change', function (event) {

                const file = event.target.files[0];

                if (!file) {
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image.');
                    imageInput.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (e) {

                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');

                    if (imagePlaceholder) {
                        imagePlaceholder.classList.add('hidden');
                    }

                };

                reader.readAsDataURL(file);

            });

        }

    });
</script>

@endsection

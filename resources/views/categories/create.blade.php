
@extends('layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add New Category')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Add New Category
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Create a new category for your products.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="space-y-6">

                {{-- Category Name --}}
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-800 mb-2">
                        Category Name <span style="color: #dc2626;">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        placeholder="Enter category name"
                        required
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >

                    @error('name')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-bold text-gray-800 mb-2">
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Write a short description..."
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-sm font-bold text-gray-800 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none"
                    >
                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200">

                    {{-- Cancel --}}
                    <a
                        href="{{ route('categories.index') }}"
                        style="background-color: #e5e7eb; color: #1f2937; border: 1px solid #9ca3af;"
                        class="inline-flex items-center justify-center px-6 py-3 font-bold rounded-lg hover:opacity-80 transition"
                    >
                        Cancel
                    </a>

                    {{-- Save --}}
                    <button
                        type="submit"
                        style="background-color: #1d4ed8; color: white; border: 1px solid #1e40af;"
                        class="inline-flex items-center justify-center px-6 py-3 font-bold rounded-lg shadow-md hover:opacity-90 transition"
                    >
                        Save Category
                    </button>

                </div>

            </div>
        </form>

    </div>

</div>

@endsection

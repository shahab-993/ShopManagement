
@extends('layouts.app')

@section('title', 'Edit Unit')
@section('page-title', 'Edit Unit')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Unit
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Update the information of this measurement unit.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

        <form action="{{ route('units.update', $unit->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Unit Name --}}
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-800 mb-2">
                        Unit Name <span style="color: #dc2626;">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $unit->name) }}"
                        placeholder="Example: Kilogram, Piece, Carton"
                        required
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >

                    @error('name')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Short Name --}}
                <div>
                    <label for="short_name" class="block text-sm font-bold text-gray-800 mb-2">
                        Short Name <span style="color: #dc2626;">*</span>
                    </label>

                    <input
                        type="text"
                        name="short_name"
                        id="short_name"
                        value="{{ old('short_name', $unit->short_name) }}"
                        placeholder="Example: KG, PCS, CTN"
                        required
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >

                    @error('short_name')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Unit Type --}}
                <div>
                    <label for="type" class="block text-sm font-bold text-gray-800 mb-2">
                        Unit Type <span style="color: #dc2626;">*</span>
                    </label>

                    <select
                        name="type"
                        id="type"
                        required
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none"
                    >
                        <option value="weight" {{ old('type', $unit->type) == 'weight' ? 'selected' : '' }}>
                            Weight (KG, Half KG, Pao...)
                        </option>

                        <option value="count" {{ old('type', $unit->type) == 'count' ? 'selected' : '' }}>
                            Count / Package (Piece, Carton, Bag...)
                        </option>
                    </select>

                    @error('type')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-2">
                        Weight is for products measured by weight. Count is for products sold by pieces or packages.
                    </p>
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
                    >{{ old('description', $unit->description) }}</textarea>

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
                        <option value="1" {{ old('status', $unit->status) == '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('status', $unit->status) == '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200">

                    <a
                        href="{{ route('units.index') }}"
                        style="background-color: #e5e7eb; color: #1f2937; border: 1px solid #9ca3af;"
                        class="inline-flex items-center justify-center px-6 py-3 font-bold rounded-lg hover:opacity-80 transition"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        style="background-color: #1d4ed8; color: white; border: 1px solid #1e40af;"
                        class="inline-flex items-center justify-center px-6 py-3 font-bold rounded-lg shadow-md hover:opacity-90 transition"
                    >
                        Update Unit
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection

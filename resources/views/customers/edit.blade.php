
@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Customer
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Update the information of this customer.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">

        <form action="{{ route('customers.update', $customer->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="space-y-6">

                {{-- Customer Name --}}
                <div>
                    <label for="name" class="block text-sm font-bold text-gray-800 mb-2">
                        Customer Name <span style="color: #dc2626;">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $customer->name) }}"
                        placeholder="Enter customer name"
                        required
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >

                    @error('name')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block text-sm font-bold text-gray-800 mb-2">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        value="{{ old('phone', $customer->phone) }}"
                        placeholder="Enter phone number"
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >

                    @error('phone')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="block text-sm font-bold text-gray-800 mb-2">
                        Address
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        rows="3"
                        placeholder="Enter customer address"
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >{{ old('address', $customer->address) }}</textarea>

                    @error('address')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Notes --}}
                <div>
                    <label for="notes" class="block text-sm font-bold text-gray-800 mb-2">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        id="notes"
                        rows="3"
                        placeholder="Additional information about the customer..."
                        class="w-full px-4 py-3 bg-white text-gray-900 border border-gray-400 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-600 outline-none transition"
                    >{{ old('notes', $customer->notes) }}</textarea>

                    @error('notes')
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
                        <option value="1" {{ old('status', $customer->status) == '1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('status', $customer->status) == '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <p class="text-sm mt-2 font-medium" style="color: #dc2626;">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200">

                    <a
                        href="{{ route('customers.index') }}"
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
                        Update Customer
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection


@extends('layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Categories
            </h2>

            <p class="text-sm text-gray-600 mt-1">
                Manage your product categories
            </p>
        </div>

        <a href="{{ route('categories.create') }}"
           style="background-color: #1d4ed8; color: white; border: 1px solid #1e40af;"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 mb-2 rounded-lg font-bold shadow-md hover:opacity-90 transition">

            <span class="text-xl">+</span>
            <span>Add New Category</span>
        </a>

    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Total Categories
            </p>

            <h3 class="text-3xl font-bold text-gray-900 mt-2">
                {{ $categories->total() }}
            </h3>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Current Page
            </p>

            <h3 class="text-3xl font-bold text-blue-700 mt-2">
                {{ $categories->currentPage() }}
            </h3>
        </div>

    </div>

    {{-- Categories Table --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900">
                Categories List
            </h3>

            <p class="text-sm text-gray-600 mt-1">
                All registered product categories
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-800">
                    <tr>
                        <th class="px-6 py-4 font-bold">#</th>
                        <th class="px-6 py-4 font-bold">Category Name</th>
                        <th class="px-6 py-4 font-bold">Description</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Created Date</th>
                        <th class="px-6 py-4 font-bold text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($categories as $category)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-700">
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $category->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $category->description ?: 'No description' }}
                            </td>

                            <td class="px-6 py-4">

                                @if($category->status)

                                    <span style="background-color: #dcfce7; color: #166534; border: 1px solid #86efac;"
                                          class="inline-block px-3 py-1 rounded-full text-xs font-bold">
                                        Active
                                    </span>

                                @else

                                    <span style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;"
                                          class="inline-block px-3 py-1 rounded-full text-xs font-bold">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $category->created_at->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center items-center gap-3">

                                    {{-- Edit Button --}}
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       style="background-color: #dbeafe; color: #1e40af; border: 1px solid #93c5fd;"
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-lg font-bold hover:opacity-80 transition">
                                        Edit
                                    </a>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-lg font-bold hover:opacity-80 transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">

                                <div class="text-4xl mb-3">📁</div>

                                <h3 class="text-gray-800 font-bold">
                                    No Categories Found
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Start by adding your first category.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($categories->hasPages())

            <div class="p-6 border-t border-gray-200">
                {{ $categories->links() }}
            </div>

        @endif

    </div>

</div>

@endsection


@extends('layouts.app')

@section('title', 'Units')
@section('page-title', 'Units')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Units
            </h2>

            <p class="text-sm text-gray-600 mt-1">
                Manage product measurement units
            </p>
        </div>

        <a href="{{ route('units.create') }}"
           style="background-color: #1d4ed8; color: white; border: 1px solid #1e40af;"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg font-bold shadow-md hover:opacity-90 transition">

            <span class="text-xl">+</span>
            <span>Add New Unit</span>
        </a>

    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Total Units
            </p>

            <h3 class="text-3xl font-bold text-gray-900 mt-2">
                {{ $units->total() }}
            </h3>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Current Page
            </p>

            <h3 class="text-3xl font-bold mt-2" style="color: #1d4ed8;">
                {{ $units->currentPage() }}
            </h3>
        </div>

    </div>

    {{-- Search --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">

        <form action="{{ route('units.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by unit name or short name..."
                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg outline-none"
            >

            <button
                type="submit"
                style="background-color: #1d4ed8; color: white;"
                class="px-6 py-3 rounded-lg font-bold hover:opacity-90 transition"
            >
                Search
            </button>

            <a
                href="{{ route('units.index') }}"
                style="background-color: #e5e7eb; color: #1f2937;"
                class="inline-flex items-center justify-center px-6 py-3 rounded-lg font-bold hover:opacity-80 transition"
            >
                Reset
            </a>

        </form>

    </div>

    {{-- Units Table --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900">
                Units List
            </h3>

            <p class="text-sm text-gray-600 mt-1">
                All registered measurement units
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-800">
                    <tr>
                        <th class="px-6 py-4 font-bold">#</th>
                        <th class="px-6 py-4 font-bold">Unit Name</th>
                        <th class="px-6 py-4 font-bold">Short Name</th>
                        <th class="px-6 py-4 font-bold">Type</th>
                        <th class="px-6 py-4 font-bold">Description</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($units as $unit)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-700">
                                {{ $units->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $unit->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $unit->short_name }}
                            </td>

                            <td class="px-6 py-4">

                                @if($unit->type === 'weight')
                                    <span style="background-color: #dbeafe; color: #1e40af; border: 1px solid #93c5fd;"
                                          class="inline-block px-3 py-1 rounded-full text-xs font-bold">
                                        Weight
                                    </span>
                                @else
                                    <span style="background-color: #f3e8ff; color: #7e22ce; border: 1px solid #d8b4fe;"
                                          class="inline-block px-3 py-1 rounded-full text-xs font-bold">
                                        Count / Package
                                    </span>
                                @endif

                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $unit->description ?: 'No description' }}
                            </td>

                            <td class="px-6 py-4">

                                @if($unit->status)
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

                            <td class="px-6 py-4">

                                <div class="flex items-center gap-3">

                                    <a href="{{ route('units.edit', $unit->id) }}"
                                       style="background-color: #dbeafe; color: #1e40af; border: 1px solid #93c5fd;"
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-lg font-bold hover:opacity-80 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('units.destroy', $unit->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this unit?')">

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
                            <td colspan="7" class="px-6 py-12 text-center">

                                <div class="text-4xl mb-3">📏</div>

                                <h3 class="text-gray-800 font-bold">
                                    No Units Found
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Start by adding your first measurement unit.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($units->hasPages())
            <div class="p-6 border-t border-gray-200">
                {{ $units->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

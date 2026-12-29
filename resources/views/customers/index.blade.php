
@extends('layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                Customers
            </h2>

            <p class="text-sm text-gray-600 mt-1">
                Manage your shop customers
            </p>
        </div>

        <a href="{{ route('customers.create') }}"
           style="background-color: #1d4ed8; color: white; border: 1px solid #1e40af;"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg font-bold shadow-md hover:opacity-90 transition">

            <span class="text-xl">+</span>
            <span>Add New Customer</span>
        </a>

    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Total Customers
            </p>

            <h3 class="text-3xl font-bold text-gray-900 mt-2">
                {{ $customers->total() }}
            </h3>
        </div>

        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
            <p class="text-sm font-medium text-gray-600">
                Current Page
            </p>

            <h3 class="text-3xl font-bold mt-2" style="color: #1d4ed8;">
                {{ $customers->currentPage() }}
            </h3>
        </div>

    </div>

    {{-- Search --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">

        <form action="{{ route('customers.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by customer name or phone..."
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
                href="{{ route('customers.index') }}"
                style="background-color: #e5e7eb; color: #1f2937;"
                class="inline-flex items-center justify-center px-6 py-3 rounded-lg font-bold hover:opacity-80 transition"
            >
                Reset
            </a>

        </form>

    </div>

    {{-- Customers Table --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900">
                Customers List
            </h3>

            <p class="text-sm text-gray-600 mt-1">
                All registered customers
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-800">
                    <tr>
                        <th class="px-6 py-4 font-bold">#</th>
                        <th class="px-6 py-4 font-bold">Customer Name</th>
                        <th class="px-6 py-4 font-bold">Phone</th>
                        <th class="px-6 py-4 font-bold">Address</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 font-bold">Created Date</th>
                        <th class="px-6 py-4 font-bold text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($customers as $customer)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-gray-700">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $customer->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $customer->phone ?: '—' }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $customer->address ?: '—' }}
                            </td>

                            <td class="px-6 py-4">

                                @if($customer->status)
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
                                {{ $customer->created_at->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center items-center gap-3">

                                    {{-- Edit --}}
                                    <a href="{{ route('customers.edit', $customer->id) }}"
                                       style="background-color: #dbeafe; color: #1e40af; border: 1px solid #93c5fd;"
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-lg font-bold hover:opacity-80 transition">
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('customers.destroy', $customer->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this customer?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            style="background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;"
                                            class="inline-flex items-center justify-center px-4 py-2 rounded-lg font-bold hover:opacity-80 transition"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">

                                <div class="text-4xl mb-3">👥</div>

                                <h3 class="text-gray-800 font-bold">
                                    No Customers Found
                                </h3>

                                <p class="text-sm text-gray-600 mt-1">
                                    Start by adding your first customer.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="p-6 border-t border-gray-200">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

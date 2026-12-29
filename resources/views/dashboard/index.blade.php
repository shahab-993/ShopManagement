
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="space-y-8">

    {{-- Welcome Section --}}
    <div class="bg-gradient-to-r from-slate-900 to-blue-900 rounded-2xl p-8 text-white shadow-lg">
        <h2 class="text-2xl font-bold">Welcome to Shop Management</h2>
        <p class="mt-2 text-slate-300">
            Manage your shop, monitor sales and control your inventory.
        </p>
        <p class="mt-4 text-sm text-slate-300">
            {{ now()->format('l, d F Y') }}
        </p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Products</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-800">
                        {{ number_format($totalProducts) }}
                    </h3>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">
                    📦
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Customers</p>
                    <h3 class="text-3xl font-bold mt-2 text-gray-800">
                        {{ number_format($totalCustomers) }}
                    </h3>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
                    👥
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Sales</p>
                    <h3 class="text-2xl font-bold mt-2 text-green-600">
                        {{ number_format($totalSales, 2) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">AFN</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
                    💰
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Purchases</p>
                    <h3 class="text-2xl font-bold mt-2 text-blue-600">
                        {{ number_format($totalPurchases, 2) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">AFN</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">
                    🛒
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Total Expenses</p>
                    <h3 class="text-2xl font-bold mt-2 text-red-600">
                        {{ number_format($totalExpenses, 2) }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">AFN</p>
                </div>
                <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center text-2xl">
                    💳
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Low Stock Products</p>
                    <h3 class="text-3xl font-bold mt-2 text-orange-600">
                        {{ $lowStockProducts->count() }}
                    </h3>
                </div>
                <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center text-2xl">
                    ⚠️
                </div>
            </div>
        </div>

    </div>

    {{-- Low Stock Products --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Low Stock Products</h3>
                <p class="text-sm text-gray-500 mt-1">Products that need restocking</p>
            </div>

            <a href="{{ route('products.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                View All →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">Code</th>
                        <th class="px-6 py-4">Current Stock</th>
                        <th class="px-6 py-4">Minimum Stock</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($lowStockProducts as $product)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $product->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $product->code }}
                            </td>

                            <td class="px-6 py-4">
                                {{ number_format($product->quantity, 3) }}
                                {{ $product->unit?->short_name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ number_format($product->minimum_stock, 3) }}
                                {{ $product->unit?->short_name }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                    Low Stock
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                No low stock products found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    {{-- Recent Sales --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Recent Sales</h3>
                <p class="text-sm text-gray-500 mt-1">Latest sales transactions</p>
            </div>

            <a href="{{ route('sales.index') }}"
               class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                View All →
            </a>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4">Invoice Number</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Total Amount</th>
                        <th class="px-6 py-4">Payment Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($recentSales as $sale)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $sale->invoice_number }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $sale->customer?->name ?? 'Walk-in Customer' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $sale->sale_date }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ number_format($sale->total_amount, 2) }} AFN
                            </td>

                            <td class="px-6 py-4">
                                @if($sale->payment_status === 'paid')
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Paid
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                        Partial
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10  text-center text-gray-500">
                                No sales records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

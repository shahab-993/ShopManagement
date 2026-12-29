
@extends('layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Products</h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage your shop products and stock.
            </p>
        </div>

        <a href="{{ route('products.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold text-center transition">
            + Add New Product
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Total Products</p>
            <h3 class="text-2xl font-bold text-gray-900 mt-2">
                {{ $products->total() }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Active Products</p>
            <h3 class="text-2xl font-bold text-green-600 mt-2">
                {{ \App\Models\Product::where('status', true)->count() }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Inactive Products</p>
            <h3 class="text-2xl font-bold text-red-600 mt-2">
                {{ \App\Models\Product::where('status', false)->count() }}
            </h3>
        </div>

    </div>

    {{-- Search --}}
    <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">

        <form action="{{ route('products.index') }}"
              method="GET"
              class="flex flex-col sm:flex-row gap-3">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by product name or code..."
                   class="border border-gray-300 rounded-lg px-4 py-2 flex-1 focus:ring-2 focus:ring-blue-500 outline-none">

            <select name="category_id"
                    class="border border-gray-300 rounded-lg px-4 py-2">
                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                Search
            </button>

            <a href="{{ route('products.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-center">
                Reset
            </a>

        </form>
    </div>

    {{-- Products Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-lg text-gray-800">Products List</h3>
            <p class="text-sm text-gray-500 mt-1">
                All registered shop products.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Product</th>
                        <th class="px-5 py-4">Code</th>
                        <th class="px-5 py-4">Category</th>
                        <th class="px-5 py-4">Base Unit</th>
                        <th class="px-5 py-4">Purchase Price</th>
                        <th class="px-5 py-4">Selling Price</th>
                        <th class="px-5 py-4">Stock</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($products as $product)

                        <tr class="hover:bg-blue-50/40 transition">

                            {{-- Number --}}
                            <td class="px-5 py-4 text-gray-500">
                                {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                            </td>

                            {{-- Product Image and Name --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3 min-w-[190px]">

                                    @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))

                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-14 h-14 rounded-xl object-cover border border-gray-200 shadow-sm">

                                    @else

                                        <div class="w-14 h-14 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="w-7 h-7 text-gray-400"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.5">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M3 16l5-5a2 2 0 012.828 0L15 15m-2-2l1-1a2 2 0 012.828 0L21 16M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                            </svg>
                                        </div>

                                    @endif

                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $product->name }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            Product
                                        </p>
                                    </div>

                                </div>

                            </td>

                            {{-- Code --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $product->code }}
                            </td>

                            {{-- Category --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $product->category->name ?? '-' }}
                            </td>

                            {{-- Unit --}}
                            <td class="px-5 py-4">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-lg text-xs font-medium">
                                    {{ $product->unit->short_name ?? '-' }}
                                </span>
                            </td>

                            {{-- Purchase Price --}}
                            <td class="px-5 py-4 text-gray-700 whitespace-nowrap">
                                {{ number_format($product->purchase_price, 2) }} AFN
                            </td>

                            {{-- Selling Price --}}
                            <td class="px-5 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                {{ number_format($product->selling_price, 2) }} AFN
                            </td>

                            {{-- Stock --}}
                            <td class="px-5 py-4 font-semibold text-blue-700 whitespace-nowrap">
                                {{ number_format($product->quantity, 3) }}
                                {{ $product->unit->short_name ?? '' }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if($product->status)

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Active
                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-center items-center gap-2">

                                    <a href="{{ route('products.edit', $product) }}"
                                       class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg text-xs font-semibold">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg text-xs font-semibold">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center py-12">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                        <span class="text-3xl">📦</span>
                                    </div>

                                    <p class="font-semibold text-gray-700">
                                        No products found.
                                    </p>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Add your first product to get started.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="p-5 border-t border-gray-100">
            {{ $products->links() }}
        </div>

    </div>

</div>
@endsection

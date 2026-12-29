<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'unit'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('status', true)->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('status', true)->get();
        $units = Unit::where('status', true)->get();

        return view('products.create', compact('categories', 'units'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $additionalUnits = $data['additional_units'] ?? [];

        unset($data['additional_units']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        DB::transaction(function () use ($data, $additionalUnits) {

            $baseUnit = Unit::where('status', true)
                ->findOrFail($data['unit_id']);

            // د اضافي واحدونو اعتبار
            foreach ($additionalUnits as $additionalUnit) {

                $unit = Unit::where('status', true)
                    ->findOrFail($additionalUnit['unit_id']);

                if ($unit->id == $baseUnit->id) {
                    throw ValidationException::withMessages([
                        'additional_units' =>
                            'The base unit cannot be added again.',
                    ]);
                }

                if ($unit->type !== $baseUnit->type) {
                    throw ValidationException::withMessages([
                        'additional_units' =>
                            'Additional units must have the same type as the base unit.',
                    ]);
                }
            }

            // د محصول ثبتول
            $product = Product::create($data);

            // اصلي واحد
            ProductUnit::create([
                'product_id' => $product->id,
                'unit_id' => $baseUnit->id,
                'conversion_factor' => 1,
                'is_default' => true,
            ]);

            // اضافي واحدونه
            foreach ($additionalUnits as $additionalUnit) {
                ProductUnit::create([
                    'product_id' => $product->id,
                    'unit_id' => $additionalUnit['unit_id'],
                    'conversion_factor' => $additionalUnit['conversion_factor'],
                    'is_default' => false,
                ]);
            }
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('status', true)->get();
        $units = Unit::where('status', true)->get();

        return view('products.edit', compact(
            'product',
            'categories',
            'units'
        ));
    }

    public function update(
        UpdateProductRequest $request,
        Product $product
    ): RedirectResponse {
        $data = $request->validated();

        if ($product->unit_id != $data['unit_id']) {

            if (
                $product->purchaseItems()->exists() ||
                $product->saleItems()->exists() ||
                $product->quantity > 0
            ) {
                throw ValidationException::withMessages([
                    'unit_id' =>
                        'You cannot change the base unit because this product has stock or transaction records.',
                ]);
            }

            $product->productUnits()->delete();

            ProductUnit::create([
                'product_id' => $product->id,
                'unit_id' => $data['unit_id'],
                'conversion_factor' => 1,
                'is_default' => true,
            ]);
        }

        if ($request->hasFile('image')) {

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (
            $product->purchaseItems()->exists() ||
            $product->saleItems()->exists() ||
            $product->stockMovements()->exists()
        ) {
            return redirect()
                ->route('products.index')
                ->with('error', 'This product has transaction records and cannot be deleted.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}

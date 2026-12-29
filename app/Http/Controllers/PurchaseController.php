<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;



class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $purchases = Purchase::with('user')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('purchase_number', 'like', "%{$search}%")
                      ->orWhere('supplier_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('purchases.index', compact('purchases'));
    }

    public function create(): View
    {
        $products = Product::where('status', true)
            ->with(['unit', 'productUnits.unit'])
            ->get();

        return view('purchases.create', compact('products'));
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {

            $data = $request->validated();

            $totalAmount = 0;

            foreach ($data['items'] as $item) {
                $totalAmount += $item['quantity'] * $item['purchase_price'];
            }

            $paidAmount = $data['paid_amount'];

            if ($paidAmount > $totalAmount) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'paid_amount' => 'Paid amount cannot exceed total amount.',
                ]);
            }

            $purchase = Purchase::create([
                'purchase_number' => 'PUR-' . now()->format('YmdHis'),
                'supplier_name' => $data['supplier_name'] ?? null,
                'supplier_phone' => $data['supplier_phone'] ?? null,
                'purchase_date' => $data['purchase_date'],
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $totalAmount - $paidAmount,
                'notes' => $data['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);

            foreach ($data['items'] as $item) {

                $product = Product::with('unit')->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $productUnit = $product->productUnits()
                    ->with('unit')
                    ->where('unit_id', $item['unit_id'])
                    ->first();

                if (!$productUnit) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'Selected unit does not belong to this product.',
                    ]);
                }

                if ($productUnit->unit->type !== $product->unit->type) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'Unit type does not match the product base unit.',
                    ]);
                }

                $factor = (float) $productUnit->conversion_factor;
                $baseQuantity = (float) $item['quantity'] * $factor;

                $stockBefore = (float) $product->quantity;
                $stockAfter = $stockBefore + $baseQuantity;

                $purchase->items()->create([
                    'product_id' => $product->id,
                    'unit_name' => $productUnit->unit->name,
                    'conversion_factor' => $factor,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $item['purchase_price'],
                    'total_price' => $item['quantity'] * $item['purchase_price'],
                ]);

                $product->update([
                    'quantity' => $stockAfter,
                    'purchase_price' => $item['purchase_price'] / $factor,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'purchase',
                    'direction' => 'in',
                    'quantity' => $baseQuantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'note' => 'Purchase stock added.',
                    'user_id' => auth()->id(),
                ]);
            }
        });

        return redirect()
            ->route('purchases.index')
            ->with('success', 'Purchase created successfully.');
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['items.product', 'user']);

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase): View
    {
        $purchase->load('items');

        $products = Product::where('status', true)
            ->with(['unit', 'productUnits.unit'])
            ->get();

        return view('purchases.edit', compact('purchase', 'products'));
    }

    public function update(
        UpdatePurchaseRequest $request,
        Purchase $purchase
    ): RedirectResponse {
        return back()->with(
            'error',
            'Purchase editing is not available yet.'
        );
    }

    public function destroy(Purchase $purchase): RedirectResponse
    {
        return back()->with(
            'error',
            'Purchase deletion is not available yet.'
        );
    }
}

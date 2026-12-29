<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::with('customer', 'user')
            ->when($request->search, function ($query, $search) {
                $query->where('invoice_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $products = Product::where('status', true)
            ->with(['unit', 'productUnits.unit'])
            ->get();

        $customers = Customer::where('status', true)->get();

        return view('sales.create', compact('products', 'customers'));
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {

            $data = $request->validated();
            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $subtotal += $item['quantity'] * $item['selling_price'];
            }

            $discount = $data['discount'];
            $totalAmount = $subtotal - $discount;
            $paidAmount = $data['paid_amount'];

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Discount cannot exceed subtotal.',
                ]);
            }

            if ($paidAmount > $totalAmount) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Paid amount cannot exceed total amount.',
                ]);
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis'),
                'customer_id' => $data['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'sale_date' => $data['sale_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $totalAmount - $paidAmount,
                'payment_status' => $paidAmount >= $totalAmount ? 'paid' : 'partial',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {

                $product = Product::with('unit')->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $productUnit = $product->productUnits()
                    ->with('unit')
                    ->where('unit_id', $item['unit_id'])
                    ->first();

                if (!$productUnit) {
                    throw ValidationException::withMessages([
                        'items' => 'Selected unit does not belong to this product.',
                    ]);
                }

                if ($productUnit->unit->type !== $product->unit->type) {
                    throw ValidationException::withMessages([
                        'items' => 'Unit type does not match the product base unit.',
                    ]);
                }

                $factor = (float) $productUnit->conversion_factor;
                $baseQuantity = (float) $item['quantity'] * $factor;

                $stockBefore = (float) $product->quantity;

                if ($baseQuantity > $stockBefore) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for product: {$product->name}",
                    ]);
                }

                $stockAfter = $stockBefore - $baseQuantity;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_name' => $productUnit->unit->name,
                    'conversion_factor' => $factor,
                    'quantity' => $item['quantity'],
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $item['selling_price'],
                    'total_price' => $item['quantity'] * $item['selling_price'],
                ]);

                $product->update([
                    'quantity' => $stockAfter,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'sale',
                    'direction' => 'out',
                    'quantity' => $baseQuantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => Sale::class,
                    'reference_id' => $sale->id,
                    'note' => 'Product sold.',
                    'user_id' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale completed successfully.');
    }

    public function show(Sale $sale): View
    {
        $sale->load(['items', 'customer', 'user']);

        return view('sales.show', compact('sale'));
    }
    public function edit(Sale $sale): RedirectResponse
    {
        return redirect()
            ->route('sales.index')
            ->with('error', 'Sale editing is not available yet.');
    }

    public function update(
        UpdateSaleRequest $request,
        Sale $sale
    ): RedirectResponse {
        return back()->with('error', 'Sale editing is not available yet.');
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        return back()->with('error', 'Sale deletion is not available yet.');
    }
}

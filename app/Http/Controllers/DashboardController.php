<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();

        $totalCustomers = \App\Models\Customer::count();

        $totalSales = Sale::sum('total_amount');

        $totalPurchases = Purchase::sum('total_amount');

        $totalExpenses = Expense::sum('amount');

        $lowStockProducts = Product::with('unit')
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->latest()
            ->take(5)
            ->get();

        $recentSales = Sale::with('customer')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalCustomers',
            'totalSales',
            'totalPurchases',
            'totalExpenses',
            'lowStockProducts',
            'recentSales'
        ));
    }
}

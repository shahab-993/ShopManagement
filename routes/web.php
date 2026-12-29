
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SettingController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

// Categories
Route::resource('categories', CategoryController::class);

// Units
Route::resource('units', UnitController::class);

// Customers
Route::resource('customers', CustomerController::class);

// Products
Route::resource('products', ProductController::class);

// Purchases
Route::resource('purchases', PurchaseController::class);

// Sales
Route::resource('sales', SaleController::class);

// Expenses
Route::resource('expenses', ExpenseController::class);

// Settings
Route::get('/settings', [SettingController::class, 'index'])
    ->name('settings.index');

Route::put('/settings', [SettingController::class, 'update'])
    ->name('settings.update');

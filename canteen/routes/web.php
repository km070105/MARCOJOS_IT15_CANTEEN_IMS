<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockEntryController;

// Redirect root to products
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Products
Route::resource('products', ProductController::class)
     ->only(['index', 'show', 'store', 'update', 'destroy']);

// Suppliers
Route::resource('suppliers', SupplierController::class)
     ->only(['index', 'show', 'store', 'update', 'destroy']);

// Stock Entries — uses stock_entries as URL (underscore, not dash)
Route::resource('stock_entries', StockEntryController::class)
     ->only(['index', 'store', 'destroy']);
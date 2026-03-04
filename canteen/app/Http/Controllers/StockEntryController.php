<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    // GET /stock-entries
    public function index()
    {
        $stock_entries = StockEntry::paginate(10);
        $products     = Product::all();
        $suppliers    = Supplier::all();

        return view('stock_entries.index', compact('stock_entries', 'products', 'suppliers'));
    }

    // POST /stock-entries
    public function store(Request $request)
    {
        $data = $request->validate([
            'delivery_reference' => 'required|string|max:100|unique:stock_entries,delivery_reference',
            'product_id'         => 'required|exists:products,id',
            'supplier_id'        => 'required|exists:suppliers,id',
            'quantity'           => 'required|integer|min:1',
        ]);

        // Business Rule 1: delivery_reference unique — handled by validation above
        // Business Rule 2: quantity > 0 — handled by min:1 above
        StockEntry::create($data);

        // Business Rule 3: auto-increment product current_stock
        Product::find($data['product_id'])->increment('current_stock', $data['quantity']);

        return back()->with('success', 'Stock entry recorded. Product stock updated by ' . $data['quantity'] . ' units.');
    }

    // DELETE /stock-entries/{stockEntry}
    public function destroy(StockEntry $stockEntry)
    {
        $ref = $stockEntry->delivery_reference;
        $stockEntry->delete();
        return back()->with('success', 'Entry "' . $ref . '" deleted.');
    }
}
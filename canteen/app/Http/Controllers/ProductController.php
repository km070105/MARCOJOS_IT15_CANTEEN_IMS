<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /products
    public function index()
    {
        $products = Product::with('suppliers')->paginate(10);
        return view('products.index', compact('products'));
    }

    // GET /products/{product}
    public function show(Product $product)
    {
        $product->load('suppliers');
        return view('products.show', compact('product'));
    }

    // POST /products
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_code'  => 'required|string|max:100|unique:products,product_code',
            'product_name'  => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'current_stock' => 'nullable|integer|min:0',
        ]);

        $data['current_stock'] = $data['current_stock'] ?? 0;
        Product::create($data);

        return back()->with('success', 'Product "' . $data['product_name'] . '" created successfully.');
    }

    // PUT /products/{product}
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'product_code' => 'required|string|max:100|unique:products,product_code,' . $product->id,
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
        ]);

        $product->update($data);
        return back()->with('success', 'Product updated successfully.');
    }

    // DELETE /products/{product}
    public function destroy(Product $product)
    {
        $name = $product->product_name;
        $product->delete();
        return back()->with('success', 'Product "' . $name . '" deleted.');
    }
}
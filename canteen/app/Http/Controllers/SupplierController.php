<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // GET /suppliers
    public function index()
    {
        $suppliers = Supplier::paginate(10);
        return view('suppliers.index', compact('suppliers'));
    }

    // GET /suppliers/{supplier}
    public function show(Supplier $supplier)
    {
        $supplier->load('products');
        return view('suppliers.show', compact('supplier'));
    }

    // POST /suppliers
    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_code'  => 'required|string|max:100|unique:suppliers,supplier_code',
            'supplier_name'  => 'required|string|max:255',
            'contact_email'  => 'required|email|unique:suppliers,contact_email',
            'contact_number' => 'nullable|string|max:20',
        ]);

        Supplier::create($data);
        return back()->with('success', 'Supplier "' . $data['supplier_name'] . '" added successfully.');
    }

    // PUT /suppliers/{supplier}
    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'supplier_code'  => 'required|string|max:100|unique:suppliers,supplier_code,' . $supplier->id,
            'supplier_name'  => 'required|string|max:255',
            'contact_email'  => 'required|email|unique:suppliers,contact_email,' . $supplier->id,
            'contact_number' => 'nullable|string|max:20',
        ]);

        $supplier->update($data);
        return back()->with('success', 'Supplier updated successfully.');
    }

    // DELETE /suppliers/{supplier}
    public function destroy(Supplier $supplier)
    {
        $name = $supplier->supplier_name;
        $supplier->delete();
        return back()->with('success', 'Supplier "' . $name . '" deleted.');
    }
}
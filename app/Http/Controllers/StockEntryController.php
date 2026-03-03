<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    public function create()
    {
        $products  = Product::all();
        $suppliers = Supplier::all();
        return view('stock_entries.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'         => 'required|exists:products,id',
            'supplier_id'        => 'required|exists:suppliers,id',
            'quantity'           => 'required|integer|min:1',
            'delivery_reference' => 'required|unique:stock_entries',
        ]);

        StockEntry::create($request->only([
            'product_id',
            'supplier_id',
            'quantity',
            'delivery_reference'
        ]));

        // Business Rule #3: Auto increase current_stock
        $product = Product::findOrFail($request->product_id);
        $product->increment('current_stock', $request->quantity);

        return redirect()->route('products.index')->with('success', 'Stock entry recorded!');
    }
}
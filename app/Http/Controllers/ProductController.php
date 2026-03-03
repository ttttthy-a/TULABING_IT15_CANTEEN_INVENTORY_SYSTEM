<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with('suppliers')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|unique:products',
            'product_name' => 'required',
            'price'        => 'required|numeric|min:0',
        ]);

        Product::create($request->only([
            'product_code',
            'product_name',
            'price'
        ]));

        return redirect()->route('products.index')->with('success', 'Product added!');
    }
}
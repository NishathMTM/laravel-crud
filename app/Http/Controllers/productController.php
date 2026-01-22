<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;

class productController extends Controller
{
    public function index(Request $request)
    {
        $products = product::get();
        return view('products.index', compact('products'));
    }


    public function create(Request $request)
    {
        
        return view('products.create');
    }

    public function store (Request $request)
    {
        $request->validate([
            'name' => 'required',
            'details' => 'required',
        ]);

        product::create([
            'name' => $request->name,
            'details' => $request->details,
        ]);
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(product $product)
    {
        
        return view('products.show', compact('product'));
    }

     public function edit( product $product)
    {
        return view('products.edit', compact('product'));
    }


    public function update (Request $request, product $product)
    {
        
        $request->validate([
            'name' => 'required',
            'details' => 'required',
        ]);

        $product->update([
            'name' => $request->name,
            'details' => $request->details,
        ]);
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy (Request $request, $id)
    {
        
        product::find($id)->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

}


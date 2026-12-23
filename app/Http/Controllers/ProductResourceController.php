<?php

namespace App\Http\Controllers;
use App\Models\Product;

use Illuminate\Http\Request;

class ProductResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = Product::all();

        return view('product-manager-list', [
            'products' => $products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product-create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'name' => 'required',
            'price' => 'required|numeric'
        ]);

        Product::create([
            'name' => $request->name,
            'price' => $request->price
        ]);

        return redirect('/product-manager')
        ->with('success', 'Product added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product_manager)
    {

        return view('product-manager-delete', [
            'product' => $product_manager
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product_manager)
    {
        return view('product-manager-edit', [
            'product' => $product_manager
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product_manager)
    {
        $request->validate([
        'name' => 'required',
        'price' => 'required|numeric'
    ]);

    // $product = Product::findOrFail($id);

    $product_manager->update([
        'name' => $request->name,
        'price' => $request->price
    ]);

    return redirect('/product-manager')
        ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product_manager)
    {
        $product_manager->delete();

    return redirect('/product-manager')
        ->with('success', 'Product deleted successfully!');

        
    }
}

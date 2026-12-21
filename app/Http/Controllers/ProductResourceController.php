<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return 'Product Resource Controller - Index Method';
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return 'Display Add Product Form';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return 'Store New Product';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          return view('product-manager-delete', ['id' => $id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         return view('product-manager-edit', ['id'=>$id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $name = $request->input('name');
       $price = $request->input('price');
       return 'Product ID ='.$id. ' | name =' .$name. ' | price =' .$price;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return 'Deleting Product ID: ' . $id;
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
       $products = $this->getProducts();
    return view('product-listing', ['products'=>$products]);
    }
    public function show($id)
    {
       
         $products = $this->getProducts();
        if(!isset($products[$id -1])){
                    abort(404);
                }
        $index = $id - 1;
        $product = $products[$index];
        
        

        return view('product-details' , ['product' => $product]);
    }
    private function getProducts()
    {
        return [
            ['name' => 'fc11', 'price' => 2500],
            ['name' => 'fc12', 'price' => 3500],
            ['name' => 'fc13', 'price' => 4500]
        ];
    }
}

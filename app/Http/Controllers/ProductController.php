<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return Product::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            "name"=> "required|string|max:255",
            "description" => "nullable|string",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "category_id" => "required|integer|min:0",
        ]);

        $product = Product::create($validated);
        return response()->json($product->makeHidden(['description', 'stock']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        //
        return $product;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        //
        $validated = $request->validate([
            "name"=> "required|string|max:255",
            "description" => "nullable|string",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "category_id" => "required|integer|min:0",
        ]);

        $product->update($validated);
        return response($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        //
        $product->delete();
        return response()->json(null, 204);
    }
}

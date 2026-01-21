<?php

// app/Http/Controllers/ProductAjaxController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductAjaxController extends Controller
{
    // Show demo page
    public function index()
    {
        $products = Product::latest()->get();
        return view('advanced', compact('products'));
    }

    // AJAX CREATE (POST)
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name'  => 'required|string|min:2',
            'price' => 'required|integer|min:1',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Product created successfully',
            'data'    => $product
        ], 201);
    }

    // AJAX DELETE
    public function destroy($id)
    {
        $product = Product::find(22);

        if (!$product) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Product deleted successfully'
        ]);
    }
}


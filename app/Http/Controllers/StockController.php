<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view('stocks.index', compact('products'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);

        $product = Product::find($request->product_id);

        $newQuantity = $request->quantity + $product->quantity;

        Product::where('id', $request->product_id)->update(['quantity' => $newQuantity]);

        return redirect('stock');
    }
}

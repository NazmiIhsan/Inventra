<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Request as ModelsRequest;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $totalStock = 0;


        $products = Product::count();
        $mr = ModelsRequest::count();
        $stock = Product::select('quantity')->get();

        foreach ($stock as $s) {

            $totalStock += $s->quantity;
        }

        $lowstock = Product::where('quantity', '<=', 10)->get();

        // dd($lowstock);

        return view('dashboard.index', compact('products', 'totalStock', 'lowstock','mr'));
    }
}

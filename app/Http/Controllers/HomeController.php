<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Request as ModelsRequest;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ids =  request()->user()->id;
        $name = User::select('name')->where('id', $ids)->first();
        $products = Product::paginate(3);

        //    dd($name);


        return view('customer.dashboard', compact('name', 'products'));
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
        // dd($request);
        $ids =  request()->user()->id;


        ModelsRequest::create(
            [
                'user_id' => $ids,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'status' => 'pending'
            ]
        );

        return redirect()->route('customer.dashboard')->with('success', 'Product requested successfully!');
    }

    public function myrequest()
    {
        $ids =  request()->user()->id;
        $req = ModelsRequest::where('user_id', $ids)
        ->join('products as p', 'p.id', 'product_id')
        ->select('requests.status', 'p.name', 'requests.id', 'requests.created_at', 'requests.quantity')
        ->get();

        // dd($req);

        return view('customer.myrequest', compact('req'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

    {
        if (request()->user()->role !== 'admin') abort(403);

        $users = User::whereIn('role', ['staff', 'admin'])->get();

        return view('staff.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->role);



        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);




        return redirect()->route('staff.index')->with('success', 'Staff added successfully!');
    }



    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // dd($request);

        $user->update(
            [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role
            ]
        );

        return redirect()->route('staff.index')->with('success', 'Staff updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd($id);

        User::destroy($id);
        return redirect()->route('staff.index')->with('success', 'Staff deleted successfully!');
    }
}

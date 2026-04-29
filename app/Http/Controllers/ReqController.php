<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Request as InventoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReqController extends Controller
{
    public function index()
    {
        [$pendingRequests, $changedRequests] = $this->requestList()
            ->get()
            ->partition(fn ($request) => $request->status === 'pending');

        return view('appReq.index', compact('pendingRequests', 'changedRequests'));
    }

    public function changeRequest(Request $request)
    {
        $validated = $request->validate([
            'rID' => ['required', 'integer', 'exists:requests,id'],
            'pID' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        DB::transaction(function () use ($validated) {
            $inventoryRequest = InventoryRequest::where('id', $validated['rID'])
                ->where('product_id', $validated['pID'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($inventoryRequest->status !== 'pending') {
                return;
            }

            if ($validated['status'] === 'approved') {
                $product = Product::where('id', $validated['pID'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $product->update([
                    'quantity' => $product->quantity - $inventoryRequest->quantity,
                ]);
            }

            $inventoryRequest->update([
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('app.request')
            ->with('success', 'Request Updated Successfully');
    }

    private function requestList()
    {
        return InventoryRequest::join('products as p', 'p.id', 'requests.product_id')
            ->join('users as u', 'u.id', 'requests.user_id')
            ->select([
                'requests.id',
                'requests.status',
                'requests.created_at',
                'requests.quantity',
                'p.id as pID',
                'p.name as pname',
                'u.id as userID',
                'u.name',
            ])
            ->latest('requests.created_at');
    }
}

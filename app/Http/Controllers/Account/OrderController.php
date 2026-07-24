<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->orders()->with('items.product')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = auth()->user()->orders()
            ->with(['items.product', 'payments'])
            ->findOrFail($id);

        return view('account.orders.show', compact('order'));
    }
}

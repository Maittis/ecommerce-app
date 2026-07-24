<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();
        $statuses = ['pending_payment', 'pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payments']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending_payment,pending,processing,shipped,delivered,cancelled,refunded',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $timestamps = [];

        if ($newStatus === 'shipped' && $oldStatus !== 'shipped') {
            $timestamps['shipped_at'] = now();
            $timestamps['shipped_by'] = auth()->id();
        }

        if ($newStatus === 'delivered' && $oldStatus !== 'delivered') {
            $timestamps['delivered_at'] = now();
        }

        if ($newStatus === 'cancelled' && !in_array($oldStatus, ['delivered', 'shipped'])) {
            foreach ($order->items as $item) {
                if ($item->product && $item->product->manage_stock) {
                    $item->product->increaseStock($item->quantity);
                }
            }
        }

        $order->update(array_merge(['status' => $newStatus], $timestamps));

        return back()->with('success', "Order #{$order->order_number} status updated to {$newStatus}.");
    }

    public function markPaid(Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'status' => $order->status === 'pending_payment' ? 'pending' : $order->status,
        ]);

        return back()->with('success', "Payment for Order #{$order->order_number} confirmed.");
    }

    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->payments()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}

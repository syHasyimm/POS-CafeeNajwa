<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'table', 'items.product', 'payment']);

        // Search filter
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        // Date filter
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Display the specified order
     */
    public function show(Order $order)
    {
        $order->load(['user', 'table', 'items.product', 'payment']);

        return view('orders.show', compact('order'));
    }

    /**
     * Display receipt for printing
     */
    public function receipt(Order $order)
    {
        $order->load(['user', 'table', 'items.product', 'payment']);

        return view('orders.receipt', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        if ($order->status === 'completed' || $order->status === 'cancelled') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan!');
        }

        $order->update(['status' => 'cancelled']);

        // Release table
        if ($order->table) {
            $order->table->update(['status' => 'available']);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan!');
    }
}

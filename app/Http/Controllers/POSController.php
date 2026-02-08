<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    /**
     * Display the POS interface
     */
    public function index()
    {
        $tables = Table::where('status', 'available')->get();
        $categories = Category::where('is_active', true)->get();
        $products = Product::with('category')
            ->where('is_available', true)
            ->get();

        return view('pos.index', compact('tables', 'categories', 'products'));
    }

    /**
     * Store a new order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,transfer,qris',
            'amount_paid' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['id']);
                $quantity = $item['qty'];
                $itemSubtotal = $product->price * $quantity;
                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $itemSubtotal,
                    'notes' => null,
                ];
            }

            $tax = 0; // No tax
            $total = $subtotal;

            // For non-cash payments, set amount_paid to total
            $amountPaid = $validated['payment_method'] === 'cash' 
                ? ($validated['amount_paid'] ?? $total)
                : $total;

            // Validate cash payment
            if ($validated['payment_method'] === 'cash' && $amountPaid < $total) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uang yang diterima kurang dari total!',
                ], 422);
            }

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'table_id' => $validated['table_id'],
                'status' => 'completed',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => 0,
                'total' => $total,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            // Create payment
            $change = max(0, $amountPaid - $total);
            $order->payment()->create([
                'method' => $validated['payment_method'],
                'amount_paid' => $amountPaid,
                'change' => $change,
                'paid_at' => now(),
            ]);

            // Update table status
            Table::where('id', $validated['table_id'])->update(['status' => 'occupied']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat!',
                'order_id' => $order->id,
                'order' => $order->load(['items.product', 'table', 'payment']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Complete order and release table
     */
    public function complete(Order $order)
    {
        if ($order->status !== 'completed') {
            $order->update(['status' => 'completed']);
        }

        // Release table
        Table::where('id', $order->table_id)->update(['status' => 'available']);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan selesai dan meja sudah tersedia kembali!',
        ]);
    }
}

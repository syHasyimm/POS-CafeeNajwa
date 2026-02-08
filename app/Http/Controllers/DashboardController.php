<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Stats
        $todaySales = Order::whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total');

        $todayOrders = Order::whereDate('created_at', $today)->count();

        $totalProducts = Product::where('is_available', true)->count();

        $availableTables = Table::where('status', 'available')->count();
        $totalTables = Table::count();

        // Recent orders
        $recentOrders = Order::with(['user', 'table', 'items'])
            ->latest()
            ->take(5)
            ->get();

        // Popular products (top 5 by orders)
        $popularProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
                $query->selectRaw('COALESCE(SUM(quantity), 0)');
            }])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todaySales',
            'todayOrders',
            'totalProducts',
            'availableTables',
            'totalTables',
            'recentOrders',
            'popularProducts'
        ));
    }
}

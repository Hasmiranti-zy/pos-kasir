<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display dashboard summary.
     */
    public function index(): View
    {
        $today = Carbon::today();

        // F3.1: Statistics Cards
        $totalProducts = Product::count();
        $totalOrdersToday = Order::whereDate('created_at', $today)->count();
        $incomeToday = (int) Order::whereDate('created_at', $today)->sum('total');
        $totalIncome = (int) Order::sum('total');

        // F3.2: 5 Latest Orders
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // F3.3: Top 5 Best-Selling Products
        $topProducts = Product::with('category')
            ->withSum('orderItems as total_sold', 'quantity')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalOrdersToday',
            'incomeToday',
            'totalIncome',
            'recentOrders',
            'topProducts'
        ));
    }
}

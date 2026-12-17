<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display list of order history with pagination.
     */
    public function index(Request $request): View
    {
        $orders = Order::with(['user', 'items.product'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display order details (receipt).
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'items.product.category']);

        return view('orders.show', compact('order'));
    }
}

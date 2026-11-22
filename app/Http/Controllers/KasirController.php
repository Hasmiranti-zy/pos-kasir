<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KasirController extends Controller
{
    /**
     * Display cashier / POS interface.
     */
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        return view('kasir.index', compact('categories', 'products'));
    }

    /**
     * Store new order from cashier.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'paid' => 'required|integer|min:0',
        ]);

        $paid = (int) $validated['paid'];
        $itemInputs = collect($validated['items']);
        $productIds = $itemInputs->pluck('id')->all();

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $total = 0;
        $orderItemsData = [];

        foreach ($itemInputs as $item) {
            $product = $products->get($item['id']);
            if (!$product) {
                return back()->withInput()->withErrors(['items' => 'Produk tidak ditemukan.']);
            }

            $qty = (int) $item['quantity'];

            // Stock check
            if ($product->stock < $qty) {
                return back()->withInput()->withErrors([
                    'items' => "Stok produk '{$product->name}' tidak mencukupi (sisa: {$product->stock})."
                ]);
            }

            $subtotal = $product->price * $qty;
            $total += $subtotal;

            $orderItemsData[] = [
                'product' => $product,
                'quantity' => $qty,
                'price' => $product->price,
                'subtotal' => $subtotal,
            ];
        }

        // Validate paid >= total
        if ($paid < $total) {
            return back()->withInput()->withErrors([
                'paid' => 'Nominal uang dibayar kurang dari total belanja (Total: Rp ' . number_format($total, 0, ',', '.') . ').'
            ]);
        }

        $change = $paid - $total;

        $order = DB::transaction(function () use ($total, $paid, $change, $orderItemsData) {
            $todayStr = Carbon::now()->format('Ymd');
            $latestOrder = Order::whereDate('created_at', Carbon::today())->latest('id')->first();
            $seq = 1;
            if ($latestOrder && preg_match('/INV-\d{8}-(\d+)/', $latestOrder->order_code, $matches)) {
                $seq = ((int) $matches[1]) + 1;
            }
            $orderCode = sprintf('INV-%s-%04d', $todayStr, $seq);

            $newOrder = Order::create([
                'order_code' => $orderCode,
                'user_id' => auth()->id(),
                'total' => $total,
                'paid' => $paid,
                'change' => $change,
            ]);

            foreach ($orderItemsData as $item) {
                OrderItem::create([
                    'order_id' => $newOrder->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Reduce stock automatically
                $item['product']->decrement('stock', $item['quantity']);
            }

            return $newOrder;
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'redirect' => route('orders.show', $order),
            ]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Transaksi berhasil disimpan!');
    }
}

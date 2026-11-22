<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first() ?? User::first();
        if (!$kasir) {
            return;
        }

        $products = Product::all();
        if ($products->isEmpty()) {
            return;
        }

        // Generate 14 orders across past 7 days and today
        // 4 orders today, 10 orders on previous days
        $orderCount = 14;

        for ($i = 1; $i <= $orderCount; $i++) {
            // First 4 orders today, remaining orders scattered across 1..6 days ago
            $daysAgo = ($i <= 4) ? 0 : (($i - 4) % 6 + 1);
            $orderTime = Carbon::now()->subDays($daysAgo)->subHours(rand(1, 10))->subMinutes(rand(5, 55));
            $orderDateStr = $orderTime->format('Ymd');
            $orderCode = sprintf('INV-%s-%04d', $orderDateStr, $i);

            // Pick 1-4 random products
            $pickedProducts = $products->random(rand(1, min(4, $products->count())));
            $itemsData = [];
            $total = 0;

            foreach ($pickedProducts as $product) {
                $qty = rand(1, 3);
                $subtotal = $product->price * $qty;
                $total += $subtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                    'created_at' => $orderTime,
                    'updated_at' => $orderTime,
                ];
            }

            // Calculate realistic cash paid (round up to nearest 5.000 or 10.000)
            $paid = (int) (ceil($total / 5000) * 5000);
            if ($paid == $total && rand(0, 1) === 1) {
                $paid += (rand(1, 2) * 5000); // customer paid with bigger banknote
            }
            $change = $paid - $total;

            $order = Order::create([
                'order_code' => $orderCode,
                'user_id' => $kasir->id,
                'total' => $total,
                'paid' => $paid,
                'change' => $change,
                'created_at' => $orderTime,
                'updated_at' => $orderTime,
            ]);

            foreach ($itemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * F1: Landing page can be rendered with featured products.
     */
    public function test_landing_page_renders_with_featured_products(): void
    {
        $response = $this->get(route('landing'));

        $response->assertStatus(200);
        $response->assertSee('Warung');
        $response->assertSee('POS');
        $response->assertSee('Kelola Penjualan Toko');
        $response->assertSee('Produk Unggulan');
    }

    /**
     * F2: Login works for dummy accounts and redirects to dashboard.
     */
    public function test_admin_can_login_and_redirect_to_dashboard(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'admin@pos.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_kasir_can_login_and_redirect_to_dashboard(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'kasir@pos.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    /**
     * F2.4: Protected routes redirect guests to login.
     */
    public function test_guests_cannot_access_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('kasir.index'))->assertRedirect(route('login'));
        $this->get(route('products.index'))->assertRedirect(route('login'));
        $this->get(route('orders.index'))->assertRedirect(route('login'));
    }

    /**
     * F3: Dashboard can be accessed by authenticated users.
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::where('role', 'admin')->first();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Penjualan');
        $response->assertSee('Total Produk');
        $response->assertSee('Order Hari Ini');
        $response->assertSee('5 Order Terbaru');
        $response->assertSee('Top 5 Produk Terlaris');
    }

    /**
     * F4: Products page lists products and supports filter and search.
     */
    public function test_products_page_lists_products_and_searches(): void
    {
        $user = User::where('role', 'kasir')->first();

        $response = $this->actingAs($user)->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Produk');
        $response->assertSee('Nasi Goreng');

        // Search test
        $searchResponse = $this->actingAs($user)->get(route('products.index', ['search' => 'Nasi']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Nasi Goreng');
    }

    /**
     * F5: Cashier page loads and order can be created.
     */
    public function test_kasir_page_renders_properly(): void
    {
        $user = User::where('role', 'kasir')->first();

        $response = $this->actingAs($user)->get(route('kasir.index'));

        $response->assertStatus(200);
        $response->assertSee('Mesin Kasir');
        $response->assertSee('Keranjang Pesanan');
    }

    public function test_kasir_can_checkout_and_create_order(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::where('stock', '>', 5)->first();
        $initialStock = $product->stock;

        $qty = 2;
        $total = $product->price * $qty;
        $paid = $total + 5000;

        $response = $this->actingAs($kasir)->post(route('kasir.store'), [
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => $qty,
                ],
            ],
            'paid' => $paid,
        ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $kasir->id,
            'total' => $total,
            'paid' => $paid,
            'change' => 5000,
        ]);

        $latestOrder = Order::latest('id')->first();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $latestOrder->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'price' => $product->price,
            'subtotal' => $total,
        ]);

        // Check stock reduced
        $this->assertEquals($initialStock - $qty, $product->fresh()->stock);

        // Redirects to order receipt
        $response->assertRedirect(route('orders.show', $latestOrder));
    }

    /**
     * F5.7: Validation tests for cashier.
     */
    public function test_checkout_fails_when_paid_less_than_total(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $product = Product::first();

        $response = $this->actingAs($kasir)->post(route('kasir.store'), [
            'items' => [
                [
                    'id' => $product->id,
                    'quantity' => 1,
                ],
            ],
            'paid' => $product->price - 1000,
        ]);

        $response->assertSessionHasErrors(['paid']);
    }

    /**
     * F6: Orders list and receipt view.
     */
    public function test_orders_history_and_receipt_view(): void
    {
        $user = User::where('role', 'kasir')->first();
        $order = Order::first();

        $listResponse = $this->actingAs($user)->get(route('orders.index'));
        $listResponse->assertStatus(200);
        $listResponse->assertSee($order->order_code);

        $showResponse = $this->actingAs($user)->get(route('orders.show', $order));
        $showResponse->assertStatus(200);
        $showResponse->assertSee($order->order_code);
        $showResponse->assertSee('WARUNG POS');
        $showResponse->assertSee('Cetak Struk');
    }
}

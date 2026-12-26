<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_add_update_and_remove_are_visible_to_the_customer(): void
    {
        $product = Product::factory()->create(['name' => 'Loa bàn làm việc', 'stock' => 3, 'status' => 'Đang bán']);

        $this->from(route('products.show', $product))->post(route('cart.store', $product))
            ->assertRedirect(route('products.show', $product))->assertSessionHas('cart', [$product->id => 1]);
        $this->patch(route('cart.update', $product), ['quantity' => 2])->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))->assertOk()->assertSee('Loa bàn làm việc')->assertSee('2 sản phẩm trong giỏ');
        $this->delete(route('cart.destroy', $product->id))->assertRedirect(route('cart.index'))->assertSessionHas('cart', []);
    }

    public function test_checkout_stores_item_snapshots_and_decrements_inventory(): void
    {
        $product = Product::factory()->create(['name' => 'Loa Mini', 'price' => 250000, 'stock' => 4, 'status' => 'Đang bán']);
        $this->withSession(['cart' => [$product->id => 2]]);

        $response = $this->post(route('cart.checkout'), ['customer_name' => 'Hà Thanh Mai', 'customer_phone' => '0911223344', 'total' => 1]);

        $order = Order::query()->sole();
        $response->assertRedirect(route('orders.show', $order))->assertSessionMissing('cart');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'total' => 500000, 'item_count' => 2, 'status' => 'Mới']);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'name' => 'Loa Mini', 'quantity' => 2, 'unit_price' => 250000]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 2]);
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Loa Mini');
    }

    public function test_checkout_rolls_back_stock_when_a_later_product_becomes_unavailable(): void
    {
        $available = Product::factory()->create(['stock' => 5, 'status' => 'Đang bán']);
        $shortage = Product::factory()->create(['stock' => 1, 'status' => 'Đang bán']);
        $cart = [$available->id => 2, $shortage->id => 3];

        $this->withSession(['cart' => $cart])->from(route('cart.index'))
            ->post(route('cart.checkout'), ['customer_name' => 'Hà Thanh Mai', 'customer_phone' => '0911223344'])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHasErrors(['cart' => 'Có sản phẩm đã hết hàng hoặc không đủ số lượng.'])
            ->assertSessionHas('cart', $cart);

        $this->assertDatabaseHas('products', ['id' => $available->id, 'stock' => 5]);
        $this->assertDatabaseEmpty('orders');
        $this->assertDatabaseEmpty('order_items');
    }
}

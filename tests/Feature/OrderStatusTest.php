<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_status_can_be_updated(): void
    {
        $order = Order::factory()->create(['status' => 'Mới']);

        $this->patch(route('orders.status', $order), ['status' => 'Đang giao'])->assertRedirect(route('orders.index'));
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Đang giao']);
    }

    public function test_unknown_order_status_is_rejected(): void
    {
        $order = Order::factory()->create();

        $this->patch(route('orders.status', $order), ['status' => 'Không hợp lệ'])->assertSessionHasErrors('status');
    }

    public function test_checkout_order_cancellation_restores_stock_once(): void
    {
        $order = Order::factory()->create(['status' => 'Mới']);
        $product = Product::factory()->create(['stock' => 3]);
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->patch(route('orders.status', $order), ['status' => 'Đã hủy'])->assertRedirect(route('orders.index'));
        $this->patch(route('orders.status', $order), ['status' => 'Đã hủy'])->assertRedirect(route('orders.index'));
        $this->patch(route('orders.status', $order), ['status' => 'Mới'])->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Đã hủy']);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 5]);
    }
}

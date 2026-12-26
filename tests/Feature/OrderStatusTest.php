<?php

namespace Tests\Feature;

use App\Models\Order;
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
}

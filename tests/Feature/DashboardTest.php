<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_store_data(): void
    {
        Product::factory()->create(['name' => 'Sản phẩm dashboard', 'stock' => 5]);
        Order::factory()->create(['order_code' => 'DH-TEST', 'status' => 'Mới']);

        $this->get(route('dashboard'))->assertOk()->assertSee('Sản phẩm dashboard')->assertSee('DH-TEST');
    }
}

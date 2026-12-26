<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_list_is_available(): void
    {
        Product::factory()->create(['name' => 'Loa kiểm thử']);

        $this->get(route('products.index'))->assertOk()->assertSee('Loa kiểm thử');
    }

    public function test_product_can_be_created_updated_and_deleted(): void
    {
        $payload = ['name' => 'Loa Mini Test', 'sku' => 'AT-9001', 'category' => 'Âm thanh', 'price' => 650000, 'stock' => 12, 'status' => 'Đang bán', 'description' => 'Sản phẩm kiểm thử.'];
        $this->post(route('products.store'), $payload)->assertRedirect(route('products.index'));
        $product = Product::query()->where('sku', 'AT-9001')->firstOrFail();

        $this->put(route('products.update', $product), [...$payload, 'name' => 'Loa Mini Test Plus'])->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Loa Mini Test Plus']);

        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_invalid_product_is_rejected(): void
    {
        $this->post(route('products.store'), ['name' => 'A', 'sku' => 'sai sku', 'price' => -1, 'stock' => -2])
            ->assertSessionHasErrors(['name', 'sku', 'category', 'price', 'stock', 'status']);
    }
}

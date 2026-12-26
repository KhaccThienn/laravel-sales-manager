<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_is_listed_and_its_name_reaches_existing_products_on_rename(): void
    {
        $this->post(route('categories.store'), ['name' => 'Văn phòng', 'description' => 'Thiết bị làm việc'])
            ->assertRedirect(route('categories.index'));
        $category = Category::query()->where('name', 'Văn phòng')->firstOrFail();
        $product = Product::factory()->create(['category' => $category->name]);

        $this->patch(route('categories.update', $category), ['name' => 'Bàn làm việc'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'category' => 'Bàn làm việc']);
        $this->get(route('categories.index'))->assertOk()->assertSee('Bàn làm việc')->assertSee('1 sản phẩm');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category' => $category->name]);

        $this->from(route('categories.index'))->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors(['category' => 'Chuyển sản phẩm sang danh mục khác trước khi xóa.']);

        $this->assertModelExists($category);
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));

        $this->assertModelMissing($category);
    }

    public function test_category_name_cannot_be_duplicated_using_different_case(): void
    {
        Category::factory()->create(['name' => 'Thiết bị', 'name_key' => 'thiết bị']);

        $this->post(route('categories.store'), ['name' => 'THIẾT BỊ'])
            ->assertSessionHasErrors(['name_key' => 'Tên danh mục đã tồn tại.']);

        $this->assertDatabaseCount('categories', 1);
    }
}

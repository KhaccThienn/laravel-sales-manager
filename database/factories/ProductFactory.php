<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => 'SP-'.fake()->unique()->numberBetween(1000, 9999),
            'category' => fake()->randomElement(['Âm thanh', 'Phụ kiện', 'Gia dụng']),
            'price' => fake()->numberBetween(100, 3000) * 1000,
            'stock' => fake()->numberBetween(0, 80),
            'status' => fake()->randomElement(['Đang bán', 'Sắp hết', 'Ngừng bán']),
            'description' => fake()->sentence(),
        ];
    }
}

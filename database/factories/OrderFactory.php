<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'order_code' => 'DH-'.fake()->unique()->numberBetween(1000, 9999),
            'customer_name' => fake()->name(),
            'customer_phone' => '09'.fake()->numerify('########'),
            'item_count' => fake()->numberBetween(1, 5),
            'total' => fake()->numberBetween(200, 5000) * 1000,
            'status' => fake()->randomElement(Order::STATUSES),
            'ordered_at' => fake()->dateTimeBetween('-7 days'),
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Gia dụng', 'Âm thanh', 'Phụ kiện'] as $name) {
            Category::registerName($name);
        }

        Product::query()->insert([
            ['name' => 'Máy pha cà phê Nova', 'sku' => 'GD-1101', 'category' => 'Gia dụng', 'price' => 2850000, 'stock' => 14, 'status' => 'Đang bán', 'description' => 'Máy pha cà phê nhỏ gọn cho gia đình.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Loa Bluetooth Echo Mini', 'sku' => 'AT-2204', 'category' => 'Âm thanh', 'price' => 790000, 'stock' => 7, 'status' => 'Sắp hết', 'description' => 'Loa chống nước, thời lượng pin 18 giờ.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bàn phím không dây TypeGo', 'sku' => 'PK-3108', 'category' => 'Phụ kiện', 'price' => 1250000, 'stock' => 28, 'status' => 'Đang bán', 'description' => 'Bàn phím mỏng, hỗ trợ ba thiết bị.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sạc nhanh Volt 65W', 'sku' => 'PK-4112', 'category' => 'Phụ kiện', 'price' => 590000, 'stock' => 42, 'status' => 'Đang bán', 'description' => 'Hai cổng USB-C và một cổng USB-A.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Đèn ngủ cảm biến Halo', 'sku' => 'GD-5026', 'category' => 'Gia dụng', 'price' => 340000, 'stock' => 0, 'status' => 'Ngừng bán', 'description' => 'Tự động bật khi môi trường thiếu sáng.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Order::query()->insert([
            ['order_code' => 'DH-2051', 'customer_name' => 'Vũ Thu Trang', 'customer_phone' => '0987123456', 'item_count' => 2, 'total' => 3440000, 'status' => 'Mới', 'ordered_at' => now()->subHours(2), 'created_at' => now(), 'updated_at' => now()],
            ['order_code' => 'DH-2050', 'customer_name' => 'Nguyễn Đức Long', 'customer_phone' => '0912345678', 'item_count' => 1, 'total' => 790000, 'status' => 'Đang xử lý', 'ordered_at' => now()->subHours(8), 'created_at' => now(), 'updated_at' => now()],
            ['order_code' => 'DH-2049', 'customer_name' => 'Hoàng Minh Châu', 'customer_phone' => '0966456789', 'item_count' => 3, 'total' => 2180000, 'status' => 'Đang giao', 'ordered_at' => now()->subDay(), 'created_at' => now(), 'updated_at' => now()],
            ['order_code' => 'DH-2048', 'customer_name' => 'Phan Anh Tuấn', 'customer_phone' => '0933789123', 'item_count' => 2, 'total' => 3640000, 'status' => 'Hoàn thành', 'ordered_at' => now()->subDays(2), 'created_at' => now(), 'updated_at' => now()],
            ['order_code' => 'DH-2047', 'customer_name' => 'Trịnh Ngọc Mai', 'customer_phone' => '0905123678', 'item_count' => 1, 'total' => 1250000, 'status' => 'Đã hủy', 'ordered_at' => now()->subDays(3), 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

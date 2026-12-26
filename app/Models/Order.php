<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['Mới', 'Đang xử lý', 'Đang giao', 'Hoàn thành', 'Đã hủy'];

    protected $fillable = ['order_code', 'customer_name', 'customer_phone', 'item_count', 'total', 'status', 'ordered_at'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function casts(): array
    {
        return ['item_count' => 'integer', 'total' => 'decimal:2', 'ordered_at' => 'datetime'];
    }
}

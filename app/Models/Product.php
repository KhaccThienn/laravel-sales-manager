<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sku', 'category', 'price', 'stock', 'status', 'description'];

    public function availableForSale(): bool
    {
        return $this->stock > 0 && $this->status !== 'Ngừng bán';
    }

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'stock' => 'integer'];
    }
}

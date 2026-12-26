<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $fillable = ['name', 'name_key', 'description'];

    public static function registerName(string $name): self
    {
        $label = trim($name);

        return self::query()->firstOrCreate(['name_key' => mb_strtolower($label)], ['name' => $label]);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category', 'name');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $category = $request->string('category')->value();
        $query = Product::query()
            ->when($search, fn ($query, $value) => $query->where(fn ($inner) => $inner->where('name', 'like', "%{$value}%")->orWhere('sku', 'like', "%{$value}%")))
            ->when($category, fn ($query, $value) => $query->where('category', $value));

        match ($request->query('availability')) {
            'in' => $query->where('stock', '>', 0)->where('status', '!=', 'Ngừng bán'),
            'out' => $query->where(fn ($query) => $query->where('stock', 0)->orWhere('status', 'Ngừng bán')),
            default => null,
        };
        match ($request->query('sort')) {
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        return view('products.index', [
            'products' => $query->orderByDesc('id')->paginate(10)->withQueryString(),
            'categories' => Category::query()->orderBy('name')->pluck('name'),
        ]);
    }

    public function create(): View
    {
        return view('products.create', ['categories' => Category::query()->orderBy('name')->pluck('name')]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $data = $request->validated();
            $data['category'] = Category::registerName($data['category'])->name;
            Product::query()->create($data);
        }, 3);

        return redirect()->route('products.index')->with('success', 'Đã thêm sản phẩm mới.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->pluck('name'),
        ]);
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product): void {
            $data = $request->validated();
            $data['category'] = Category::registerName($data['category'])->name;
            $product->update($data);
        }, 3);

        return redirect()->route('products.index')->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Đã xóa sản phẩm.');
    }
}

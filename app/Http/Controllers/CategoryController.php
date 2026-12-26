<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return $this->catalog();
    }

    public function edit(Category $category): View
    {
        return $this->catalog($category);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::query()->create($this->validatedCategory($request));

        return redirect()->route('categories.index')->with('success', 'Đã thêm danh mục.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedCategory($request, $category);
        DB::transaction(function () use ($category, $data): void {
            $previous = $category->name;
            $category->update($data);
            Product::query()->where('category', $previous)->update(['category' => $category->name]);
        }, 3);

        return redirect()->route('categories.index')->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        DB::transaction(function () use ($category): void {
            if ($category->products()->exists()) {
                throw ValidationException::withMessages(['category' => 'Chuyển sản phẩm sang danh mục khác trước khi xóa.']);
            }

            $category->delete();
        }, 3);

        return redirect()->route('categories.index')->with('success', 'Đã xóa danh mục.');
    }

    private function catalog(?Category $editing = null): View
    {
        return view('categories.index', [
            'categories' => Category::query()->withCount('products')->orderBy('name')->get(),
            'editing' => $editing,
        ]);
    }

    private function validatedCategory(Request $request, ?Category $category = null): array
    {
        $name = $request->input('name');
        $request->merge(['name_key' => is_string($name) ? mb_strtolower(trim($name)) : null]);
        $unique = Rule::unique('categories', 'name_key');
        if ($category) {
            $unique->ignore($category);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'name_key' => ['required', 'string', 'max:50', $unique],
            'description' => ['nullable', 'string', 'max:240'],
        ], ['name_key.unique' => 'Tên danh mục đã tồn tại.']);
    }
}

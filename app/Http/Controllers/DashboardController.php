<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'productCount' => Product::query()->count(),
            'inventoryValue' => Product::query()->selectRaw('COALESCE(SUM(price * stock), 0) as value')->value('value'),
            'lowStockCount' => Product::query()->whereBetween('stock', [1, 10])->count(),
            'activeOrderCount' => Order::query()->whereNotIn('status', ['Hoàn thành', 'Đã hủy'])->count(),
            'completedRevenue' => Order::query()->where('status', 'Hoàn thành')->sum('total'),
            'attentionProducts' => Product::query()->orderBy('stock')->limit(4)->get(),
            'recentOrders' => Order::query()->latest('ordered_at')->limit(4)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', [
            'orders' => Order::query()->withExists('items')->latest('ordered_at')->paginate(12),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        return view('orders.show', ['order' => $order->load('items')]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);
        DB::transaction(function () use ($order, $validated): void {
            $current = Order::query()->lockForUpdate()->findOrFail($order->id);
            $status = $validated['status'];
            if ($current->status === $status) {
                return;
            }
            $items = $current->items()->orderBy('product_id')->get();
            if ($current->status === 'Đã hủy' && $items->isNotEmpty()) {
                throw ValidationException::withMessages(['status' => 'Đơn đã hủy và đã trả lại tồn kho. Hãy đặt đơn mới.']);
            }
            if ($status === 'Đã hủy') {
                foreach ($items as $item) {
                    if ($item->product_id !== null) {
                        Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }
            $current->update(['status' => $status]);
        }, 3);

        return redirect()->route('orders.index')->with('success', "Đã cập nhật trạng thái {$order->order_code}.");
    }
}

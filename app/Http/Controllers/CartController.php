<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $quantities = $this->quantities($request);
        $products = Product::query()->whereKey(array_keys($quantities))->get()->keyBy('id');
        $lines = collect($quantities)->map(function (int $quantity, int $id) use ($products): array {
            $product = $products->get($id);

            return [
                'id' => $id,
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product ? $this->unitCents($product) * $quantity : 0,
                'available' => $product && $product->availableForSale() && $quantity <= $product->stock,
            ];
        });

        return view('cart.index', [
            'lines' => $lines,
            'total' => $lines->sum('subtotal') / 100,
            'count' => array_sum($quantities),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $quantity = ($this->quantities($request)[$product->id] ?? 0) + 1;
        $this->setQuantity($request, $product, $quantity);

        return back()->with('success', 'Đã thêm sản phẩm vào giỏ.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:100000']]);
        $this->setQuantity($request, $product, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật số lượng.');
    }

    public function destroy(Request $request, int $product): RedirectResponse
    {
        $quantities = $this->quantities($request);
        unset($quantities[$product]);
        $request->session()->put('cart', $quantities);

        return redirect()->route('cart.index')->with('success', 'Đã bỏ sản phẩm khỏi giỏ.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $customer = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'customer_phone' => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
        ], [
            'customer_name.required' => 'Vui lòng nhập tên khách hàng.',
            'customer_phone.regex' => 'Số điện thoại phải có từ 8 đến 15 chữ số.',
        ]);

        $quantities = $this->quantities($request);
        if ($quantities === []) {
            throw ValidationException::withMessages(['cart' => 'Giỏ hàng đang trống.']);
        }
        ksort($quantities);

        $order = DB::transaction(function () use ($quantities, $customer): Order {
            $items = [];
            $total = 0;
            foreach ($quantities as $id => $quantity) {
                $product = Product::query()->lockForUpdate()->find($id);
                if (! $product || ! $product->availableForSale() || $product->stock < $quantity) {
                    throw ValidationException::withMessages(['cart' => 'Có sản phẩm đã hết hàng hoặc không đủ số lượng.']);
                }

                $decremented = Product::query()->whereKey($product->id)
                    ->where('stock', '>=', $quantity)
                    ->where('status', '!=', 'Ngừng bán')
                    ->decrement('stock', $quantity);
                if ($decremented !== 1) {
                    throw ValidationException::withMessages(['cart' => 'Tồn kho vừa thay đổi. Vui lòng kiểm tra lại giỏ hàng.']);
                }

                $total += $this->unitCents($product) * $quantity;
                $items[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ];
            }

            $order = Order::query()->create([
                ...$customer,
                'order_code' => 'DH-'.Str::upper(Str::random(12)),
                'item_count' => array_sum($quantities),
                'total' => number_format($total / 100, 2, '.', ''),
                'status' => 'Mới',
                'ordered_at' => now(),
            ]);
            $order->items()->createMany($items);

            return $order;
        }, 3);

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', "Đã tạo đơn {$order->order_code}.");
    }

    /** @return array<int, int> */
    private function quantities(Request $request): array
    {
        return $request->session()->get('cart', []);
    }

    private function setQuantity(Request $request, Product $product, int $quantity): void
    {
        if (! $product->availableForSale() || $quantity > $product->stock) {
            throw ValidationException::withMessages(['cart' => 'Sản phẩm đã ngừng bán hoặc số lượng vượt tồn kho.']);
        }
        $quantities = $this->quantities($request);
        $quantities[$product->id] = $quantity;
        $request->session()->put('cart', $quantities);
    }

    private function unitCents(Product $product): int
    {
        return (int) round((float) $product->price * 100);
    }
}

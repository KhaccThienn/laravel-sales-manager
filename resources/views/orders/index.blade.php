@extends('layouts.app')

@section('title', 'Đơn hàng')

@section('content')
<section class="page-section">
    <div class="page-heading"><div><p class="eyebrow">Vận hành</p><h1>Quản lý đơn hàng</h1><p>Đổi trạng thái và theo dõi tiến độ xử lý.</p></div></div>
    <div class="table-panel panel">
        @if ($orders->count())
            <div class="table-responsive"><table class="table align-middle adaptive-table"><thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày tạo</th><th class="text-end">Sản phẩm</th><th class="text-end">Tổng tiền</th><th>Trạng thái</th></tr></thead><tbody>
                @foreach ($orders as $order)
                    @php($statusClass = match ($order->status) { 'Hoàn thành' => 'status-success', 'Đang xử lý' => 'status-warning', 'Mới' => 'status-info', 'Đang giao' => 'status-primary', default => 'status-muted' })
                    <tr>
                        <td class="fw-bold"><a class="table-action" href="{{ route('orders.show', $order) }}">{{ $order->order_code }}</a></td>
                        <td data-label="Khách hàng"><strong>{{ $order->customer_name }}</strong><small class="cell-subtitle">{{ $order->customer_phone }}</small></td>
                        <td data-label="Ngày tạo">{{ $order->ordered_at->format('d/m/Y, H:i') }}</td>
                        <td class="text-end" data-label="Số lượng">{{ $order->item_count }}</td>
                        <td class="text-end fw-semibold" data-label="Tổng tiền">{{ number_format($order->total, 0, ',', '.') }} ₫</td>
                        <td class="row-actions" data-label="Trạng thái">
                            <form method="POST" action="{{ route('orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <select class="form-select status-select {{ $statusClass }}" name="status" onchange="this.form.submit()" aria-label="Trạng thái đơn {{ $order->order_code }}" @disabled($order->items_exists && $order->status === 'Đã hủy')>
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $orders->links() }}</div>
        @else
            <div class="empty-state"><strong>Chưa có đơn hàng</strong><p>Dữ liệu đơn sẽ xuất hiện tại đây.</p></div>
        @endif
    </div>
</section>
@endsection

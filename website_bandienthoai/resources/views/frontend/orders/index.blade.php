@extends('layouts.master')

@section('title', 'Đơn hàng của tôi - Samsung Shop')

@section('content')

{{-- KHAI BÁO MAPPING TRẠNG THÁI --}}
@php
$statusMap = [
'pending' => ['label' => 'Chờ xử lý', 'class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'],
'paid' => ['label' => 'Đã thanh toán','class' => 'bg-info-subtle text-info-emphasis border border-info-subtle'],
'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle'],
'shipped' => ['label' => 'Đang giao', 'class' => 'bg-primary text-white shadow-sm'],
'delivered' => ['label' => 'Giao thành công','class' => 'bg-success-subtle text-success-emphasis border border-success-subtle'],
'failed' => ['label' => 'Thanh toán lỗi','class' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle'],
'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle'],
];
@endphp

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0 text-primary">
            <i class="fas fa-box-open me-2"></i> Đơn hàng của tôi
        </h2>
    </div>

    {{-- FORM TÌM KIẾM --}}
    <form method="GET" action="{{ route('frontend.orders.index') }}"
        class="row g-3 mb-4 bg-white p-4 rounded-4 shadow-sm border align-items-end">
        <div class="col-md-3">
            <label for="status" class="form-label text-secondary fw-bold small text-uppercase">Trạng thái</label>
            <select name="status" id="status" class="form-select bg-light border-0 py-2">
                <option value="">-- Tất cả --</option>
                @foreach($statuses as $statusName)
                <option value="{{ $statusName }}" {{ ($status ?? '') == $statusName ? 'selected' : '' }}>
                    {{ $statusMap[$statusName]['label'] ?? ucfirst($statusName) }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="search" class="form-label text-secondary fw-bold small text-uppercase">Tìm kiếm</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                {{-- ✅ Cập nhật placeholder --}}
                <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                    class="form-control bg-light border-0 py-2"
                    placeholder="Nhập mã đơn hàng hoặc tên sản phẩm...">
            </div>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                Lọc đơn hàng
            </button>
        </div>
    </form>

    {{-- ALERT --}}
    @foreach (['success' => 'check-circle', 'error' => 'exclamation-circle', 'info' => 'info-circle'] as $type => $icon)
    @if(session($type))
    <div class="alert alert-{{ $type == 'error' ? 'danger' : $type }} alert-dismissible fade show shadow-sm border-0 mb-4">
        <i class="fas fa-{{ $icon }} me-2"></i>{{ session($type) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @endforeach

    {{-- DANH SÁCH ĐƠN HÀNG --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4 text-secondary text-uppercase small fw-bold border-0" style="width: 15%">Mã đơn</th>
                        {{-- ✅ Thêm cột Sản phẩm --}}
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0" style="width: 35%">Sản phẩm</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">Tổng tiền</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold border-0">Trạng thái</th>
                        <th class="py-3 text-center text-secondary text-uppercase small fw-bold border-0">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($orders as $order)
                    @php
                    $statusConfig = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-secondary text-white'];

                    // ✅ Lấy sản phẩm đầu tiên và đếm số lượng còn lại
                    $firstItem = $order->items->first();
                    $remainingItems = $order->items->count() - 1;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <a href="{{ route('frontend.orders.show', $order) }}" class="fw-bold text-primary text-decoration-none">
                                #{{ $order->order_code }}
                            </a>
                            <div class="text-muted small mt-1">{{ $order->created_at?->format('d/m/Y') }}</div>
                        </td>

                        {{-- ✅ Hiển thị Sản phẩm --}}
                        <td>
                            @if($firstItem && $firstItem->product)
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="{{ Storage::url($firstItem->product->image) }}"
                                        alt="Product"
                                        class="rounded border bg-white p-1"
                                        style="width: 50px; height: 50px; object-fit: contain;">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-dark small fw-semibold text-truncate" style="max-width: 200px;">
                                        {{ $firstItem->product->product_name }}
                                    </h6>
                                    @if($remainingItems > 0)
                                    <span class="badge bg-light text-secondary border mt-1">
                                        +{{ $remainingItems }} sản phẩm khác
                                    </span>
                                    @endif
                                </div>
                            </div>
                            @else
                            <span class="text-muted small fst-italic">Sản phẩm không khả dụng</span>
                            @endif
                        </td>

                        <td class="fw-bold text-dark">{{ number_format($order->total_amount, 0, ',', '.') }} ₫</td>

                        <td>
                            <span class="badge rounded-pill px-3 py-2 fw-bold {{ $statusConfig['class'] }}">
                                {{ $statusConfig['label'] }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('frontend.orders.show', $order) }}"
                                    class="btn btn-light btn-sm text-primary fw-bold"
                                    data-bs-toggle="tooltip" title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($order->status === 'shipped')
                                <form action="{{ route('frontend.orders.deliver', $order) }}"
                                    method="POST" class="d-inline swal-confirm">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm fw-bold shadow-sm" title="Đã nhận hàng">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="opacity-50">
                                <i class="fas fa-clipboard-list fa-4x mb-3 text-secondary"></i>
                                <p class="h5 text-muted">Không tìm thấy đơn hàng nào.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->total() > 0)
    <div class="mt-4 d-flex justify-content-between align-items-center border-top pt-3">
        <div class="text-muted small">
            Hiển thị <strong>{{ $orders->firstItem() }}</strong> - <strong>{{ $orders->lastItem() }}</strong>
            trên tổng <strong>{{ $orders->total() }}</strong>
        </div>
        <div>
            {{ $orders->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection
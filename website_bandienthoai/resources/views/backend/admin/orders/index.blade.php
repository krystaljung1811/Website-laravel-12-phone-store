@extends('layouts.admin')

@section('title', 'Quản Lý Đơn Hàng - Admin Samsung Shop')

@section('content')
<div class="bg-gray-800 p-4 rounded-lg shadow-md mb-4">
    <form method="GET" action="{{ route('backend.admin.orders.index') }}" class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div class="flex flex-col md:flex-row gap-3 flex-1">
            <div class="flex-1">
                <label for="status" class="block text-sm font-medium text-gray-300 mb-2">Trạng Thái</label>
                <select name="status" id="status" class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tất cả trạng thái</option>
                    @foreach($statuses as $statusName)
                    <option value="{{ $statusName }}" {{ ($status ?? '') == $statusName ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $statusName)) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-[2]">
                <label for="search" class="block text-sm font-medium text-gray-300 mb-2">Tìm kiếm</label>
                <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                    placeholder="Nhập mã đơn, tên sản phẩm..."
                    class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        <div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-filter mr-2"></i>Lọc
            </button>
        </div>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-8 gap-4 mb-6">
    @foreach($statuses as $status)
    <div class="bg-gray-700 p-3 rounded-lg text-center">
        <div class="text-2xl font-bold 
            {{ $status == 'completed' || $status == 'delivered' ? 'text-green-400' : 
               ($status == 'paid' ? 'text-purple-400' : 
               ($status == 'pending' ? 'text-orange-400' : 
               ($status == 'failed' || $status == 'cancelled' ? 'text-red-400' : 
               ($status == 'confirmed' ? 'text-yellow-400' : 'text-blue-400')))) }}">
            {{ $statusCounts[$status] ?? 0 }}
        </div>
        <div class="text-xs text-gray-300 mt-1">{{ ucfirst(str_replace('_', ' ', $status)) }}</div>
    </div>
    @endforeach
</div>

<div class="bg-gray-800 rounded-lg shadow-md overflow-hidden">
    <div class="p-4 border-b border-gray-700">
        <h2 class="text-lg font-bold text-white">Danh Sách Đơn Hàng</h2>
        <p class="text-sm text-gray-400">Tổng: {{ $orders->total() }} đơn hàng</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-20">Mã Đơn</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-64">Sản Phẩm</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-40">Khách Hàng</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-28">Tổng Tiền</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-24">Trạng Thái</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-32">Ngày Tạo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-24">Thao Tác</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-32">Hành Động</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-700 transition duration-200">
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-white">#{{ $order->order_code }}</span>
                    </td>

                    <td class="px-4 py-4">
                        @php
                        $firstItem = $order->items->first();
                        $remainingItems = $order->items->count() - 1;
                        @endphp
                        @if($firstItem && $firstItem->product)
                        <div class="flex items-center">
                            <div class="flex-shrink-0" style="width: 50px; height: 50px;">
                                <img style="width: 50px; height: 50px; object-fit: cover;"
                                    class="rounded-md border border-gray-600"
                                    src="{{ $firstItem->product->image ? Storage::url($firstItem->product->image) : asset('images/default-product.jpg') }}"
                                    alt="Product">
                            </div>

                            <div class="overflow-hidden" style="margin-left: 20px;">
                                <div class="text-sm font-medium text-white truncate w-40" title="{{ $firstItem->product->product_name }}">
                                    {{ $firstItem->product->product_name }}
                                </div>
                                @if($remainingItems > 0)
                                <div class="text-xs text-gray-400 bg-gray-800 inline-block px-2 py-0.5 rounded border border-gray-600 mt-1">
                                    +{{ $remainingItems }} khác
                                </div>
                                @endif
                            </div>
                        </div>
                        @else
                        <span class="text-gray-500 text-xs italic">Sản phẩm đã xóa</span>
                        @endif
                    </td>

                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-300 truncate w-32" title="{{ optional($order->customer?->user)->first_name ?? 'N/A' }} {{ optional($order->customer?->user)->last_name ?? '' }}">
                            {{ optional($order->customer?->user)->first_name ?? 'N/A' }}
                            {{ optional($order->customer?->user)->last_name ?? '' }}
                        </div>
                        @if(optional($order->customer)->email)
                        <div class="text-xs text-gray-500 truncate w-32" title="{{ $order->customer->email }}">{{ $order->customer->email }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-green-400 font-medium">
                        {{ number_format($order->total_amount ?? 0, 0, ',', '.') }} ₫
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium
                            {{ $order->status == 'pending' ? 'bg-orange-500' : 
                               ($order->status == 'paid' ? 'bg-purple-500' : 
                               ($order->status == 'failed' ? 'bg-red-500' : 
                               ($order->status == 'confirmed' ? 'bg-yellow-500' : 
                               ($order->status == 'shipped' ? 'bg-blue-500' : 
                               ($order->status == 'delivered' ? 'bg-green-500' : 
                               ($order->status == 'completed' ? 'bg-emerald-500' : 'bg-red-500')))))) }} text-white">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-300">
                        {{ $order->created_at?->format('d/m/Y H:i') ?? 'N/A' }}
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">
                        @if($order->status == 'pending' || $order->status == 'paid')
                        <form action="{{ route('backend.admin.orders.confirm', $order) }}" method="POST" class="inline swal-confirm">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Xác Nhận
                            </button>
                        </form>
                        @elseif($order->status === 'confirmed')
                        <form action="{{ route('backend.admin.orders.ship', $order) }}" method="POST" class="inline swal-confirm">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Giao Hàng
                            </button>
                        </form>
                        @elseif($order->status === 'delivered')
                        <form action="{{ route('backend.admin.orders.complete', $order) }}" method="POST" class="inline swal-confirm">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Hoàn Thành
                            </button>
                        </form>
                        @elseif(in_array($order->status, ['pending', 'paid', 'confirmed', 'shipped']))
                        <form action="{{ route('backend.admin.orders.cancel', $order) }}" method="POST" class="inline swal-confirm">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Hủy
                            </button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs italic">--</span>
                        @endif
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex gap-2">
                            <a href="{{ route('backend.admin.orders.show', $order) }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded transition duration-200"
                                title="Xem chi tiết">
                                Xem
                            </a>
                            <form action="{{ route('backend.admin.orders.destroy', $order) }}" method="POST" class="inline swal-confirm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-4 opacity-50"></i>
                        <p class="text-lg">Không tìm thấy đơn hàng nào</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ✅ ĐÃ KHÔI PHỤC CODE PHÂN TRANG CŨ --}}
    @if($orders->hasPages())
    <div class="bg-gray-700 px-4 py-3 border-t border-gray-600">
        <div class="flex justify-end">
            <nav aria-label="Phân trang đơn hàng">
                <ul class="flex items-center space-x-1 text-sm">
                    {{-- Nút << (First) --}}
                    <li>
                        <a href="{{ $orders->appends(request()->query())->url(1) }}"
                            class="flex items-center justify-center px-3 py-2 rounded-md {{ $orders->onFirstPage() ? 'bg-gray-600 text-gray-400 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700' }} transition-colors">
                            <i class="fas fa-angle-double-left mr-1"></i> Đầu
                        </a>
                    </li>

                    {{-- Nút < (Previous) --}}
                    <li>
                        @if($orders->onFirstPage())
                        <span class="flex items-center justify-center px-3 py-2 rounded-md bg-gray-600 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-angle-left mr-1"></i> Trước
                        </span>
                        @else
                        <a href="{{ $orders->previousPageUrl() }}" class="flex items-center justify-center px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                            <i class="fas fa-angle-left mr-1"></i> Trước
                        </a>
                        @endif
                    </li>

                    {{-- Các số trang --}}
                    @if($orders->lastPage() <= 7)
                        @for($i=1; $i <=$orders->lastPage(); $i++)
                        <li>
                            <a href="{{ $orders->url($i) }}"
                                class="flex items-center justify-center px-3 py-2 rounded-md {{ $orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600' }} transition-colors">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor
                        @else
                        {{-- 2 trang đầu --}}
                        @for($i = 1; $i <= 2; $i++)
                            <li>
                            <a href="{{ $orders->url($i) }}"
                                class="flex items-center justify-center px-3 py-2 rounded-md {{ $orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600' }} transition-colors">
                                {{ $i }}
                            </a>
                            </li>
                            @endfor

                            {{-- Ellipsis --}}
                            @if($orders->currentPage() > 3)
                            <li><span class="px-3 py-2 text-gray-400">...</span></li>
                            @endif

                            {{-- Trang quanh current --}}
                            @for($i = max(3, $orders->currentPage() - 1); $i <= min($orders->lastPage() - 2, $orders->currentPage() + 1); $i++)
                                <li>
                                    <a href="{{ $orders->url($i) }}"
                                        class="flex items-center justify-center px-3 py-2 rounded-md {{ $orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600' }} transition-colors">
                                        {{ $i }}
                                    </a>
                                </li>
                                @endfor

                                {{-- Ellipsis --}}
                                @if($orders->currentPage() < $orders->lastPage() - 2)
                                    <li><span class="px-3 py-2 text-gray-400">...</span></li>
                                    @endif

                                    {{-- 2 trang cuối --}}
                                    @for($i = $orders->lastPage() - 1; $i <= $orders->lastPage(); $i++)
                                        <li>
                                            <a href="{{ $orders->url($i) }}"
                                                class="flex items-center justify-center px-3 py-2 rounded-md {{ $orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600' }} transition-colors">
                                                {{ $i }}
                                            </a>
                                        </li>
                                        @endfor
                                        @endif

                                        {{-- Nút > (Next) --}}
                                        <li>
                                            @if($orders->hasMorePages())
                                            <a href="{{ $orders->nextPageUrl() }}" class="flex items-center justify-center px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                                                Sau <i class="fas fa-angle-right ml-1"></i>
                                            </a>
                                            @else
                                            <span class="flex items-center justify-center px-3 py-2 rounded-md bg-gray-600 text-gray-400 cursor-not-allowed">
                                                Sau <i class="fas fa-angle-right ml-1"></i>
                                            </span>
                                            @endif
                                        </li>

                                        {{-- Nút >> (Last) --}}
                                        <li>
                                            <a href="{{ $orders->appends(request()->query())->url($orders->lastPage()) }}"
                                                class="flex items-center justify-center px-3 py-2 rounded-md {{ !$orders->hasMorePages() ? 'bg-gray-600 text-gray-400 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700' }} transition-colors">
                                                Cuối <i class="fas fa-angle-double-right ml-1"></i>
                                            </a>
                                        </li>
                </ul>
            </nav>
        </div>
    </div>
    @endif
</div>
@endsection
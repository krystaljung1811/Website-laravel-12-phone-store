@extends('layouts.admin')

@section('title', 'Xem Nhà Cung Cấp: ' . $supplier->supplier_name)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Nhà Cung Cấp: {{ $supplier->supplier_name }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
            <p><strong>ID:</strong> {{ $supplier->id }}</p>
            <p><strong>Mã:</strong> {{ $supplier->supplier_code }}</p>
            <p><strong>Tên:</strong> {{ $supplier->supplier_name }}</p>
            <p><strong>Mô Tả:</strong> {{ $supplier->description }}</p>
            @if($supplier->image)
            <div class="mt-3">
                <img src="{{ Storage::url($supplier->image) }}" alt="Supplier image" class="img-fluid rounded" style="max-width: 300px;">
            </div>
            @endif
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Sản Phẩm ({{ $supplier->products_count }})</h5>
            @forelse($supplier->products->take(5) as $product)
            <div class="border-b border-gray-600 pb-2 mb-2">
                <p class="text-sm text-white">{{ $product->product_name }} - {{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
            </div>
            @empty
            <p class="text-gray-400">Chưa có sản phẩm.</p>
            @endforelse
        </div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="{{ route('backend.admin.suppliers.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="{{ route('backend.admin.suppliers.edit', $supplier) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
@endsection
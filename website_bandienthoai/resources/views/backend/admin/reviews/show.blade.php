@extends('layouts.admin')

@section('title', 'Xem Đánh Giá ID: ' . $review->id)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Đánh Giá ID: {{ $review->id }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
            <p><strong>Sản Phẩm:</strong> {{ $review->product->product_name }}</p>
            <p><strong>Khách Hàng:</strong> {{ $review->customer->user->first_name }} {{ $review->customer->user->last_name }}</p>
            <p><strong>Điểm:</strong> <span class="px-2 py-1 text-xs rounded-full bg-yellow-600 text-white">{{ $review->rating }} Sao</span></p>
            <p><strong>Ngày:</strong> {{ $review->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Bình Luận</h5>
            <p class="text-gray-300">{{ $review->comment }}</p>
        </div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="{{ route('backend.admin.reviews.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <form action="{{ route('backend.admin.reviews.destroy', $review) }}" method="POST" class="d-inline swal-delete">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Xóa</button>
        </form>
    </div>
</div>
@endsection
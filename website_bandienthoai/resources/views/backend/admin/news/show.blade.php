@extends('layouts.admin')

@section('title', 'Xem Tin Tức: ' . $news->title)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Tin Tức: {{ $news->title }}</h1>
    <div class="bg-gray-700 p-4 rounded mb-6">
        <h5 class="text-lg font-semibold text-white mb-3">Hình Ảnh</h5>
        @if($news->image)
        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full max-w-md h-64 object-cover rounded mb-4">
        @else
        <p class="text-gray-400">Không có hình ảnh.</p>
        @endif
    </div>
    <div class="bg-gray-700 p-4 rounded mb-6">
        <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <p><strong>ID:</strong> <span class="text-white">{{ $news->id }}</span></p>
            <p><strong>Tiêu Đề:</strong> <span class="text-white">{{ $news->title }}</span></p>
            <p><strong>Tác Giả:</strong> <span class="text-white">{{ $news->user->first_name ?? 'N/A' }}</span></p>
            <p><strong>Trạng Thái:</strong> <span class="text-white">{{ ucfirst($news->status) }}</span></p>
            <p><strong>Tạo Tại:</strong> <span class="text-white">{{ $news->created_at->format('d/m/Y H:i') }}</span></p>
            <p><strong>Cập Nhật Tại:</strong> <span class="text-white">{{ $news->updated_at->format('d/m/Y H:i') }}</span></p>
        </div>
    </div>
    <div class="bg-gray-700 p-4 rounded mb-6">
        <h5 class="text-lg font-semibold text-white mb-3">Tóm Tắt</h5>
        <p class="text-gray-300">{{ $news->excerpt ?? 'Không có tóm tắt' }}</p>
    </div>
    <div class="bg-gray-700 p-4 rounded">
        <h5 class="text-lg font-semibold text-white mb-3">Nội Dung</h5>
        <div class="prose prose-invert max-w-none text-gray-300">{!! nl2br(e($news->content)) !!}</div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="{{ route('backend.admin.news.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="{{ route('backend.admin.news.edit', $news) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
@endsection
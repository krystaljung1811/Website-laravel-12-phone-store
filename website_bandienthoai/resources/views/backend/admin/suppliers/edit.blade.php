@extends('layouts.admin')

@section('title', 'Sửa Nhà Cung Cấp: ' . $supplier->supplier_name)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Sửa Nhà Cung Cấp: {{ $supplier->supplier_name }}</h1>
    <form action="{{ route('backend.admin.suppliers.update', $supplier) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Mã Nhà Cung Cấp</label>
                <input type="text" name="supplier_code" value="{{ old('supplier_code', $supplier->supplier_code) }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('supplier_code')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên Nhà Cung Cấp</label>
                <input type="text" name="supplier_name" value="{{ old('supplier_name', $supplier->supplier_name) }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('supplier_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Mô Tả</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">{{ old('description', $supplier->description) }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Hình Ảnh (để trống nếu không thay đổi)</label>
                @if($supplier->image)
                <img src="{{ Storage::url($supplier->image) }}" alt="Current image" class="img-thumbnail mb-2" style="max-width: 200px;">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('backend.admin.suppliers.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Cập Nhật</button>
        </div>
    </form>
</div>
@endsection
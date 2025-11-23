@extends('layouts.admin')

@section('title', 'Thêm Voucher Mới')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Thêm Voucher Mới</h1>
    <form action="{{ route('backend.admin.vouchers.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Mã Voucher</label>
                <input type="text" name="voucher_code" value="{{ old('voucher_code') }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" placeholder="VD: SALE2024" required>
                @error('voucher_code')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên Voucher</label>
                <input type="text" name="voucher_name" value="{{ old('voucher_name') }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" placeholder="Tên hiển thị" required>
                @error('voucher_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Mô Tả</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" placeholder="Mô tả chi tiết voucher">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Loại Giảm Giá</label>
                <select name="type" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                    <option value="">Chọn Loại</option>
                    <option value="0" {{ old('type') == '0' ? 'selected' : '' }}>Giá trị cố định (VNĐ)</option>
                    <option value="1" {{ old('type') == '1' ? 'selected' : '' }}>Phần trăm (%)</option>
                </select>
                @error('type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Giảm Giá</label>
                <input type="number" name="discount_amount" value="{{ old('discount_amount') }}" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" placeholder="0" required>
                @error('discount_amount')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Số Lượng Sử Dụng Tối Đa</label>
                <input type="number" name="max_uses" value="{{ old('max_uses', 0) }}" min="0" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" placeholder="0 (không giới hạn)">
                @error('max_uses')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Số Lần Sử Dụng Tối Đa Mỗi Người</label>
                <input type="number" name="max_uses_user" value="{{ old('max_uses_user', 1) }}" min="1" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" placeholder="1" required>
                @error('max_uses_user')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Ngày Bắt Đầu</label>
                <input type="datetime-local" name="start_date" value="{{ old('start_date') }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('start_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Ngày Kết Thúc</label>
                <input type="datetime-local" name="end_date" value="{{ old('end_date') }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('end_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('backend.admin.vouchers.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded transition-colors">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition-colors">Tạo Voucher</button>
        </div>
    </form>
</div>
@endsection
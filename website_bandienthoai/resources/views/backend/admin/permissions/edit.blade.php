@extends('layouts.admin')

@section('title', 'Sửa Permission: ' . $permission->name)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Sửa Permission: {{ $permission->name }}</h1>
        <a href="{{ route('backend.admin.permissions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
    </div>

    @if ($errors->any())
    <div class="bg-red-900 border border-red-600 text-white p-4 rounded mb-6">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('backend.admin.permissions.update', $permission) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên Permission <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $permission->name) }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white @error('name') border-red-500 @enderror" required>
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Guard Name <span class="text-red-500">*</span></label>
                <input type="text" name="guard_name" value="{{ old('guard_name', $permission->guard_name) }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white @error('guard_name') border-red-500 @enderror" required>
                @error('guard_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('backend.admin.permissions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Cập Nhật</button>
        </div>
    </form>
</div>
@endsection
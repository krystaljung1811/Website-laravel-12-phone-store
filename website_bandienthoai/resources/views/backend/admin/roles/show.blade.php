@extends('layouts.admin')

@section('title', 'Xem Role: ' . $role->name)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Role: {{ $role->name }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin Cơ Bản</h5>
            <p><strong>ID:</strong> {{ $role->id }}</p>
            <p><strong>Tên:</strong> {{ $role->name }}</p>
            <p><strong>Guard Name:</strong> {{ $role->guard_name }}</p>
            <p><strong>Created At:</strong> {{ $role->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Permissions</h5>
            @forelse($role->permissions as $permission)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-600 text-white mr-1 mb-1">{{ $permission->name }}</span>
            @empty
            <p class="text-gray-400">Không có permission nào.</p>
            @endforelse
        </div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="{{ route('backend.admin.roles.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="{{ route('backend.admin.roles.edit', $role) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
@endsection
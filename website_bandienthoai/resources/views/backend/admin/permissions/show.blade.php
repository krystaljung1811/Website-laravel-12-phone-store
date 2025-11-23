@extends('layouts.admin')

@section('title', 'Xem Permission: ' . $permission->name)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Permission: {{ $permission->name }}</h1>
    <div class="bg-gray-700 p-4 rounded">
        <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
        <p><strong>ID:</strong> {{ $permission->id }}</p>
        <p><strong>Name:</strong> {{ $permission->name }}</p>
        <p><strong>Guard Name:</strong> {{ $permission->guard_name }}</p>
        <p><strong>Created At:</strong> {{ $permission->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="{{ route('backend.admin.permissions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="{{ route('backend.admin.permissions.edit', $permission) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Xem User: ' . $user->username)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết User: {{ $user->username }}</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin Cơ Bản</h5>
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>First Name:</strong> {{ $user->first_name }}</p>
            <p><strong>Last Name:</strong> {{ $user->last_name }}</p>
            <p><strong>Status:</strong> <span class="px-2 py-1 text-xs rounded-full {{ $user->status ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">{{ $user->status ? 'Active' : 'Inactive' }}</span></p>
            <p><strong>Created At:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Roles</h5>
            @forelse($user->roles as $role)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-600 text-white mr-1 mb-1">{{ $role->name }}</span>
            @empty
            <p class="text-gray-400">Không có role nào.</p>
            @endforelse
        </div>
        @if($user->customer)
        <div class="md:col-span-2 bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin Khách Hàng</h5>
            <p><strong>Code:</strong> {{ $user->customer->code }}</p>
            <p><strong>Phone:</strong> {{ $user->customer->phone }}</p>
            <p><strong>Company:</strong> {{ $user->customer->company ?? 'N/A' }}</p>
            <p><strong>Billing Address:</strong> {{ $user->customer->billing_address ?? 'N/A' }}</p>
            <p><strong>Shipping Address:</strong> {{ $user->customer->shipping_address ?? 'N/A' }}</p>
        </div>
        @endif
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="{{ route('backend.admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="{{ route('backend.admin.users.edit', $user) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
@endsection
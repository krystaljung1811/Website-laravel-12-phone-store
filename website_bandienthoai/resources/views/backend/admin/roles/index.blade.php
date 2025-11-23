@extends('layouts.admin')

@section('title', 'Quản Lý Roles')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Roles</h1>
        <a href="{{ route('backend.admin.roles.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Role</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tên Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Permissions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                @forelse($roles as $role)
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white">{{ $role->id }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-white">{{ $role->name }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($role->name === 'administrator')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-600 text-white">
                            Full Access ({{ $role->permissions->count() }} quyền)
                        </span>
                        @else
                        @php $permCount = $role->permissions->count(); $showPerms = $role->permissions->take(3); @endphp
                        @forelse($showPerms as $permission)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-600 text-white mr-1">
                            {{ $permission->name }}
                        </span>
                        @empty
                        <span class="text-gray-400">No permissions</span>
                        @endforelse
                        @if($permCount > 3)
                        <span class="text-gray-400 text-xs">... ({{ $permCount }} quyền)</span>
                        @elseif($permCount > 0)
                        <span class="text-gray-400 text-xs">({{ $permCount }} quyền)</span>
                        @endif
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('backend.admin.roles.show', $role) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">Xem</a>
                        <a href="{{ route('backend.admin.roles.edit', $role) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Sửa</a>
                        <form action="{{ route('backend.admin.roles.destroy', $role) }}" method="POST" class="d-inline swal-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-400">Chưa có role nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        {{ $roles->links() }}
    </div>
</div>
@endsection
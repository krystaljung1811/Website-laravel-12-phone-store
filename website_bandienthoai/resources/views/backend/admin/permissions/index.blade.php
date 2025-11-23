@extends('layouts.admin')

@section('title', 'Quản Lý Permissions')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Permissions</h1>
        <a href="{{ route('backend.admin.permissions.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Permission</a>
    </div>

    {{-- Search Form --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('backend.admin.permissions.index') }}" class="flex space-x-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo tên hoặc guard_name..." class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tìm</button>
            @if(request('search'))
            <a href="{{ route('backend.admin.permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Xóa</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase w-12">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase flex-1 min-w-0">Tên</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase w-24">Guard Name</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase w-48">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                @forelse($permissions as $permission)
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-base text-white w-12">{{ $permission->id }}</td>
                    <td class="px-6 py-4 text-base font-medium text-white truncate" title="{{ $permission->name }}">{{ $permission->name }}</td>
                    <td class="px-6 py-4 text-base text-gray-300 w-24">{{ $permission->guard_name }}</td>
                    <td class="px-6 py-4 text-base w-48">
                        <div class="flex flex-wrap gap-1 justify-start">
                            <a href="{{ route('backend.admin.permissions.show', $permission) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-sm whitespace-nowrap">Xem</a>
                            <a href="{{ route('backend.admin.permissions.edit', $permission) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-sm whitespace-nowrap">Sửa</a>
                            <form action="{{ route('backend.admin.permissions.destroy', $permission) }}" method="POST" class="inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-sm whitespace-nowrap swal-delete">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-400">Chưa có permission nào{{ request('search') ? ' phù hợp với tìm kiếm' : '' }}.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Info --}}
    @if($permissions->hasPages())
    <div class="mt-4 flex justify-between items-center text-sm text-gray-300">
        <span>Hiển thị {{ $permissions->firstItem() }} - {{ $permissions->lastItem() }} của {{ $permissions->total() }} kết quả</span>
        <nav aria-label="Pagination">
            <ul class="flex items-center space-x-1 bg-gray-700 rounded-md p-2">
                {{-- First --}}
                @if($permissions->onFirstPage())
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Đầu</span></li>
                @else
                <li><a href="{{ $permissions->url(1) }}" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Đầu</a></li>
                @endif

                {{-- Previous --}}
                @if($permissions->onFirstPage())
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Trước</span></li>
                @else
                <li><a href="{{ $permissions->previousPageUrl() }}" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Trước</a></li>
                @endif

                {{-- Page Numbers --}}
                @foreach($permissions->getUrlRange(max(1, $permissions->currentPage() - 2), min($permissions->lastPage(), $permissions->currentPage() + 2)) as $page => $url)
                @if($page == $permissions->currentPage())
                <li><span class="px-3 py-2 bg-blue-600 text-white rounded-md">{{ $page }}</span></li>
                @else
                <li><a href="{{ $url }}" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">{{ $page }}</a></li>
                @endif
                @endforeach

                {{-- Next --}}
                @if($permissions->hasMorePages())
                <li><a href="{{ $permissions->nextPageUrl() }}" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Sau</a></li>
                @else
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Sau</span></li>
                @endif

                {{-- Last --}}
                @if($permissions->lastPage() > 1 && !$permissions->hasMorePages())
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Cuối</span></li>
                @else
                <li><a href="{{ $permissions->url($permissions->lastPage()) }}" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Cuối</a></li>
                @endif
            </ul>
        </nav>
    </div>
    @endif
</div>
@endsection
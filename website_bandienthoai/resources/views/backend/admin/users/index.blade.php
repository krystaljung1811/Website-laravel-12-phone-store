@extends('layouts.admin')

@section('title', 'Quản Lý Users')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Users</h1>
        <a href="{{ route('backend.admin.users.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm User</a>
    </div>

    <!-- Phần tìm kiếm -->
    <div class="mb-6">
        <form method="GET" action="{{ route('backend.admin.users.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Tìm kiếm theo username hoặc email..."
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <button type="submit" class="absolute right-2 top-2 p-1 text-gray-400 hover:text-white">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            @if(request('search'))
            <a href="{{ route('backend.admin.users.index') }}" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded">Xóa tìm kiếm</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Username</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Roles</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Trạng Thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                @forelse($users as $user)
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white">{{ $user->id }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-white">{{ $user->username }}</td>
                    <td class="px-6 py-4 text-sm text-gray-300">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-sm">
                        @forelse($user->roles as $role)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-600 text-white mr-1">{{ $role->name }}</span>
                        @empty
                        <span class="text-gray-400">No roles</span>
                        @endforelse
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $user->status ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">
                            {{ $user->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('backend.admin.users.show', $user) }}" class="bg-blue-500 text-white px-3 py-1 rounded">Xem</a>
                        <a href="{{ route('backend.admin.users.edit', $user) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Sửa</a>
                        <form action="{{ route('backend.admin.users.destroy', $user) }}" method="POST" class="d-inline swal-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-400">Chưa có user nào{{ request('search') ? ' phù hợp với tìm kiếm.' : '.' }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Phân trang tùy chỉnh: Text ở cuối (bên phải), nút phân trang bên phải của text -->
    <div class="mt-6 flex justify-end items-center space-x-4">
        <!-- Text hiển thị ở cuối (justify-end đẩy toàn bộ row sang phải) -->
        <div class="text-xs text-gray-400">
            Hiển thị {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} của {{ $users->total() }} kết quả
        </div>

        <!-- Nút phân trang (bên phải text) -->
        <nav aria-label="Pagination">
            <ul class="flex items-center space-x-1 text-sm bg-gray-700 rounded-lg p-2 border border-gray-600">
                <!-- Nút Previous: Chỉ là link nếu không phải trang đầu -->
                @if($users->onFirstPage())
                <li>
                    <span class="px-3 py-2 bg-gray-600 text-gray-400 cursor-not-allowed rounded transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                </li>
                @else
                <li>
                    <a href="{{ $users->previousPageUrl() }}" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                @endif

                <!-- Các số trang -->
                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                <li>
                    <a href="{{ $url }}" class="px-3 py-2 {{ $users->currentPage() == $page ? 'bg-blue-600 text-white' : 'bg-gray-600 hover:bg-gray-500 text-white' }} rounded transition-colors">
                        {{ $page }}
                    </a>
                </li>
                @endforeach

                <!-- Nút Next: Chỉ là link nếu có trang sau -->
                @if($users->hasMorePages())
                <li>
                    <a href="{{ $users->nextPageUrl() }}" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                @else
                <li>
                    <span class="px-3 py-2 bg-gray-600 text-gray-400 cursor-not-allowed rounded transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
                @endif
            </ul>
        </nav>
    </div>
</div>
@endsection
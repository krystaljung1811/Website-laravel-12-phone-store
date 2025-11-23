@extends('layouts.admin')

@section('title', 'Quản Lý Tin Tức')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Tin Tức</h1>
        <a href="{{ route('backend.admin.news.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Tin Tức</a>
    </div>

    {{-- Search Form --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('backend.admin.news.index') }}" class="flex space-x-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo tiêu đề hoặc nội dung..." class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tìm</button>
            @if(request('search'))
            <a href="{{ route('backend.admin.news.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Xóa</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tiêu Đề</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tác Giả</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Trạng Thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Ngày Tạo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                @forelse($news as $item)
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white">{{ $item->id }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-white">{{ Str::limit($item->title, 50) }}</td>
                    <td class="px-6 py-4 text-sm text-white">{{ $item->user->first_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $item->status == 'published' ? 'bg-green-100 text-green-800' : ($item->status == 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-300">{{ $item->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('backend.admin.news.show', $item) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">Xem</a>
                        <a href="{{ route('backend.admin.news.edit', $item) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">Sửa</a>
                        <form action="{{ route('backend.admin.news.destroy', $item) }}" method="POST" class="d-inline swal-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-400">Chưa có tin tức nào{{ request('search') ? ' phù hợp với tìm kiếm' : '' }}.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        {{ $news->appends(request()->query())->links() }}
    </div>
</div>
@endsection
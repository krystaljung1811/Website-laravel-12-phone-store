@extends('layouts.admin')

@section('title', 'Quản Lý Vouchers')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Vouchers</h1>
        <a href="{{ route('backend.admin.vouchers.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition-colors">Thêm Voucher</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success bg-green-900 border border-green-600 text-white rounded mb-4 p-4">
        {{ session('success') }}
        <button type="button" class="float-end btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger bg-red-900 border border-red-600 text-white rounded mb-4 p-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-24">Mã Voucher</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase flex-1 max-w-[200px]">Tên</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-32">Giảm Giá</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-32">Loại</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-24">Sử Dụng</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-32">Ngày Hết Hạn</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-24">Trạng Thái</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-48">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                @forelse($vouchers as $voucher)
                <tr class="hover:bg-gray-600">
                    <td class="px-4 py-4 text-sm font-medium text-white whitespace-nowrap">{{ $voucher->voucher_code }}</td>
                    <td class="px-4 py-4 text-sm text-white truncate max-w-[200px]" title="{{ $voucher->voucher_name }}">
                        {{ Str::limit($voucher->voucher_name, 30) }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">
                        {{ $voucher->is_fixed ? number_format($voucher->discount_amount, 0, ',', '.') . ' VNĐ' : $voucher->discount_amount . '%' }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-600 text-white">{{ $voucher->type == 1 ? 'Phần trăm' : 'Giá trị cố định' }}</span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">{{ $voucher->uses }} / {{ $voucher->max_uses }}</td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">
                        @if($voucher->end_date)
                        {{ \Carbon\Carbon::parse($voucher->end_date)->format('d/m/Y') }}
                        @else
                        Không giới hạn
                        @endif
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full {{ $voucher->deleted_at ? 'bg-red-600' : 'bg-green-600' }} text-white">
                            {{ $voucher->deleted_at ? 'Đã xóa' : 'Hoạt động' }}
                        </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex flex-nowrap space-x-1">
                            <a href="{{ route('backend.admin.vouchers.show', $voucher) }}"
                                class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition-colors w-8 h-8"
                                title="Xem">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('backend.admin.vouchers.edit', $voucher) }}"
                                class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium text-white bg-yellow-600 rounded hover:bg-yellow-700 transition-colors w-8 h-8"
                                title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('backend.admin.vouchers.destroy', $voucher) }}" method="POST" class="inline swal-delete">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium text-white bg-red-600 rounded hover:bg-red-700 transition-colors w-8 h-8"
                                    title="Xóa">
                                    <i class="fas fa-trash"></i>
                                    <span class="sr-only">Xóa</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-4 text-center text-gray-400">Chưa có voucher nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">
        {{ $vouchers->links('pagination::tailwind') }}
    </div>
</div>
@endsection
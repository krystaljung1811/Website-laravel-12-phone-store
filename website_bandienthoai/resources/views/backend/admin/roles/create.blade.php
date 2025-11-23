@extends('layouts.admin')

@section('title', 'Thêm Role')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Thêm Role Mới</h1>
    <form action="{{ route('backend.admin.roles.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên Role <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Guard Name <span class="text-red-500">*</span></label>
                <input type="text" name="guard_name" value="web" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('guard_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Checkbox Groups for Permissions -->
        <div class="md:col-span-2 space-y-4 max-h-96 overflow-y-auto">
            <label class="block text-sm font-medium text-gray-300 mb-2">Permissions <span class="text-red-500">*</span></label>

            <!-- Special Full Access Checkbox -->
            <fieldset class="border border-gray-600 rounded-md p-3 bg-gray-700">
                <label class="flex items-center">
                    <input type="checkbox" name="permissions[]" value="all-permissions" class="mr-2 rounded" {{ old('permissions.0') == 'all-permissions' ? 'checked' : '' }}>
                    <span class="text-green-400 font-semibold">Full Access (Tất cả quyền)</span>
                </label>
                <p class="text-xs text-gray-400 ml-6 mt-1">Chọn để cấp toàn bộ quyền (dành cho Admin).</p>
            </fieldset>

            @foreach($groupedPermissions as $groupName => $groupPerms)
            <fieldset class="border border-gray-600 rounded-md p-3 bg-gray-700">
                <div class="flex justify-between items-center mb-2">
                    <legend class="text-sm font-medium text-white capitalize">{{ ucfirst($groupName) }} Permissions</legend>
                    <label class="flex items-center text-xs">
                        <input type="checkbox" class="group-select-all mr-1 rounded" data-group="{{ $groupName }}">
                        <span class="text-gray-300 cursor-pointer">Select All</span>
                    </label>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @foreach($groupPerms as $permission)
                    <label class="flex items-center">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="mr-2 rounded group-checkbox-{{ $groupName }}" {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                        <span class="text-xs text-gray-300">{{ $permission->name }}</span>
                    </label>
                    @endforeach
                </div>
            </fieldset>
            @endforeach
        </div>

        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('backend.admin.roles.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Lưu</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // JS để handle "Select All" cho từng nhóm
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.group-select-all').forEach(selectAll => {
            selectAll.addEventListener('change', function() {
                const group = this.dataset.group;
                const checkboxes = document.querySelectorAll(`.group-checkbox-${group}`);
                checkboxes.forEach(cb => cb.checked = this.checked);
            });
        });
    });
</script>
@endpush
@endsection
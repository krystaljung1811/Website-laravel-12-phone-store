@extends('layouts.admin')

@section('title', 'Sửa User')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Sửa User: {{ $user->username }}</h1>

    <form id="edit-user-form" action="{{ route('backend.admin.users.update', $user) }}" method="POST">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('username')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Họ</label>
                <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('first_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên</label>
                <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('last_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Trạng thái</label>
                <select name="status"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                    <option value="1" {{ old('status', $user->status) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $user->status) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Mật khẩu (để trống nếu không thay đổi)</label>
                <input type="password" id="password" name="password"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md 
                    focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                @error('password_confirmation')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Roles</label>
                <select name="roles[]" multiple
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white h-32">
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ $user->roles->contains($role->id) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('backend.admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Hủy</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Lưu</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(function() {
        $('input[name="username"]').focus();

        $("#edit-user-form").validate({
            rules: {
                username: {
                    required: true,
                    minlength: 3,
                    maxlength: 100,
                    noSpace: true
                },
                email: {
                    required: true,
                    email: true,
                    validEmail: true,
                    noSpace: true,
                    noHTML: true
                },
                first_name: {
                    required: true,
                    onlyLetters: true,
                    minlength: 1,
                    maxlength: 50,
                    noSpace: true
                },
                last_name: {
                    required: true,
                    onlyLetters: true,
                    minlength: 1,
                    maxlength: 100,
                    noSpace: true
                },
                password: {
                    minlength: 8,
                    maxlength: 100,
                    noWhitespace: true
                },
                password_confirmation: {
                    equalTo: "#password",
                    noWhitespace: true
                },
                status: {
                    required: true,
                    noSpecialChars: true
                },
                "roles[]": {
                    required: true
                }
            },
            messages: {
                username: {
                    required: "Vui lòng nhập username",
                    minlength: "Vui lòng nhập username ít nhất 3 ký tự",
                    maxlength: "Vui lòng nhập username cần ít hơn 100 ký tự",
                    noSpace: "Vui lòng không nhập toàn khoảng trắng"
                },
                email: {
                    required: "Vui lòng nhập email",
                    email: "Email không hợp lệ",
                    validEmail: "Email không hợp lệ, vui lòng nhập đúng định dạng",
                    noSpace: "Vui lòng không được chỉ nhập khoảng trắng",
                    noHTML: "Không được chứa thẻ HTML trong email"
                },
                first_name: {
                    required: "Vui lòng nhập họ",
                    noSpace: "Vui lòng không nhập toàn khoảng trắng",
                    onlyLetters: "Vui lòng nhập họ chỉ được chứa ký tự chữ cái",
                    minlength: "Họ phải có ít nhất 1 ký tự",
                    maxlength: "Vui lòng nhập họ không được vượt quá 50 ký tự"
                },
                last_name: {
                    required: "Vui lòng nhập tên",
                    onlyLetters: "Vui lòng nhập tên chỉ được chứa ký tự chữ cái",
                    minlength: "Tên phải có ít nhất 1 ký tự",
                    maxlength: "Vui lòng nhập tên không được vượt quá 100 ký tự",
                    noSpace: "Vui lòng không nhập toàn khoảng trắng"
                },
                password: {
                    minlength: "Mật khẩu ít nhất 8 ký tự",
                    maxlength: "Mật khẩu cần ít hơn 100 ký tự",
                    noWhitespace: "Vui lòng nhập mật khẩu không được chứa khoảng trắng"
                },
                password_confirmation: {
                    equalTo: "Mật khẩu không khớp",
                    noWhitespace: "Vui lòng không được chỉ nhập khoảng trắng"
                },
                status: {
                    required: "Vui lòng chọn trạng thái",
                    noSpecialChars: "Giá trị trạng thái không hợp lệ"
                },
                "roles[]": {
                    required: "Vui lòng chọn ít nhất 1 vai trò"
                }
            },
            errorElement: "p",
            errorClass: "text-red-500 text-sm mt-1"
        });
    });
</script>
@endpush
@endsection
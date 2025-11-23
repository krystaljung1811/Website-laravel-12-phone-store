<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles');

        // Tìm kiếm username/email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10);
        return view('backend.admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('backend.admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'username' => ['required', 'string', 'max:191', 'unique:' . User::class],
                'first_name' => 'required|string|max:191',
                'last_name' => 'required|string|max:191',
                'email' => ['required', 'string', 'email', 'max:191', 'unique:' . User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'status' => 'boolean',
            ],
            [
                'username.unique' => 'Username đã tồn tại, vui lòng chọn username khác.',
                'email.unique' => 'Email đã tồn tại, vui lòng sử dụng email khác.',
            ]
        );

        $data = $request->only(['username', 'first_name', 'last_name', 'email', 'status']);
        $data['password'] = Hash::make($request->password);

        $user = User::create($data);

        $roleIds = $request->input('roles', []);
        $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();
        $user->syncRoles($roleNames);

        return redirect()->route('backend.admin.users.index')
            ->with('success', 'Thêm user thành công!');
    }

    public function show($id)
    {
        $user = User::with(['roles', 'customer'])->find($id);

        if (!$user) {
            return redirect()->route('backend.admin.users.index')
                ->with('error', 'Không thể xem vì người dùng này đã bị xóa hoặc không tồn tại.');
        }

        return view('backend.admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('backend.admin.users.index')
                ->with('error', 'Người dùng này đã bị xóa hoặc không tồn tại.');
        }

        $roles = Role::all();
        return view('backend.admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('backend.admin.users.index')
                ->with('error', 'Không thể cập nhật vì người dùng này đã bị xóa hoặc không tồn tại.');
        }

        $validated = $request->validate(
            [
                'username' => 'required|string|max:100|unique:users,username,' . $id,
                'email' => 'required|email|max:100|unique:users,email,' . $id,
                'first_name' => 'required|string|max:50',
                'last_name' => 'required|string|max:100',
                'status' => 'required|boolean',
                'password' => 'nullable|min:8|max:100|confirmed',
                'roles' => 'required|array',
            ],
            [
                'username.unique' => 'Username đã tồn tại, vui lòng chọn username khác.',
                'email.unique' => 'Email đã tồn tại, vui lòng sử dụng email khác.',
            ]
        );

        // 🔹 Hash mật khẩu nếu có nhập
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']); // tránh overwrite bằng null
        }

        $user->update($validated);

        if ($request->filled('roles')) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('backend.admin.users.index')
            ->with('success', 'Cập nhật người dùng thành công!');
    }

    public function destroy($id)
    {
        $user = User::with('roles')->find($id);

        if (!$user) {
            return redirect()->route('backend.admin.users.index')
                ->with('error', 'Không thể thực hiện vì người dùng này đã bị xóa hoặc không tồn tại.');
        }

        // 🔹 Kiểm tra nếu user có vai trò Admin
        if ($user->roles->contains('name', 'administrator')) {
            return redirect()->route('backend.admin.users.index')
                ->with('error', 'Không thể xóa tài khoản có quyền Admin.');
        }

        $user->delete();

        return redirect()->route('backend.admin.users.index')
            ->with('success', 'Xóa user thành công!');
    }
}

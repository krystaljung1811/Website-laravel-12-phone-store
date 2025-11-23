<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->paginate(10);
        return view('backend.admin.roles.index', compact('roles'));
    }

    public function show(Role $role)
    {
        $role->load('permissions');
        return view('backend.admin.roles.show', compact('role'));
    }

    public function create()
    {
        $permissions = Permission::all();
        $groupedPermissions = $this->groupPermissions($permissions); // Helper để group
        return view('backend.admin.roles.create', compact('groupedPermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'guard_name' => 'required',
        ]);

        $role = Role::create($request->only(['name', 'guard_name']));

        // Xử lý permissions: Nếu có 'all-permissions', sync tất cả
        $permissionIds = $request->input('permissions', []);
        if (in_array('all-permissions', $permissionIds)) {
            $allPermissions = Permission::pluck('id')->toArray();
            $role->syncPermissions($allPermissions);
        } else {
            $role->syncPermissions($permissionIds);
        }

        return redirect()->route('backend.admin.roles.index')->with('success', 'Thêm role thành công!');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $groupedPermissions = $this->groupPermissions($permissions, $role->permissions->pluck('id')->toArray());
        return view('backend.admin.roles.edit', compact('role', 'groupedPermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'guard_name' => 'required',
        ]);

        $role->update($request->only(['name', 'guard_name']));

        // Xử lý permissions tương tự store
        $permissionIds = $request->input('permissions', []);
        if (in_array('all-permissions', $permissionIds)) {
            $allPermissions = Permission::pluck('id')->toArray();
            $role->syncPermissions($allPermissions);
        } else {
            $role->syncPermissions($permissionIds);
        }

        return redirect()->route('backend.admin.roles.index')->with('success', 'Cập nhật role thành công!');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('backend.admin.roles.index')->with('success', 'Xóa role thành công!');
    }

    // Helper để group permissions theo prefix (e.g., 'categories-*')
    private function groupPermissions($permissions, $selectedIds = [])
    {
        return $permissions->groupBy(function ($permission) {
            $parts = explode('-', $permission->name);
            return $parts[0] ?? 'other'; // Nhóm theo phần đầu (e.g., 'categories', 'products')
        });
    }
}

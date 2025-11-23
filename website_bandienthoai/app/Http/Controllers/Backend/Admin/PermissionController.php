<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Permission::query();

        // Tìm kiếm theo name hoặc guard_name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('guard_name', 'like', "%{$search}%");
            });
        }

        $permissions = $query->paginate(10);
        $permissions->appends($request->only('search')); // Giữ search param trong pagination

        return view('backend.admin.permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('backend.admin.permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'guard_name' => 'required',
        ]);

        Permission::create($request->all());

        return redirect()->route('backend.admin.permissions.index')->with('success', 'Thêm permission thành công!');
    }

    public function show(Permission $permission)
    {
        return view('backend.admin.permissions.show', compact('permission'));
    }

    public function edit(Permission $permission)
    {
        return view('backend.admin.permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name,' . $permission->id,
            'guard_name' => 'required',
        ]);

        $permission->update($request->all());

        return redirect()->route('backend.admin.permissions.index')->with('success', 'Cập nhật permission thành công!');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('backend.admin.permissions.index')->with('success', 'Xóa permission thành công!');
    }
}

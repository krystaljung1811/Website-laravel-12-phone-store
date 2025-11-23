<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopSupplier;
use Illuminate\Support\Facades\Storage;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = ShopSupplier::withCount('products')->paginate(10);
        return view('backend.admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('backend.admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_code' => 'required|unique:shop_suppliers',
            'supplier_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/suppliers', 'public');
        }

        ShopSupplier::create($data);

        return redirect()->route('backend.admin.suppliers.index')->with('success', 'Thêm nhà cung cấp thành công!');
    }

    public function show(ShopSupplier $supplier)
    {
        $supplier->load('products');
        return view('backend.admin.suppliers.show', compact('supplier'));
    }

    public function edit(ShopSupplier $supplier)
    {
        return view('backend.admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, ShopSupplier $supplier)
    {
        $request->validate([
            'supplier_code' => 'required|unique:shop_suppliers,supplier_code,' . $supplier->id,
            'supplier_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        // Trong update
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete('uploads/' . $supplier->image);
            $data['image'] = $request->file('image')->store('uploads/suppliers', 'public');
        }

        $supplier->update($data);

        return redirect()->route('backend.admin.suppliers.index')->with('success', 'Cập nhật nhà cung cấp thành công!');
    }

    public function destroy(ShopSupplier $supplier)
    {
        Storage::disk('public')->delete($supplier->image);
        $supplier->delete();

        return redirect()->route('backend.admin.suppliers.index')->with('success', 'Xóa nhà cung cấp thành công!');
    }
}

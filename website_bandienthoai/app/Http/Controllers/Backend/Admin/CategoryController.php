<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopCategory;
use App\Models\ShopProduct;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ShopCategory::withCount('products')->paginate(10);
        return view('backend.admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('backend.admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_code' => 'required|unique:shop_categories',
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/categories', 'public');
        }

        ShopCategory::create($data);

        return redirect()->route('backend.admin.categories.index')->with('success', 'Thêm danh mục thành công!');
    }

    public function show(ShopCategory $category)
    {
        // Thêm ->with(...) để lấy dữ liệu cần thiết cho giao diện mới
        $products = ShopProduct::where('category_id', $category->id)
            ->where('status_active', true)
            ->with(['variants', 'reviews', 'supplier']) // <--- THÊM DÒNG NÀY
            ->paginate(12);

        return view('frontend.categories.show', compact('category', 'products'));
    }

    public function edit(ShopCategory $category)
    {
        return view('backend.admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ShopCategory $category)
    {
        $request->validate([
            'category_code' => 'required|unique:shop_categories,category_code,' . $category->id,
            'category_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete('uploads/' . $category->image);
            $data['image'] = $request->file('image')->store('uploads/categories', 'public');
        }

        $category->update($data);

        return redirect()->route('backend.admin.categories.index')->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy(ShopCategory $category)
    {
        Storage::disk('public')->delete($category->image);
        $category->delete();

        return redirect()->route('backend.admin.categories.index')->with('success', 'Xóa danh mục thành công!');
    }
}

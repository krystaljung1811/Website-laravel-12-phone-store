<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopNews;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = ShopNews::with('user');
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('content', 'like', '%' . $request->search . '%');
        }
        $news = $query->latest()->paginate(10);
        $news->appends($request->only('search'));
        return view('backend.admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('backend.admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published,archived',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::user()->id; // Tự động lấy user hiện tại

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('uploads/news', 'public');
        }

        ShopNews::create($data);

        return redirect()->route('backend.admin.news.index')->with('success', 'Thêm tin tức thành công!');
    }

    public function show(ShopNews $news)
    {
        $news->load('user');
        return view('backend.admin.news.show', compact('news'));
    }

    public function edit(ShopNews $news)
    {
        return view('backend.admin.news.edit', compact('news'));
    }

    public function update(Request $request, ShopNews $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published,archived',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            if ($news->image) Storage::disk('public')->delete('uploads/' . $news->image);
            $data['image'] = $request->file('image')->store('uploads/news', 'public');
        }

        $news->update($data);

        return redirect()->route('backend.admin.news.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy(ShopNews $news)
    {
        if ($news->image) Storage::disk('public')->delete('uploads/' . $news->image);
        $news->delete();
        return redirect()->route('backend.admin.news.index')->with('success', 'Xóa thành công!');
    }
}

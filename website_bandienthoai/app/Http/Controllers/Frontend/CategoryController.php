<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopCategory;
use App\Models\ShopProduct;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ShopCategory::all();
        return view('frontend.categories.index', compact('categories'));
    }

    public function show(ShopCategory $category)
    {
        $products = ShopProduct::where('category_id', $category->id)->where('status_active', true)->paginate(12);
        return view('frontend.categories.show', compact('category', 'products'));
    }
}

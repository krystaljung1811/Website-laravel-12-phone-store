<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopProduct;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = trim($request->get('q'));

        $products = ShopProduct::where('status_active', true)
            ->where(function ($q) use ($query) {
                $q->where('product_name', 'like', "%{$query}%")
                    ->orWhere('short_description', 'like', "%{$query}%")
                    ->orWhereHas('supplier', function ($sub) use ($query) {
                        // Cho phép tìm theo tên hãng (vd: Samsung, Xiaomi, Oppo)
                        $sub->where('supplier_name', 'like', "%{$query}%");
                    })
                    ->orWhereHas('category', function ($sub) use ($query) {
                        // Cho phép tìm theo tên danh mục (vd: Điện thoại, Laptop)
                        $sub->where('category_name', 'like', "%{$query}%");
                    });
            })
            ->with('supplier', 'category')
            ->paginate(12);

        return view('frontend.search', compact('products', 'query'));
    }
}

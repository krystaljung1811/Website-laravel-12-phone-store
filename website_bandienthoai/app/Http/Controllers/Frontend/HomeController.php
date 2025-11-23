<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ShopProduct;
use App\Models\ShopCategory;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Tạo Query cơ bản: Join bảng order_items để tính tổng bán
        // Sử dụng subquery để tối ưu hiệu suất thay vì join trực tiếp bảng lớn
        $soldSubquery = DB::table('shop_order_items')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id');

        $baseQuery = ShopProduct::where('status_active', true)
            ->with(['supplier', 'variants']) // Load variants để tính giá ở view
            ->leftJoinSub($soldSubquery, 'sales', 'shop_products.id', '=', 'sales.product_id')
            ->select('shop_products.*', DB::raw('COALESCE(sales.total_sold, 0) as total_sold'));

        // 2. Lấy danh sách ƯU TIÊN: Sản phẩm được đánh dấu là Nổi bật (Featured)
        // Sắp xếp theo số lượng bán giảm dần
        $featuredProducts = (clone $baseQuery)
            ->where('status_featured', true)
            ->orderByDesc('total_sold')
            ->orderByDesc('created_at') // Nếu bán bằng nhau thì lấy mới nhất
            ->take(8)
            ->get();

        // 3. Nếu chưa đủ 8 sản phẩm, lấy thêm sản phẩm thường bán chạy nhất để lấp đầy
        if ($featuredProducts->count() < 8) {
            $needed = 8 - $featuredProducts->count();
            $existingIds = $featuredProducts->pluck('id');

            $moreProducts = (clone $baseQuery)
                ->whereNotIn('shop_products.id', $existingIds) // Tránh trùng sản phẩm đã lấy
                ->orderByDesc('total_sold')
                ->orderByDesc('created_at')
                ->take($needed)
                ->get();

            $featuredProducts = $featuredProducts->merge($moreProducts);
        }

        // Lấy danh mục
        $categories = ShopCategory::all();

        return view('frontend.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ]);
    }
}

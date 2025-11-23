<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopProduct;
use App\Models\ShopProductReview;
use App\Models\ShopSupplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Query cơ bản
        $query = ShopProduct::query()
            ->where('status_active', true)
            ->with(['category', 'supplier', 'reviews', 'variants']); // Eager load

        // Join để lấy total_sold phục vụ sắp xếp
        $query->leftJoinSub(
            DB::table('shop_order_items')
                ->select('product_id', DB::raw('COALESCE(SUM(quantity), 0) as total_sold'))
                ->groupBy('product_id'),
            'order_items',
            'shop_products.id',
            '=',
            'order_items.product_id'
        )->select('shop_products.*', 'order_items.total_sold');

        // 1. Lọc theo nhà cung cấp
        if ($supplierId = $request->query('supplier')) {
            $query->where('supplier_id', $supplierId);
        }

        // 2. Lọc theo giá (SỬA LỖI SQL TẠI ĐÂY)
        if ($price = $request->query('price')) {
            $low = match ($price) {
                'under_5m' => 0,
                '5m_to_10m' => 5000000,
                'above_10m' => 10000000,
                default => null
            };
            $high = match ($price) {
                'under_5m' => 4999999,
                '5m_to_10m' => 10000000,
                'above_10m' => PHP_INT_MAX,
                default => null
            };

            if ($low !== null && $high !== null) {
                $query->where(function ($q) use ($low, $high) {
                    // TRƯỜNG HỢP 1: Sản phẩm KHÔNG có biến thể (Dùng giá promotion hoặc price)
                    $q->where(function ($sub) use ($low, $high) {
                        $sub->doesntHave('variants')
                            ->whereRaw('COALESCE(NULLIF(promotion_price, 0), price) >= ?', [$low])
                            ->whereRaw('COALESCE(NULLIF(promotion_price, 0), price) <= ?', [$high]);
                    })
                        // TRƯỜNG HỢP 2: Sản phẩm CÓ biến thể (Check giá trong bảng variants)
                        ->orWhereHas('variants', function ($v) use ($low, $high) {
                            // Logic SQL: Nếu có promotion_price < final_price thì lấy promotion, ngược lại lấy final
                            $v->whereRaw('IF(promotion_price > 0 AND promotion_price < final_price, promotion_price, final_price) >= ?', [$low])
                                ->whereRaw('IF(promotion_price > 0 AND promotion_price < final_price, promotion_price, final_price) <= ?', [$high]);
                        });
                });
            }
        }

        // 3. Sắp xếp
        $sort = $request->query('sort');
        switch ($sort) {
            case 'bestseller':
                $query->orderByDesc('order_items.total_sold');
                break;
            case 'price_asc':
                // Sắp xếp giá tăng dần (tương đối khó vì lẫn lộn variant/base, ưu tiên sắp theo giá base)
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
        }

        // Phân trang
        $products = $query->paginate(12)->appends($request->query());

        // Lấy danh sách hãng
        $suppliers = ShopSupplier::orderBy('supplier_name')->get();

        return view('frontend.products.index', compact('products', 'suppliers'));
    }

    public function show(ShopProduct $product)
    {
        // Load relationships
        $product->load(['category', 'supplier', 'reviews.customer.user', 'images', 'variants']);

        // Tính tổng đã bán
        $total_sold = DB::table('shop_order_items')
            ->where('product_id', $product->id)
            ->sum('quantity');

        return view('frontend.products.show', compact('product', 'total_sold'));
    }

    public function storeReview(Request $request, ShopProduct $product)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        if (!$user || !$user->customer) {
            return redirect()->back()->with('error', 'Vui lòng đăng nhập tài khoản khách hàng để đánh giá.');
        }

        // Kiểm tra xem đã mua hàng chưa (Optional - nếu muốn chặt chẽ)
        // ...

        $existingReview = ShopProductReview::where('product_id', $product->id)
            ->where('customer_id', $user->customer->id)
            ->exists();

        if ($existingReview) {
            return redirect()->back()->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }

        ShopProductReview::create([
            'product_id' => $product->id,
            'customer_id' => $user->customer->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Cảm ơn bạn đã đánh giá!');
    }
}

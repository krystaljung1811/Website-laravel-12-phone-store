<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopWishlist;
use App\Models\ShopProduct;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // ✅ QUAN TRỌNG: Load nested relationships (product.variants, product.reviews...)
        // để có dữ liệu tính giá range, sao đánh giá và badge trong view
        $wishlist = $user->wishlists()
            ->with([
                'product.variants',
                'product.reviews',
                'product.supplier',
                'variant' // Load cả variant cụ thể được lưu trong wishlist (nếu có)
            ])
            ->latest() // Sắp xếp mới nhất
            ->paginate(12);

        return view('frontend.wishlist.index', compact('wishlist'));
    }

    public function store(Request $request, ShopProduct $product)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để thêm vào wishlist.');
        }

        // ✅ Cho phép variant_id trống hoặc không tồn tại
        $variantId = $request->input('variant_id') ?: null;

        // ✅ Kiểm tra trùng lặp (user + product + variant)
        $exists = ShopWishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where(function ($query) use ($variantId) {
                if ($variantId) {
                    $query->where('variant_id', $variantId);
                } else {
                    $query->whereNull('variant_id');
                }
            })
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'Sản phẩm đã có trong danh sách yêu thích.');
        }

        // ✅ Tạo wishlist mới, không kiểm tra tồn kho
        ShopWishlist::create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'variant_id' => $variantId,
        ]);

        return redirect()->back()->with('success', 'Đã thêm vào danh sách yêu thích!');
    }


    public function destroy(ShopWishlist $wishlist)
    {
        $user = Auth::user();
        if ($user->id !== $wishlist->user_id) {
            abort(403);
        }

        $wishlist->delete();

        return redirect()->route('frontend.wishlist.index')->with('success', 'Đã xóa khỏi danh sách yêu thích!');
    }
}

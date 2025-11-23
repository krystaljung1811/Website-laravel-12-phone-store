<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopProduct;
use App\Models\ShopProductVariant;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        // Sanitize cart keys: remove empty or non-scalar keys that can break route generation
        $originalKeys = array_keys($cart);
        foreach ($originalKeys as $key) {
            if (!is_scalar($key) || $key === '' || $key === null) {
                unset($cart[$key]);
            }
        }
        // If sanitization changed the cart, persist it
        if ($cart !== session('cart', [])) {
            session(['cart' => $cart]);
        }
        // Load full details for cart items (products and variants)
        foreach ($cart as $key => &$item) {
            $parts = explode('|', $key);
            $productId = $parts[0];
            $variantId = isset($parts[1]) ? $parts[1] : null;
            $product = ShopProduct::find($productId);
            if ($product) {
                $item['product'] = $product; // Attach full product for view
                $item['name'] = $product->product_name;
                if ($variantId) {
                    $variant = ShopProductVariant::find($variantId);
                    if ($variant) {
                        $item['variant'] = $variant; // Attach variant
                        $item['name'] .= " ({$variant->color}, {$variant->ram_gb}GB)";
                        $item['price'] = $variant->final_price; // Update price if changed
                    }
                } else {
                    $item['price'] = $product->promotion_price ?? $product->price;
                }
                $item['image'] = $product->image;
            }
        }
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        return view('frontend.cart.index', compact('cart', 'total'));
    }

    public function store(Request $request, ShopProduct $product)
    {
        Log::info('[CartController@store] called', [
            'route_product' => $request->route('product'),
            'input_product_id' => $request->input('product_id'),
            'product_instance' => isset($product) ? class_basename($product) : null,
            'variant_id' => $request->input('variant_id'),
            'quantity' => $request->input('quantity'),
            'has_variants' => $product->variants->count() > 0
        ]);

        // Nếu có variants nhưng không gửi variant_id, báo lỗi
        if ($product->variants->count() > 0 && empty($request->variant_id)) {
            return redirect()->back()->with('error', 'Vui lòng chọn màu sắc và dung lượng trước khi thêm vào giỏ hàng.');
        }

        $cart = session('cart', []);

        // Dynamic max for quantity based on stock (từ variant nếu có, else product)
        $maxQuantity = $product->quantity ?? 100;
        if ($request->filled('variant_id')) {
            $variant = ShopProductVariant::find($request->variant_id);
            if ($variant) {
                $maxQuantity = $variant->quantity ?? 100;
            }
        }

        // Validation
        $rules = [
            'quantity' => "required|integer|min:1|max:{$maxQuantity}",
        ];
        $variantIds = $product->variants->pluck('id')->implode(',');
        if ($product->variants->count() > 0) {
            $rules['variant_id'] = "required|exists:shop_product_variants,id|in:{$variantIds}";
        } else {
            $rules['variant_id'] = 'nullable';
        }
        $request->validate($rules);

        $quantity = $request->quantity ?? 1;
        $variantId = $request->variant_id;
        $variant = $variantId ? ShopProductVariant::find($variantId) : null;

        // Check stock (double check)
        if ($variant) {
            if (!$variant->product->status_active || $variant->isOutOfStock || $quantity > $variant->quantity) {
                return redirect()->back()->with('error', 'Biến thể này hết hàng hoặc số lượng không hợp lệ.');
            }
            $price = $variant->final_price;
            $name = $product->product_name . " ({$variant->color}, {$variant->ram_gb}GB)";
        } elseif (!$product->status_active || $product->isOutOfStock || $quantity > $product->quantity) {
            return redirect()->back()->with('error', 'Sản phẩm hiện hết hàng hoặc số lượng không hợp lệ.');
        } else {
            $price = $product->promotion_price ?? $product->price;
            $name = $product->product_name;
        }

        // Determine product id
        $id = $product->id ?? $request->route('product') ?? $request->input('product_id') ?? null;
        Log::info('[CartController@store] resolved id', ['id' => $id]);

        if (empty($id)) {
            return redirect()->back()->with('error', 'Sản phẩm không hợp lệ. Vui lòng thử lại.');
        }

        // Generate unique key
        $cartKey = $id . ($variantId ? '|' . $variantId : '');

        // Migrate stray empty key
        if (isset($cart['']) && !isset($cart[$cartKey])) {
            $cart[$cartKey] = $cart[''];
            unset($cart['']);
        }

        if (isset($cart[$cartKey])) {
            $existingQty = $cart[$cartKey]['quantity'] ?? 0;
            $newTotalQty = $existingQty + $quantity;
            if ($variant && $newTotalQty > $variant->quantity) {
                return redirect()->back()->with('error', 'Số lượng vượt quá tồn kho.');
            } elseif (!$variant && $newTotalQty > $product->quantity) {
                return redirect()->back()->with('error', 'Số lượng vượt quá tồn kho.');
            }
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
                'image' => $product->image ?? null,
                'variant_id' => $variantId,
            ];
        }

        session(['cart' => $cart]);
        Log::info('[CartController@store] session cart after', ['cart_keys' => array_keys($cart)]);

        return redirect()->back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    public function update(Request $request, $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:100']);
        $cartSession = session('cart', []);
        if (isset($cartSession[$cart])) {
            $parts = explode('|', $cart);
            $productId = $parts[0];
            $variantId = isset($parts[1]) ? $parts[1] : null;
            $product = ShopProduct::find($productId);
            $variant = $variantId ? ShopProductVariant::find($variantId) : null;
            $newQty = $request->quantity;
            if ($variant && $newQty > $variant->quantity) {
                return redirect()->back()->with('error', 'Số lượng vượt quá tồn kho của biến thể.');
            } elseif (!$variant && $newQty > $product->quantity) {
                return redirect()->back()->with('error', 'Số lượng vượt quá tồn kho.');
            }
            $cartSession[$cart]['quantity'] = $newQty;
            session(['cart' => $cartSession]);
        }
        return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công!');
    }

    public function destroy(Request $request, $cart)
    {
        $cartSession = session('cart', []);
        unset($cartSession[$cart]);
        session(['cart' => $cartSession]);
        return redirect()->route('frontend.cart.index')->with('success', 'Đã xóa khỏi giỏ hàng!');
    }
}

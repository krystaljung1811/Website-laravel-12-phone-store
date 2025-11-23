<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopProduct;
use App\Models\ShopCategory;
use App\Models\ShopSupplier;
use App\Models\ShopProductVariant;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = ShopProduct::with('variants')->paginate(10);
        return view('backend.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ShopCategory::all();
        $suppliers = ShopSupplier::all();
        return view('backend.products.create', compact('categories', 'suppliers'));
    }

    public function show(ShopProduct $product)
    {
        $product->load('category', 'variants', 'reviews.customer.user', 'images');
        return view('backend.products.show', compact('product'));
    }

    /**
     * Store product + variants.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:500',
            'product_code' => 'required|string|max:50|unique:shop_products',
            'price' => 'required|numeric|min:0', // Base price, variants adjust from this
            'promotion_price' => 'nullable|numeric|min:0|lt:price', // Base promotion < price
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:shop_categories,id',
            'supplier_id' => 'required|exists:shop_suppliers,id',
            'short_description' => 'required|string',
            'full_description' => 'required|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'status_active' => 'boolean',
            'status_featured' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = ShopProduct::create($validated);

        $hasVariants = false;

        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                if (!empty($variantData['color']) || !empty($variantData['ram_gb'])) {
                    $rawAdj = (float) str_replace(['.', ','], '', $variantData['price_adjustment'] ?? 0);
                    $basePrice = $product->price; // Always from base price, not promotion

                    // Calculate original_price (final_price in DB)
                    $originalPrice = $basePrice + $rawAdj;
                    $priceAdjustment = $rawAdj;
                    if ($rawAdj > 0 && $rawAdj >= ($basePrice * 0.5)) {
                        $originalPrice = $rawAdj;
                        $priceAdjustment = $rawAdj - $basePrice;
                    }

                    // Promotion for variant: separate, must < originalPrice
                    $rawPromo = str_replace(['.', ','], '', $variantData['promotion_price'] ?? '');
                    $promotionPrice = $rawPromo ? (float) $rawPromo : null;

                    // Validate promotion < original if set
                    if ($promotionPrice && $promotionPrice >= $originalPrice) {
                        return back()->withErrors(['promotion_price' => 'Giá khuyến mãi phải nhỏ hơn giá gốc của biến thể.']);
                    }

                    $variant = $product->variants()->create([
                        'color' => $variantData['color'] ?? null,
                        'ram_gb' => $variantData['ram_gb'] ?? null,
                        'quantity' => (int) ($variantData['quantity'] ?? 0),
                        'price_adjustment' => $priceAdjustment,
                        'promotion_price' => $promotionPrice,
                        'final_price' => $originalPrice, // Store original_price as final_price in DB
                        'sku' => $variantData['sku'] ?? null,
                    ]);

                    // Trigger mutator/accessors if needed, but since set directly, ok
                    $hasVariants = true;
                }
            }
        }

        if ($hasVariants) {
            $product->update(['quantity' => 0]); // Base quantity irrelevant
            // Do NOT set price=0; keep base price for reference
        }

        return redirect()->route('backend.products.index')->with('success', 'Sản phẩm đã được tạo thành công!');
    }

    public function edit(ShopProduct $product)
    {
        $categories = ShopCategory::all();
        $suppliers = ShopSupplier::all();
        $product->load('variants');
        return view('backend.products.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * Update product + new variants
     */
    public function update(Request $request, ShopProduct $product)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_code' => 'required|string|max:50|unique:shop_products,product_code,' . $product->id,
            'price' => 'required|numeric|min:0',
            'promotion_price' => 'nullable|numeric|min:0|lt:price',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:shop_categories,id',
            'supplier_id' => 'nullable|exists:shop_suppliers,id',
            'short_description' => 'required|string',
            'full_description' => 'required|string',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'status_active' => 'required|boolean',
            'status_featured' => 'required|boolean',
        ]);

        $data = $request->only([
            'product_name',
            'product_code',
            'price',
            'promotion_price',
            'quantity',
            'category_id',
            'supplier_id',
            'short_description',
            'full_description',
            'status_active',
            'status_featured',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Add new variants (similar to store, but check if product now has variants)
        $hadVariantsBefore = $product->variants()->count() > 0;
        if ($request->has('new_variants')) {
            foreach ($request->new_variants as $variantData) {
                if (!empty($variantData['color']) || !empty($variantData['ram_gb'])) {
                    $rawAdj = (float) str_replace(['.', ','], '', $variantData['price_adjustment'] ?? 0);
                    $basePrice = $product->price; // Fresh price after update

                    $originalPrice = $basePrice + $rawAdj;
                    $priceAdjustment = $rawAdj;
                    if ($rawAdj > 0 && $rawAdj >= ($basePrice * 0.5)) {
                        $originalPrice = $rawAdj;
                        $priceAdjustment = $rawAdj - $basePrice;
                    }

                    $rawPromo = str_replace(['.', ','], '', $variantData['promotion_price'] ?? '');
                    $promotionPrice = $rawPromo ? (float) $rawPromo : null;

                    if ($promotionPrice && $promotionPrice >= $originalPrice) {
                        return back()->withErrors(['promotion_price' => 'Giá khuyến mãi phải nhỏ hơn giá gốc của biến thể.']);
                    }

                    $product->variants()->create([
                        'color' => $variantData['color'] ?? null,
                        'ram_gb' => $variantData['ram_gb'] ?? null,
                        'quantity' => (int) ($variantData['quantity'] ?? 0),
                        'price_adjustment' => $priceAdjustment,
                        'promotion_price' => $promotionPrice,
                        'final_price' => $originalPrice,
                        'sku' => $variantData['sku'] ?? null,
                    ]);
                }
            }
        }

        $hasVariantsNow = $product->fresh()->variants()->count() > 0;
        if ($hasVariantsNow && !$hadVariantsBefore) {
            $product->update(['quantity' => 0]);
        }

        return redirect()->route('backend.products.index')->with('success', 'Sản phẩm đã được cập nhật.');
    }

    public function destroy(ShopProduct $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('backend.products.index')->with('success', 'Xóa sản phẩm thành công!');
    }

    public function destroyVariant(ShopProduct $product, ShopProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }
        $variant->delete();
        return back()->with('success', 'Xóa biến thể thành công!');
    }
}

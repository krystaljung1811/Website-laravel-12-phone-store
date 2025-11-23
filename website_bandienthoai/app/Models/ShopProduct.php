<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopProduct extends Model
{
    protected $table = 'shop_products';
    protected $fillable = [
        'product_code',
        'product_name',
        'image',
        'short_description',
        'full_description',
        'price',
        'promotion_price',
        'quantity',
        'weight',
        'status_active',
        'status_featured',
        'category_id',
        'supplier_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'promotion_price' => 'decimal:2',
        'quantity' => 'integer',  // ✅ Cast thành integer để so sánh dễ
        'status_active' => 'boolean',
        'status_featured' => 'boolean',
    ];

    // ✅ Accessor: Kiểm tra hết hàng
    public function getIsOutOfStockAttribute()
    {
        if ($this->variants()->exists()) {  // Kiểm tra nếu có variants
            return $this->variants->sum('quantity') <= 0;
        }
        return $this->quantity <= 0;  // Không có variants: dùng quantity gốc
    }

    // Accessor: Trạng thái stock (cho badge)
    public function getStockStatusAttribute()
    {
        if ($this->variants()->exists()) {  // Nếu có variants
            $totalStock = $this->variants->sum('quantity');
            return $this->isOutOfStock ? 'Hết Hàng' : 'Còn Hàng (' . $totalStock . ')';
        }
        return $this->isOutOfStock ? 'Hết Hàng' : 'Còn Hàng (' . $this->quantity . ')';  // Không có: dùng quantity gốc
    }

    public function getDisplayPriceAttribute()
    {
        if ($this->variants()->exists()) {
            $minPrice = $this->variants->min(fn($v) => $v->final_price);
            $maxPrice = $this->variants->max(fn($v) => $v->final_price);

            // Nếu tất cả variant có cùng giá
            if ($minPrice == $maxPrice) {
                return number_format($minPrice) . ' VNĐ';
            }

            // Nếu khác nhau → hiển thị khoảng giá
            return 'Từ ' . number_format($minPrice) . ' - ' . number_format($maxPrice) . ' VNĐ';
        }

        // Không có variant → dùng giá gốc hoặc khuyến mãi
        $basePrice = $this->promotion_price ?? $this->price;
        return number_format($basePrice) . ' VNĐ';
    }

    // ✅ Accessor mới: Kiểm tra có khuyến mãi không (cho badge Sale)
    public function getIsOnSaleAttribute()
    {
        if ($this->promotion_price && $this->promotion_price < $this->price) {
            return true;
        }

        if ($this->variants()->exists()) {
            if (!$this->relationLoaded('variants')) {
                $this->load('variants');
            }
            $minPrice = $this->variants->min('final_price');
            return $minPrice < $this->price;
        }

        return false;
    }

    // ✅ Accessor: Giá variant min/max (cho hiển thị)
    public function getMinVariantPriceAttribute()
    {
        if (!$this->relationLoaded('variants')) {
            $this->load('variants');
        }
        return $this->variants->min('final_price');
    }

    public function getMaxVariantPriceAttribute()
    {
        if (!$this->relationLoaded('variants')) {
            $this->load('variants');
        }
        return $this->variants->max('final_price');
    }

    public function category()
    {
        return $this->belongsTo(ShopCategory::class, 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(ShopSupplier::class, 'supplier_id');
    }

    public function reviews()
    {
        return $this->hasMany(ShopProductReview::class, 'product_id');
    }

    public function images()
    {
        return $this->hasMany(ShopProductImage::class, 'product_id');
    }

    public function discounts()
    {
        return $this->hasMany(ShopProductDiscount::class, 'product_id');
    }

    public function scopeSamsung($query)
    {
        return $query->whereHas('supplier', function ($q) {
            $q->where('supplier_code', 'SUP8');
        });
    }

    public function scopeStatusFeatured($query)
    {
        return $query->where('status_featured', true);
    }
    public function variants()
    {
        return $this->hasMany(ShopProductVariant::class, 'product_id');  // ✅ Chỉ định foreign key rõ ràng
    }
}

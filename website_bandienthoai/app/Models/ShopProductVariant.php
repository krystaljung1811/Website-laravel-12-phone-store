<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopProductVariant extends Model
{
    protected $table = 'shop_product_variants';

    protected $fillable = [
        'product_id', 'color', 'ram_gb', 'price_adjustment', 
        'promotion_price', 'final_price', 'quantity', 'sku'
    ];

    protected $casts = [
        'price_adjustment' => 'decimal:2',
        'promotion_price'  => 'decimal:2',
        'final_price'      => 'decimal:2',
        'quantity'         => 'integer',
    ];

    protected $appends = ['original_price', 'discount_percentage', 'is_on_sale'];

    public function product()
    {
        return $this->belongsTo(ShopProduct::class);
    }

    public function getIsOutOfStockAttribute()
    {
        return $this->quantity <= 0;
    }

    /**
     * QUAN TRỌNG: Accessor cho final_price.
     * Đây là giá trị sẽ được dùng để thêm vào giỏ hàng/thanh toán.
     * Nó phải luôn là GIÁ THẤP NHẤT (Giá bán thực tế).
     */
    public function getFinalPriceAttribute($value)
    {
        // Lấy giá khuyến mãi
        $promotion = isset($this->attributes['promotion_price']) ? (float) $this->attributes['promotion_price'] : null;
        
        // Lấy giá gốc từ DB
        $original = (float) $value;

        // Nếu có giá KM và giá KM < giá gốc => Trả về giá KM làm final_price
        if ($promotion !== null && $promotion > 0 && $promotion < $original) {
            return $promotion;
        }

        return $original;
    }

    /**
     * Accessor mới: Lấy GIÁ GỐC thực sự để hiển thị (Giá gạch ngang)
     * Lấy trực tiếp từ attribute 'final_price' trong DB (bỏ qua logic accessor ở trên)
     */
    public function getOriginalPriceAttribute()
    {
        return (float) ($this->attributes['final_price'] ?? 0);
    }

    /**
     * Kiểm tra xem biến thể này có đang giảm giá không
     */
    public function getIsOnSaleAttribute()
    {
        // So sánh: Nếu giá bán thực tế (final_price accessor) < Giá gốc (original_price)
        return $this->final_price < $this->original_price;
    }

    /**
     * Tính % giảm giá
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->original_price <= 0) return 0;
        if (!$this->is_on_sale) return 0;

        return round((($this->original_price - $this->final_price) / $this->original_price) * 100);
    }
}
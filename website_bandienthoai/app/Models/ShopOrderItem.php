<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopOrderItem extends Model
{
    protected $table = 'shop_order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id', // ✅ hỗ trợ sản phẩm có biến thể
        'quantity',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | QUAN HỆ
    |--------------------------------------------------------------------------
    */

    // 🔹 Liên kết đến sản phẩm gốc
    public function product()
    {
        return $this->belongsTo(ShopProduct::class, 'product_id');
    }

    // 🔹 Liên kết đến biến thể sản phẩm (nếu có)
    public function variant()
    {
        return $this->belongsTo(ShopProductVariant::class, 'variant_id');
    }

    // 🔹 Liên kết đến đơn hàng cha
    public function order()
    {
        return $this->belongsTo(ShopOrder::class, 'order_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    // 🔹 Hiển thị thông tin chi tiết biến thể nếu có
    public function getVariantInfoAttribute()
    {
        if ($this->variant) {
            $parts = [];
            if (!empty($this->variant->color)) {
                $parts[] = "Màu: {$this->variant->color}";
            }
            if (!empty($this->variant->ram_gb)) {
                $parts[] = "RAM: {$this->variant->ram_gb}GB";
            }
            if (!empty($this->variant->storage_gb)) {
                $parts[] = "ROM: {$this->variant->storage_gb}GB";
            }
            return '(' . implode(', ', $parts) . ')';
        }
        return '';
    }

    // 🔹 Tổng tiền từng dòng trong đơn hàng
    public function getTotalAttribute()
    {
        return $this->price * $this->quantity;
    }
}

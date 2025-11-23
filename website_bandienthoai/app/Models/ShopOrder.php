<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShopOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'order_code',
        'total_amount',
        'status',
        'shipping_address',
        'billing_address',
        'payment_method',
        'notes',
        'voucher_code', // ✅ Thêm mới
        'discount_amount', // ✅ Thêm mới
        'momo_trans_id',
        'vnpay_trans_id',
    ];
    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2', // ✅ Thêm mới
        'status' => 'string',
    ];

    // ✅ Helper: Kiểm tra nếu đã thanh toán (cho revenue)
    public function getIsPaidAttribute()
    {
        return in_array($this->status, ['paid', 'confirmed', 'shipped', 'delivered', 'completed']);
    }

    public function customer()
    {
        return $this->belongsTo(ShopCustomer::class);
    }

    public function items()
    {
        return $this->hasMany(ShopOrderItem::class, 'order_id');
    }
    // ✅ Helper mới: Tính tổng sau giảm giá (cho display)
    public function getFinalAmountAttribute()
    {
        return $this->total_amount - $this->discount_amount;
    }
}

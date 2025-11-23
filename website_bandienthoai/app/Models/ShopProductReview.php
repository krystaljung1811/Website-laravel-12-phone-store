<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopProductReview extends Model
{
    protected $fillable = ['product_id', 'customer_id', 'rating', 'comment'];

    public function product()
    {
        return $this->belongsTo(ShopProduct::class);
    }

    public function customer()
    {
        return $this->belongsTo(ShopCustomer::class);
    }
    public static function canReview($productId, $customerId)
    {
        $orderItems = ShopOrderItem::where('product_id', $productId)
            ->whereHas('order', function ($query) use ($customerId) {
                $query->where('customer_id', $customerId)->where('status', 'delivered');
            })->exists();

        return $orderItems;
    }
}

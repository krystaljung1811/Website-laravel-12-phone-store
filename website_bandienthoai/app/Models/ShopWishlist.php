<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopWishlist extends Model
{
    protected $fillable = ['user_id', 'product_id', 'variant_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(ShopProduct::class);
    }

    public function variant()
    {
        return $this->belongsTo(ShopProductVariant::class, 'variant_id');
    }
}

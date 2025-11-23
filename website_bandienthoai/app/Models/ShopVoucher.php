<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShopVoucher extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'voucher_code',
        'voucher_name',
        'description',
        'uses',
        'max_uses',
        'max_uses_user',
        'type',
        'discount_amount',
        'is_fixed',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'is_fixed' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSupplier extends Model
{
    protected $fillable = ['supplier_code', 'supplier_name', 'description', 'image'];

    public function products()
    {
        return $this->hasMany(ShopProduct::class, 'supplier_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopCategory extends Model
{
    protected $fillable = ['category_code', 'category_name', 'description', 'image'];

    public function products()
    {
        return $this->hasMany(ShopProduct::class, 'category_id');
    }
}

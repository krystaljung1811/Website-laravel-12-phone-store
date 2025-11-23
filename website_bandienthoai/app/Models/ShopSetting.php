<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopSetting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'description'];

    public static function get($key)
    {
        return self::where('key', $key)->first()?->value;
    }
}

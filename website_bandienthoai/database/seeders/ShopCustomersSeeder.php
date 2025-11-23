<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShopCustomer;

class ShopCustomersSeeder extends Seeder
{
    public function run()
    {
        $user = \App\Models\User::where('username', 'customer')->first();
        if ($user) {  // Đảm bảo user tồn tại
            ShopCustomer::create([
                'user_id' => $user->id,  // Đảm bảo set user_id
                'code' => '123456789',
                'phone' => '0123456789',
                'billing_address' => 'Hà Nội',
                'shipping_address' => 'Hà Nội',
                'city' => 'Hà Nội',
                'state' => 'Hà Nội',
                'postal_code' => '100000',
                'country' => 'Việt Nam',
                'status' => 1,
            ]);
        }
    }
}

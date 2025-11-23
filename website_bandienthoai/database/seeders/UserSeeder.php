<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),  // Đảm bảo Hash::make()
            'last_name' => 'Admin',
            'first_name' => 'Super',
            'email' => 'admin@example.com',
            'status' => 1,
        ]);
        $admin->assignRole('administrator');

        $customer = User::create([
            'username' => 'customer',
            'password' => Hash::make('password'),  // Đảm bảo Hash::make()
            'last_name' => 'User',
            'first_name' => 'Test',
            'email' => 'customer@example.com',
            'status' => 1,
        ]);

        $customer->assignRole('customer');

        $staff = User::create([
            'username' => 'staff',
            'password' => Hash::make('password'),
            'last_name' => 'Nhan',
            'first_name' => 'Vien',
            'email' => 'staff@example.com',
            'status' => 1,
        ]);
        $staff->assignRole('staff');
    }
}

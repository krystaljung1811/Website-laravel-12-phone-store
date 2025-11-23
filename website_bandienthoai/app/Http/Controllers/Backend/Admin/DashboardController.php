<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ShopProduct;
use App\Models\Role;
use App\Models\Permission;
use App\Models\ShopCategory;
use App\Models\ShopSupplier;
use App\Models\ShopVoucher;
use App\Models\ShopOrder;
use App\Models\ShopProductReview;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'products' => ShopProduct::count(),
            'categories' => ShopCategory::count(),
            'suppliers' => ShopSupplier::count(),
            'vouchers' => ShopVoucher::count(),
            'orders' => ShopOrder::count(),
            'reviews' => ShopProductReview::count(),
            'roles' => Role::count(),
            'permissions' => Permission::count(),
        ];

        $recentUsers = User::with('roles')->latest()->take(5)->get();
        $recentOrders = ShopOrder::with('customer')->latest()->take(5)->get();

        return view('backend.admin.dashboard', compact('stats', 'recentUsers', 'recentOrders'));
    }
}

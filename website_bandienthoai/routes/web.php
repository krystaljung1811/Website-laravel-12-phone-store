<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Frontend\NotificationController;
use App\Http\Controllers\Frontend\Payment\MomoPaymentController;
use App\Http\Controllers\Frontend\Payment\VnpayPaymentController;
use App\Http\Controllers\Frontend\NewsController as FrontendNewsController;
use App\Http\Controllers\Backend\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Backend\Admin\NewsUploadController;
use App\Http\Controllers\Backend\Admin\DashboardController;
use App\Http\Controllers\Backend\Admin\UserController;
use App\Http\Controllers\Backend\Admin\RoleController;
use App\Http\Controllers\Backend\Admin\PermissionController;
use App\Http\Controllers\Backend\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Backend\Admin\SupplierController;
use App\Http\Controllers\Backend\Admin\VoucherController;
use App\Http\Controllers\Backend\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Backend\Admin\ReviewController;
use App\Http\Controllers\Backend\Admin\ReportController;
use App\Http\Controllers\Backend\ProductController as BackendProductController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

// ===============================
// 🌐 FRONTEND ROUTES (GIỮ NGUYÊN)
// ===============================

Route::prefix('frontend')->name('frontend.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/search', SearchController::class)->name('search');

    Route::resource('products', ProductController::class)->only(['index', 'show']);

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::resource('categories', CategoryController::class);
    Route::resource('news', FrontendNewsController::class)->only(['index', 'show']);

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/apply-voucher', [CheckoutController::class, 'applyVoucher'])
        ->name('checkout.applyVoucher');

    // Auth required routes
    Route::middleware('auth')->group(function () {
        Route::post('/products/{product}/reviews', [ProductController::class, 'storeReview'])->name('products.reviews.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

        // Customer confirms delivery
        Route::patch('/orders/{order}/deliver', [OrderController::class, 'deliver'])->name('orders.deliver');

        // My Account
        Route::get('/my-account', [CustomerController::class, 'edit'])->name('my-account.edit');
        Route::patch('/my-account', [CustomerController::class, 'update'])->name('my-account.update');
        Route::post('/my-account/password', [CustomerController::class, 'updatePassword'])->name('my-account.password.update');

        // Wishlist
        Route::get('/wishlist', [\App\Http\Controllers\Frontend\WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/{product}', [\App\Http\Controllers\Frontend\WishlistController::class, 'store'])->name('wishlist.store');
        Route::delete('/wishlist/{wishlist}', [\App\Http\Controllers\Frontend\WishlistController::class, 'destroy'])->name('wishlist.destroy');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

        // Support page
        Route::get('/support', function () {
            return view('frontend.support.index');
        })->name('support');
    });
});

// ===============================
// 💳 FRONTEND PAYMENT ROUTES (GIỮ NGUYÊN)
// ===============================

// MoMo routes
Route::prefix('frontend/payment/momo')->name('frontend.payment.momo.')->group(function () {
    Route::get('process/{order}', [MomoPaymentController::class, 'processPayment'])->name('process');
    Route::post('ipn', [MomoPaymentController::class, 'ipnCallback'])->name('ipn');
    Route::get('return', [MomoPaymentController::class, 'returnCallback'])->name('return');
});

// VNPAY routes
Route::prefix('frontend/payment/vnpay')->name('frontend.payment.vnpay.')->group(function () {
    Route::get('process/{order}', [VnpayPaymentController::class, 'processPayment'])->name('process');
    Route::post('ipn', [VnpayPaymentController::class, 'ipnCallback'])->name('ipn');
    Route::get('return', [VnpayPaymentController::class, 'returnCallback'])->name('return');
});

// ===============================
// 🧭 DASHBOARD REDIRECT
// ===============================
Route::get('/dashboard', function () {
    /** @var User $user */
    $user = Auth::user();
    if ($user instanceof User && ($user->hasRole('administrator') || $user->hasRole('staff'))) {
        return redirect('/backend/admin');
    }
    return redirect('/frontend');
})->middleware('auth')->name('dashboard');

// ===============================
// ⚙️ BACKEND (ADMIN) ROUTES
// ===============================
Route::prefix('backend/admin')->middleware(['auth'])->name('backend.admin.')->group(function () {

    // Dashboard: Admin hoặc Staff
    Route::get('/', [DashboardController::class, 'index'])
        ->middleware('role_or_permission:administrator|backend-view')
        ->name('dashboard');

    // --- NHÓM 1: CHỈ ADMIN MỚI ĐƯỢC TRUY CẬP ---
    Route::middleware('role:administrator')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('vouchers', VoucherController::class);

        Route::resource('reviews', ReviewController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    });

    // --- NHÓM 2: QUẢN LÝ ĐƠN HÀNG (Admin HOẶC Staff) ---
    // ✅ SỬA LỖI TẠI ĐÂY: Dùng 'role_or_permission' thay vì 'can'
    // Logic: Cho phép nếu là 'administrator' HOẶC có permission 'orders-view'

    // a. Xem danh sách & chi tiết
    Route::middleware('role_or_permission:administrator|orders-view')->group(function () {
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    });

    // b. Xử lý đơn hàng (Xác nhận, Giao, Hoàn thành, Hủy)
    Route::middleware('role_or_permission:administrator|orders-edit')->group(function () {
        Route::put('orders/{order}/confirm', [AdminOrderController::class, 'confirm'])->name('orders.confirm');
        Route::put('orders/{order}/ship', [AdminOrderController::class, 'ship'])->name('orders.ship');
        Route::put('orders/{order}/complete', [AdminOrderController::class, 'complete'])->name('orders.complete');
        Route::put('orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
    });

    // c. Xóa đơn hàng
    Route::middleware('role_or_permission:administrator|orders-delete')->group(function () {
        Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
    });

    // --- NHÓM 3: CÁC MODULE KHÁC ---

    // Categories
    Route::resource('categories', AdminCategoryController::class)
        ->middleware('role_or_permission:administrator|categories-view');

    // News
    Route::resource('news', AdminNewsController::class)
        ->middleware('role_or_permission:administrator|news-view');

    Route::post('/news/upload', [NewsUploadController::class, 'upload'])
        ->middleware('role_or_permission:administrator|news-create')
        ->name('news.upload');
});

// ===============================
// 🛠 BACKEND PRODUCTS
// ===============================
Route::prefix('backend')->middleware(['auth'])->name('backend.')->group(function () {
    // Products: Admin hoặc Staff
    Route::resource('products', BackendProductController::class)
        ->middleware('role_or_permission:administrator|products-view');

    Route::delete('products/{product}/variants/{variant}', [BackendProductController::class, 'destroyVariant'])
        ->middleware('role_or_permission:administrator|products-delete')
        ->name('products.variants.destroy');
});

require __DIR__ . '/auth.php';

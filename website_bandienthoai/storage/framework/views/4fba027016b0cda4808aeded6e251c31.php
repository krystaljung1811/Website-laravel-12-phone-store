<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('frontend.home')); ?>">
            <i class="fas fa-mobile-alt me-2"></i>Samsung Shop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('frontend.home')); ?>">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('frontend.categories.index')); ?>">Danh mục</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('frontend.news.index')); ?>">Tin tức</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="productsMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Sản phẩm
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="productsMenu">
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.products.index')); ?>">Tất cả sản phẩm</a></li>
                        <?php $__currentLoopData = App\Models\ShopSupplier::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.products.index', ['supplier' => $supplier->id])); ?>"><?php echo e($supplier->supplier_name); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.products.index', ['price' => 'under_5m'])); ?>">Dưới 5 triệu</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.products.index', ['price' => '5m_to_10m'])); ?>">5 - 10 triệu</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.products.index', ['price' => 'above_10m'])); ?>">Trên 10 triệu</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.products.index', ['sort' => 'bestseller'])); ?>">Bán chạy nhất</a></li>
                    </ul>
                </li>
            </ul>

            <form class="d-flex me-3" method="GET" action="<?php echo e(route('frontend.search')); ?>">
                <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm sản phẩm..." value="<?php echo e(request('q')); ?>">
                <button class="btn btn-outline-light" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <ul class="navbar-nav">
                <?php if(auth()->guard()->check()): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-1"></i><?php echo e(Auth::user()->username ?? 'User'); ?>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenu">
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.my-account.edit')); ?>"><i class="fas fa-cog me-2"></i>My Account</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.orders.index')); ?>"><i class="fas fa-shopping-bag me-2"></i>Track Orders</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.wishlist.index')); ?>"><i class="fas fa-heart me-2"></i>Wishlist</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.notifications.index')); ?>"><i class="fas fa-bell me-2"></i>Notifications</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?php echo e(route('frontend.support')); ?>"><i class="fas fa-headset me-2"></i>Support</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                <?php echo csrf_field(); ?>
                            </form>
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('frontend.cart.index')); ?>">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge bg-danger">
                            <?php
                            $cart = session('cart', []);
                            $totalQuantity = array_sum(array_map(fn($item) => $item['quantity'], $cart));
                            ?>
                            <?php echo e($totalQuantity ?: 0); ?>

                        </span>
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('login')); ?>">Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('register')); ?>">Đăng ký</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/layouts/partials/header.blade.php ENDPATH**/ ?>
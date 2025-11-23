

<?php $__env->startSection('title', 'Trang Chủ - Samsung Shop'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* --- GLOBAL PRODUCT CARD --- */
    .product-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        background: #fff;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        border-color: #0056D6;
    }

    .card-img-top {
        height: 220px;
        object-fit: contain;
        padding: 20px;
        transition: transform 0.5s ease;
    }

    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }

    /* --- HERO BANNER --- */
    .hero-section {
        background: linear-gradient(120deg, #051937, #004d7a, #008793, #00bf72);
        background-size: 200% 200%;
        animation: gradientBG 15s ease infinite;
        color: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
        margin-bottom: 60px;
        border-radius: 0 0 50px 50px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .hero-content {
        z-index: 2;
        position: relative;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .hero-desc {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 30px;
        max-width: 500px;
    }

    .hero-price {
        font-size: 1.8rem;
        font-weight: bold;
        color: #ffd700;
        margin-bottom: 25px;
    }

    .btn-hero {
        padding: 12px 35px;
        font-size: 1.1rem;
        border-radius: 50px;
        background: white;
        color: #0056D6;
        font-weight: bold;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-hero:hover {
        background: #ffd700;
        color: #000;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .hero-image-container {
        position: relative;
        height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-img {
        max-height: 100%;
        max-width: 100%;
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    .carousel-indicators [data-bs-target] {
        background-color: #fff;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin: 0 5px;
        opacity: 0.5;
    }

    .carousel-indicators .active {
        opacity: 1;
        transform: scale(1.2);
    }

    /* --- CATEGORIES --- */
    .category-card {
        transition: transform 0.3s ease;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
    }

    /* Badge Overlay */
    .badge-overlay {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid p-0">
    <div id="heroCarousel" class="carousel slide hero-section" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php $__currentLoopData = $featuredProducts->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $featured): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo e($key); ?>" class="<?php echo e($key == 0 ? 'active' : ''); ?>" aria-label="Slide <?php echo e($key + 1); ?>"></button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="carousel-inner container">
            <?php $__empty_1 = true; $__currentLoopData = $featuredProducts->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $featured): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="carousel-item <?php echo e($key == 0 ? 'active' : ''); ?>">
                <div class="row align-items-center">
                    <div class="col-lg-6 hero-content text-center text-lg-start">
                        <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill text-uppercase fw-bold">Sản Phẩm Nổi Bật</span>
                        <h1 class="hero-title"><?php echo e(Str::limit($featured->product_name, 40)); ?></h1>
                        <p class="hero-desc d-none d-md-block"><?php echo e(Str::limit($featured->short_description, 120)); ?></p>

                        <?php
                        $bannerPrice = $featured->price;
                        if($featured->variants->count() > 0) {
                        $bannerPrice = $featured->variants->min('final_price');
                        } elseif ($featured->promotion_price) {
                        $bannerPrice = $featured->promotion_price;
                        }
                        ?>

                        <div class="hero-price">Giá chỉ từ: <?php echo e(number_format($bannerPrice, 0, ',', '.')); ?>₫</div>

                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                            <a href="<?php echo e(route('frontend.products.show', $featured)); ?>" class="btn btn-hero"><i class="fas fa-shopping-bag me-2"></i>Mua Ngay</a>
                            <a href="<?php echo e(route('frontend.products.show', $featured)); ?>" class="btn btn-outline-light rounded-pill px-4 py-2 d-flex align-items-center fw-bold">Xem Chi Tiết</a>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-5 mt-lg-0">
                        <div class="hero-image-container">
                            <img src="<?php echo e($featured->image ? Storage::url($featured->image) : asset('images/default-product.jpg')); ?>" class="hero-img" alt="<?php echo e($featured->product_name); ?>">
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="carousel-item active">
                <div class="text-center">
                    <h1 class="hero-title">Chào Mừng Đến Với Samsung Shop</h1>
                    <p class="hero-desc mx-auto">Nơi cung cấp các sản phẩm công nghệ đỉnh cao chính hãng.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
    </div>
</div>

<div class="container">
    <?php if($categories->isNotEmpty()): ?>
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0 border-start border-4 border-primary ps-3">Danh Mục Sản Phẩm</h2>
            <a href="<?php echo e(route('frontend.products.index')); ?>" class="text-decoration-none fw-bold">Xem tất cả <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <a href="<?php echo e(route('frontend.categories.show', $category)); ?>" class="text-decoration-none">
                    <div class="card category-card h-100 text-center p-3">
                        <div class="mx-auto mb-3" style="width: 80px; height: 80px;">
                            <img src="<?php echo e($category->image ? Storage::url($category->image) : asset('images/default-product.jpg')); ?>" class="w-100 h-100 rounded-circle object-fit-cover shadow-sm" alt="<?php echo e($category->category_name); ?>">
                        </div>
                        <h6 class="fw-bold text-dark"><?php echo e($category->category_name); ?></h6>
                        <p class="text-muted small mb-0"><?php echo e(Str::limit($category->description, 30)); ?></p>
                    </div>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="mb-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">Sản Phẩm Bán Chạy</h2>
            <p class="text-muted">Những sản phẩm được yêu thích nhất tại cửa hàng</p>
            <div style="width: 60px; height: 4px; background: #0056D6; margin: 10px auto;"></div>
        </div>

        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 border-0 shadow-sm position-relative">

                    
                    <?php
                    $hasVariants = $product->variants->count() > 0;
                    $minPrice = 0; $maxPrice = 0; $isSale = false; $discountPercent = 0; $oldPrice = 0;

                    if ($hasVariants) {
                    $minPrice = $product->variants->min('final_price');
                    $maxPrice = $product->variants->max('final_price');
                    $minVariant = $product->variants->sortBy('final_price')->first();
                    if ($minVariant) {
                    $isSale = $minVariant->is_on_sale;
                    $oldPrice = $minVariant->original_price;
                    $discountPercent = $minVariant->discount_percentage;
                    }
                    } else {
                    $minPrice = $product->promotion_price ?? $product->price;
                    $oldPrice = $product->price;
                    $isSale = ($product->promotion_price && $product->promotion_price < $product->price);
                        if($isSale && $product->price > 0) {
                        $discountPercent = round((1 - $product->promotion_price / $product->price) * 100);
                        }
                        }

                        // --- LOGIC ĐÁNH GIÁ (RATING) ---
                        $reviewCount = $product->reviews->count();
                        $avgRating = $product->reviews->avg('rating');
                        ?>

                        <div class="badge-overlay">
                            <?php if($product->status_featured): ?>
                            <span class="badge bg-warning text-dark shadow-sm"><i class="fas fa-fire me-1"></i>Hot</span>
                            <?php endif; ?>
                            <?php if($isSale): ?>
                            <span class="badge bg-danger shadow-sm">Giảm <?php echo e($discountPercent); ?>%</span>
                            <?php endif; ?>
                        </div>

                        <div class="position-relative text-center bg-light rounded-top overflow-hidden">
                            <a href="<?php echo e(route('frontend.products.show', $product)); ?>">
                                <img src="<?php echo e($product->image ? Storage::url($product->image) : asset('images/default-product.jpg')); ?>" class="card-img-top" alt="<?php echo e($product->product_name); ?>">
                            </a>
                            <?php if($product->isOutOfStock): ?>
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                                <span class="badge bg-secondary fs-6 px-3 py-2">Hết Hàng</span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small text-uppercase ls-1"><?php echo e($product->supplier->supplier_name ?? 'SAMSUNG'); ?></span>

                                
                                <?php if($reviewCount > 0): ?>
                                <span class="small text-warning fw-bold">
                                    <i class="fas fa-star"></i> <?php echo e(number_format($avgRating, 1)); ?>

                                    <span class="text-muted fw-normal">(<?php echo e($reviewCount); ?>)</span>
                                </span>
                                <?php else: ?>
                                <span class="small text-muted fst-italic" style="font-size: 0.75rem;">Chưa có đánh giá</span>
                                <?php endif; ?>
                            </div>

                            <h5 class="card-title mb-2">
                                <a href="<?php echo e(route('frontend.products.show', $product)); ?>" class="text-decoration-none text-dark fw-bold stretched-link">
                                    <?php echo e(Str::limit($product->product_name, 40)); ?>

                                </a>
                            </h5>

                            <p class="small text-muted mb-3"><i class="fas fa-check-circle text-success me-1"></i>Đã bán: <?php echo e(number_format($product->total_sold)); ?></p>

                            <div class="mt-auto">
                                <?php if($hasVariants): ?>
                                <?php if($minPrice == $maxPrice): ?>
                                <?php if($isSale): ?>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="text-danger fw-bold fs-5"><?php echo e(number_format($minPrice, 0, ',', '.')); ?>₫</span>
                                    <small class="text-decoration-line-through text-muted"><?php echo e(number_format($oldPrice, 0, ',', '.')); ?>₫</small>
                                </div>
                                <?php else: ?>
                                <span class="text-primary fw-bold fs-5"><?php echo e(number_format($minPrice, 0, ',', '.')); ?>₫</span>
                                <?php endif; ?>
                                <?php else: ?>
                                <div class="d-flex flex-column">
                                    <span class="text-primary fw-bold fs-6">
                                        <?php echo e(number_format($minPrice, 0, ',', '.')); ?> - <?php echo e(number_format($maxPrice, 0, ',', '.')); ?>₫
                                    </span>
                                </div>
                                <?php endif; ?>
                                <?php else: ?>
                                <?php if($isSale): ?>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="text-danger fw-bold fs-5"><?php echo e(number_format($minPrice, 0, ',', '.')); ?>₫</span>
                                    <small class="text-decoration-line-through text-muted"><?php echo e(number_format($oldPrice, 0, ',', '.')); ?>₫</small>
                                </div>
                                <?php else: ?>
                                <span class="text-primary fw-bold fs-5"><?php echo e(number_format($minPrice, 0, ',', '.')); ?>₫</span>
                                <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid mt-3" style="position: relative; z-index: 2;">
                                <?php if(!$product->isOutOfStock): ?>
                                <a href="<?php echo e(route('frontend.products.show', $product)); ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                                    Xem Chi Tiết <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                                <?php else: ?>
                                <button class="btn btn-light btn-sm rounded-pill text-muted" disabled>Hết Hàng</button>
                                <?php endif; ?>
                            </div>
                        </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-light shadow-sm d-inline-block px-5">
                    <i class="fas fa-box-open fa-3x mb-3 text-muted d-block"></i>
                    <span class="text-muted">Hiện tại chưa có sản phẩm nổi bật nào.</span>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/home.blade.php ENDPATH**/ ?>
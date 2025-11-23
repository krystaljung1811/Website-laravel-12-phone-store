

<?php $__env->startSection('title', $category->category_name . ' - Samsung Shop'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* --- ĐỒNG BỘ STYLE TỪ INDEX --- */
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

    .badge-overlay {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="row mb-4 align-items-center">
    <div class="col-12">
        <h2 class="fw-bold mb-2 border-start border-4 border-primary ps-3 text-uppercase">
            <?php echo e($category->category_name); ?>

        </h2>
        <?php if($category->description): ?>
        <p class="text-muted ps-3 mb-0"><?php echo e($category->description); ?></p>
        <?php endif; ?>

        
        <p class="text-muted small ps-3 mt-1">
            Hiển thị <?php echo e($products->firstItem() ?? 0); ?> - <?php echo e($products->lastItem() ?? 0); ?>

            trên tổng số <?php echo e($products->total()); ?> sản phẩm.
        </p>
    </div>
</div>


<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card product-card h-100 border-0 shadow-sm position-relative">

            
            <?php
            $hasVariants = $product->variants->count() > 0;
            $minPrice = 0; $maxPrice = 0;
            $isSale = false; $discountPercent = 0; $oldPrice = 0;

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
                        <img src="<?php echo e($product->image ? Storage::url($product->image) : asset('images/default-product.jpg')); ?>"
                            class="card-img-top"
                            alt="<?php echo e($product->product_name); ?>">
                    </a>

                    <?php if($product->isOutOfStock): ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                        <span class="badge bg-secondary fs-6 px-3 py-2">Hết Hàng</span>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="card-body d-flex flex-column p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small text-uppercase ls-1"><?php echo e($product->supplier->supplier_name ?? 'N/A'); ?></span>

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

                    <p class="small text-muted mb-3"><i class="fas fa-check-circle text-success me-1"></i>Đã bán: <?php echo e(number_format($product->total_sold ?? 0)); ?></p>

                    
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
            <h5 class="text-muted">Danh mục này chưa có sản phẩm!</h5>
            <p class="text-muted mb-3">Vui lòng quay lại sau.</p>
            <a href="<?php echo e(route('frontend.products.index')); ?>" class="btn btn-primary btn-sm rounded-pill px-4">Xem tất cả sản phẩm</a>
        </div>
    </div>
    <?php endif; ?>
</div>


<?php if($products->total() > 0): ?>
<div class="row mt-5 pt-4 border-top align-items-center">
    <div class="col-md-6 text-muted small text-center text-md-start mb-2 mb-md-0">
        Đang hiển thị <b><?php echo e($products->firstItem() ?? 0); ?></b> đến <b><?php echo e($products->lastItem() ?? 0); ?></b> trong tổng số <b><?php echo e($products->total()); ?></b> sản phẩm.
    </div>
    <div class="col-md-6 d-flex justify-content-center justify-content-md-end">
        <?php echo e($products->links('pagination::bootstrap-5')); ?>

    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>@extends('layouts.master')

<?php $__env->startSection('title', $category->category_name . ' - Samsung Shop'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* --- ĐỒNG BỘ STYLE TỪ INDEX --- */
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

    .badge-overlay {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="row mb-4 align-items-center">
    <div class="col-12">
        <h2 class="fw-bold mb-2 border-start border-4 border-primary ps-3 text-uppercase">
            <?php echo e($category->category_name); ?>

        </h2>
        <?php if($category->description): ?>
        <p class="text-muted ps-3 mb-0"><?php echo e($category->description); ?></p>
        <?php endif; ?>

        
        <p class="text-muted small ps-3 mt-1">
            Hiển thị <?php echo e($products->firstItem() ?? 0); ?> - <?php echo e($products->lastItem() ?? 0); ?>

            trên tổng số <?php echo e($products->total()); ?> sản phẩm.
        </p>
    </div>
</div>


<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-6 col-md-4 col-lg-3">
        <div class="card product-card h-100 border-0 shadow-sm position-relative">

            
            <?php
            $hasVariants = $product->variants->count() > 0;
            $minPrice = 0; $maxPrice = 0;
            $isSale = false; $discountPercent = 0; $oldPrice = 0;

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
                        <img src="<?php echo e($product->image ? Storage::url($product->image) : asset('images/default-product.jpg')); ?>"
                            class="card-img-top"
                            alt="<?php echo e($product->product_name); ?>">
                    </a>

                    <?php if($product->isOutOfStock): ?>
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                        <span class="badge bg-secondary fs-6 px-3 py-2">Hết Hàng</span>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="card-body d-flex flex-column p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small text-uppercase ls-1"><?php echo e($product->supplier->supplier_name ?? 'N/A'); ?></span>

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

                    <p class="small text-muted mb-3"><i class="fas fa-check-circle text-success me-1"></i>Đã bán: <?php echo e(number_format($product->total_sold ?? 0)); ?></p>

                    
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
            <h5 class="text-muted">Danh mục này chưa có sản phẩm!</h5>
            <p class="text-muted mb-3">Vui lòng quay lại sau.</p>
            <a href="<?php echo e(route('frontend.products.index')); ?>" class="btn btn-primary btn-sm rounded-pill px-4">Xem tất cả sản phẩm</a>
        </div>
    </div>
    <?php endif; ?>
</div>


<?php if($products->total() > 0): ?>
<div class="row mt-5 pt-4 border-top align-items-center">
    <div class="col-md-6 text-muted small text-center text-md-start mb-2 mb-md-0">
        Đang hiển thị <b><?php echo e($products->firstItem() ?? 0); ?></b> đến <b><?php echo e($products->lastItem() ?? 0); ?></b> trong tổng số <b><?php echo e($products->total()); ?></b> sản phẩm.
    </div>
    <div class="col-md-6 d-flex justify-content-center justify-content-md-end">
        <?php echo e($products->links('pagination::bootstrap-5')); ?>

    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/categories/show.blade.php ENDPATH**/ ?>
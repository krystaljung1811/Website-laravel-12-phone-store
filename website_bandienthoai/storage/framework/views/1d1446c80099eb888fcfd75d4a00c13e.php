

<?php $__env->startSection('title', 'Tìm Kiếm: ' . $query . ' - Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-3">Kết Quả Tìm Kiếm Cho: "<strong class="text-primary"><?php echo e($query); ?></strong>"</h1>
        <p class="text-muted">Tìm thấy <?php echo e($products->total()); ?> sản phẩm.</p>
    </div>
</div>
<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <!-- Reuse card from products index -->
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="<?php echo e(Storage::url($product->image)); ?>" class="card-img-top" alt="<?php echo e($product->product_name); ?>" style="height: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo e(Str::limit($product->product_name, 50)); ?></h5>
                <p class="card-text flex-grow-1 text-muted"><?php echo e(Str::limit($product->short_description, 100)); ?></p>
                <div class="mb-2">
                    <?php if($product->promotion_price): ?>
                    <p class="text-danger fw-bold mb-0 fs-5"><?php echo e(number_format($product->promotion_price, 0, ',', '.')); ?> VNĐ</p>
                    <small class="text-muted text-decoration-line-through"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</small>
                    <?php else: ?>
                    <p class="text-primary fw-bold mb-0 fs-5"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</p>
                    <?php endif; ?>
                </div>
                <div class="mt-auto d-flex gap-2">
                    <a href="<?php echo e(route('frontend.products.show', $product)); ?>" class="btn btn-primary btn-sm flex-fill">Xem Chi Tiết</a>
                    <form action="<?php echo e(route('frontend.cart.store', ['product' => $product->id])); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12 text-center">
        <div class="alert alert-warning">
            <i class="fas fa-search me-2"></i>Không tìm thấy sản phẩm nào phù hợp với "<?php echo e($query); ?>". <a href="<?php echo e(route('frontend.home')); ?>" class="alert-link">Quay về trang chủ</a> hoặc thử từ khóa khác.
        </div>
    </div>
    <?php endif; ?>
</div>
<?php if($products->hasPages()): ?>
<div class="d-flex justify-content-center mt-4">
    <?php echo e($products->appends(['q' => $query])->links()); ?>

</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/search.blade.php ENDPATH**/ ?>
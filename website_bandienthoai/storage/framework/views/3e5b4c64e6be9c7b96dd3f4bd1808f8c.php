

<?php $__env->startSection('title', 'Giỏ Hàng'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Giỏ Hàng Của Bạn (<?php echo e(count($cart)); ?> sản phẩm)</h1>
        <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if(empty($cart)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Giỏ hàng của bạn đang trống. <a href="<?php echo e(route('frontend.home')); ?>">Tiếp tục mua sắm</a> để thêm sản phẩm!
        </div>
        <?php else: ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Hình Ảnh</th>
                        <th>Sản Phẩm</th>
                        <th>Giá</th>
                        <th>Số Lượng</th>
                        <th>Tổng</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <img src="<?php echo e(Storage::url($item['image'])); ?>" width="60" height="60" class="img-thumbnail rounded" alt="<?php echo e($item['name']); ?>">
                        </td>
                        <td>
                            <h6 class="mb-1"><?php echo e($item['name']); ?></h6>
                            <small class="text-muted">Mã: <?php echo e($id); ?></small>
                        </td>
                        <td>
                            <strong class="text-primary"><?php echo e(number_format($item['price'], 0, ',', '.')); ?> VNĐ</strong>
                        </td>
                        <td>
                            <?php if(!empty($id) && $id !== null): ?>
                            <form action="<?php echo e(route('frontend.cart.update', ['cart' => $id])); ?>" method="POST" class="d-inline"> <!-- match {cart} param from resource route -->
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="input-group input-group-sm" style="width: 120px;">
                                    <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">Cập Nhật</button>
                                </div>
                            </form>
                            <?php else: ?>
                            <span class="text-muted">Không xác định mã sản phẩm</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="text-success"><?php echo e(number_format($item['price'] * $item['quantity'], 0, ',', '.')); ?> VNĐ</strong>
                        </td>
                        <td>
                            <?php if(!empty($id) && $id !== null): ?>
                            <form action="<?php echo e(route('frontend.cart.destroy', ['cart' => $id])); ?>" method="POST" class="d-inline swal-delete"> <!-- match {cart} param from resource route -->
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                            <?php else: ?>
                            <span class="text-muted">Không xác định mã sản phẩm</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="4" class="text-end">Tổng Tiền (<?php echo e(count($cart)); ?> loại sản phẩm):</th>
                        <th colspan="2"><strong class="text-success fs-5"><?php echo e(number_format($total, 0, ',', '.')); ?> VNĐ</strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="<?php echo e(route('frontend.home')); ?>" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Tiếp Tục Mua Sắm
            </a>
            <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('frontend.checkout')); ?>" class="btn btn-success btn-lg">
                <i class="fas fa-credit-card me-2"></i>Tiến Hành Thanh Toán (<?php echo e(number_format($total, 0, ',', '.')); ?> VNĐ)
            </a>

            <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-warning btn-lg">
                <i class="fas fa-sign-in-alt me-2"></i>Đăng Nhập Để Thanh Toán
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/cart/index.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Thông Báo - Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-bell me-2 text-warning"></i>Thông Báo</h1>
        <?php if(Auth::check() && Auth::user()->notifications()->where('is_read', false)->count() > 0): ?>
        <a href="<?php echo e(route('frontend.notifications.mark-all-read')); ?>" class="btn btn-primary">Đánh Dấu Tất Cả Đã Đọc</a>
        <?php endif; ?>
    </div>
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if($notifications->isEmpty()): ?>
    <div class="text-center py-5">
        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Không có thông báo mới</h5>
        <p class="text-muted">Bạn sẽ nhận thông báo khi có cập nhật đơn hàng hoặc khuyến mãi.</p>
    </div>
    <?php else: ?>
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('frontend.notifications.mark-read', $notification)); ?>" class="list-group-item list-group-item-action <?php echo e($notification->is_read ? 'list-group-item-secondary' : 'list-group-item-primary'); ?>">
            <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1"><?php echo e($notification->title); ?></h6>
                <small class="text-muted"><?php echo e($notification->created_at->format('d/m/Y H:i')); ?></small>
            </div>
            <p class="mb-1"><?php echo e($notification->message); ?></p>
            <small class="text-muted">Loại: <?php echo e(ucfirst($notification->type)); ?></small>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="list-group-item text-center text-muted py-5">
            <i class="fas fa-bell-slash fa-2x mb-2"></i>
            <p>Không có thông báo</p>
        </div>
        <?php endif; ?>
    </div>
    <?php if($notifications->hasPages()): ?>
    <div class="d-flex justify-content-center mt-4">
        <?php echo e($notifications->links()); ?>

    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/notifications/index.blade.php ENDPATH**/ ?>
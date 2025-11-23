

<?php $__env->startSection('title', 'Hỗ Trợ - Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h1 class="mb-4"><i class="fas fa-headset me-2 text-info"></i>Hỗ Trợ Khách Hàng</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                    <h5>Email Hỗ Trợ</h5>
                    <p class="text-muted">Gửi câu hỏi đến info@samsungshop.vn</p>
                    <a href="mailto:info@samsungshop.vn" class="btn btn-primary">Gửi Email</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <i class="fas fa-phone fa-3x text-success mb-3"></i>
                    <h5>Hotline</h5>
                    <p class="text-muted">Gọi 0123 456 789 (8h-22h)</p>
                    <a href="tel:0123456789" class="btn btn-success">Gọi Ngay</a>
                </div>
            </div>
        </div>
    </div>
    <div class="alert alert-info">
        <i class="fas fa-question-circle me-2"></i>Câu hỏi thường gặp sẽ được thêm sau.
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/support/index.blade.php ENDPATH**/ ?>
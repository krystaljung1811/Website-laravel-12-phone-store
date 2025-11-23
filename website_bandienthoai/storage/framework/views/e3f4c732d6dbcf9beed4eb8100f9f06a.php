

<?php $__env->startSection('title', 'Xem Đánh Giá ID: ' . $review->id); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Đánh Giá ID: <?php echo e($review->id); ?></h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
            <p><strong>Sản Phẩm:</strong> <?php echo e($review->product->product_name); ?></p>
            <p><strong>Khách Hàng:</strong> <?php echo e($review->customer->user->first_name); ?> <?php echo e($review->customer->user->last_name); ?></p>
            <p><strong>Điểm:</strong> <span class="px-2 py-1 text-xs rounded-full bg-yellow-600 text-white"><?php echo e($review->rating); ?> Sao</span></p>
            <p><strong>Ngày:</strong> <?php echo e($review->created_at->format('d/m/Y H:i')); ?></p>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Bình Luận</h5>
            <p class="text-gray-300"><?php echo e($review->comment); ?></p>
        </div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="<?php echo e(route('backend.admin.reviews.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <form action="<?php echo e(route('backend.admin.reviews.destroy', $review)); ?>" method="POST" class="d-inline swal-delete">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Xóa</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/reviews/show.blade.php ENDPATH**/ ?>
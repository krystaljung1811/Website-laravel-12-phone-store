

<?php $__env->startSection('title', 'Xem Permission: ' . $permission->name); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Permission: <?php echo e($permission->name); ?></h1>
    <div class="bg-gray-700 p-4 rounded">
        <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
        <p><strong>ID:</strong> <?php echo e($permission->id); ?></p>
        <p><strong>Name:</strong> <?php echo e($permission->name); ?></p>
        <p><strong>Guard Name:</strong> <?php echo e($permission->guard_name); ?></p>
        <p><strong>Created At:</strong> <?php echo e($permission->created_at->format('d/m/Y H:i')); ?></p>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="<?php echo e(route('backend.admin.permissions.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="<?php echo e(route('backend.admin.permissions.edit', $permission)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/permissions/show.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Xem Role: ' . $role->name); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Role: <?php echo e($role->name); ?></h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin Cơ Bản</h5>
            <p><strong>ID:</strong> <?php echo e($role->id); ?></p>
            <p><strong>Tên:</strong> <?php echo e($role->name); ?></p>
            <p><strong>Guard Name:</strong> <?php echo e($role->guard_name); ?></p>
            <p><strong>Created At:</strong> <?php echo e($role->created_at->format('d/m/Y H:i')); ?></p>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Permissions</h5>
            <?php $__empty_1 = true; $__currentLoopData = $role->permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-600 text-white mr-1 mb-1"><?php echo e($permission->name); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400">Không có permission nào.</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="<?php echo e(route('backend.admin.roles.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="<?php echo e(route('backend.admin.roles.edit', $role)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/roles/show.blade.php ENDPATH**/ ?>
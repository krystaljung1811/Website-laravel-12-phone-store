

<?php $__env->startSection('title', 'Xem User: ' . $user->username); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết User: <?php echo e($user->username); ?></h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin Cơ Bản</h5>
            <p><strong>ID:</strong> <?php echo e($user->id); ?></p>
            <p><strong>Username:</strong> <?php echo e($user->username); ?></p>
            <p><strong>Email:</strong> <?php echo e($user->email); ?></p>
            <p><strong>First Name:</strong> <?php echo e($user->first_name); ?></p>
            <p><strong>Last Name:</strong> <?php echo e($user->last_name); ?></p>
            <p><strong>Status:</strong> <span class="px-2 py-1 text-xs rounded-full <?php echo e($user->status ? 'bg-green-600 text-white' : 'bg-red-600 text-white'); ?>"><?php echo e($user->status ? 'Active' : 'Inactive'); ?></span></p>
            <p><strong>Created At:</strong> <?php echo e($user->created_at->format('d/m/Y H:i')); ?></p>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Roles</h5>
            <?php $__empty_1 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-600 text-white mr-1 mb-1"><?php echo e($role->name); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400">Không có role nào.</p>
            <?php endif; ?>
        </div>
        <?php if($user->customer): ?>
        <div class="md:col-span-2 bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin Khách Hàng</h5>
            <p><strong>Code:</strong> <?php echo e($user->customer->code); ?></p>
            <p><strong>Phone:</strong> <?php echo e($user->customer->phone); ?></p>
            <p><strong>Company:</strong> <?php echo e($user->customer->company ?? 'N/A'); ?></p>
            <p><strong>Billing Address:</strong> <?php echo e($user->customer->billing_address ?? 'N/A'); ?></p>
            <p><strong>Shipping Address:</strong> <?php echo e($user->customer->shipping_address ?? 'N/A'); ?></p>
        </div>
        <?php endif; ?>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="<?php echo e(route('backend.admin.users.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="<?php echo e(route('backend.admin.users.edit', $user)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/users/show.blade.php ENDPATH**/ ?>
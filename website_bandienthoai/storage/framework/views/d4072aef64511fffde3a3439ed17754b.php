

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-500">
                <i class="fas fa-users text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Tổng Users</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['users']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-500">
                <i class="fas fa-box text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Sản Phẩm</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['products']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-500">
                <i class="fas fa-tags text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Danh Mục</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['categories']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-500">
                <i class="fas fa-truck text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Nhà Cung Cấp</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['suppliers']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-indigo-500">
                <i class="fas fa-ticket-alt text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Vouchers</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['vouchers']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-500">
                <i class="fas fa-shopping-bag text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Đơn Hàng</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['orders']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-orange-500">
                <i class="fas fa-star text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Đánh Giá</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['reviews']); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gray-800 p-6 rounded-lg shadow">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-teal-500">
                <i class="fas fa-user-tag text-white text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-300">Roles</p>
                <p class="text-2xl font-bold text-white"><?php echo e($stats['roles']); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-white mb-4">Users Gần Đây</h3>
        <ul class="space-y-2">
            <?php $__empty_1 = true; $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <li class="flex justify-between items-center p-2 bg-gray-700 rounded text-gray-300">
                <span><?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></span>
                <span class="text-sm"><?php echo e($user->created_at->format('d/m/Y')); ?></span>
            </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <li class="text-gray-400">Chưa có user mới.</li>
            <?php endif; ?>
        </ul>
    </div>
    <div class="bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-white mb-4">Đơn Hàng Gần Đây</h3>
        <ul class="space-y-2">
            <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <li class="flex justify-between items-center p-2 bg-gray-700 rounded text-gray-300">
                <span>#<?php echo e($order->order_code); ?></span>
                <span class="text-sm text-green-400"><?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> VNĐ</span>
            </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <li class="text-gray-400">Chưa có đơn hàng mới.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/dashboard.blade.php ENDPATH**/ ?>
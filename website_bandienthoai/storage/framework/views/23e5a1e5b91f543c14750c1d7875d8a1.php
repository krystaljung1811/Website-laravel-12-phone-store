

<?php $__env->startSection('title', 'Quản Lý Roles'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Roles</h1>
        <a href="<?php echo e(route('backend.admin.roles.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Role</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tên Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Permissions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($role->id); ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-white"><?php echo e($role->name); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php if($role->name === 'administrator'): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-600 text-white">
                            Full Access (<?php echo e($role->permissions->count()); ?> quyền)
                        </span>
                        <?php else: ?>
                        <?php $permCount = $role->permissions->count(); $showPerms = $role->permissions->take(3); ?>
                        <?php $__empty_2 = true; $__currentLoopData = $showPerms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-600 text-white mr-1">
                            <?php echo e($permission->name); ?>

                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                        <span class="text-gray-400">No permissions</span>
                        <?php endif; ?>
                        <?php if($permCount > 3): ?>
                        <span class="text-gray-400 text-xs">... (<?php echo e($permCount); ?> quyền)</span>
                        <?php elseif($permCount > 0): ?>
                        <span class="text-gray-400 text-xs">(<?php echo e($permCount); ?> quyền)</span>
                        <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="<?php echo e(route('backend.admin.roles.show', $role)); ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">Xem</a>
                        <a href="<?php echo e(route('backend.admin.roles.edit', $role)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Sửa</a>
                        <form action="<?php echo e(route('backend.admin.roles.destroy', $role)); ?>" method="POST" class="d-inline swal-delete">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-400">Chưa có role nào.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        <?php echo e($roles->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/roles/index.blade.php ENDPATH**/ ?>
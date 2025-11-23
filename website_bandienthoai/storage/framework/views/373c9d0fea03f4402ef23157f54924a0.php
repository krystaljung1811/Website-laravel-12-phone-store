

<?php $__env->startSection('title', 'Quản Lý Permissions'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Permissions</h1>
        <a href="<?php echo e(route('backend.admin.permissions.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Permission</a>
    </div>

    
    <div class="mb-6">
        <form method="GET" action="<?php echo e(route('backend.admin.permissions.index')); ?>" class="flex space-x-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Tìm theo tên hoặc guard_name..." class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tìm</button>
            <?php if(request('search')): ?>
            <a href="<?php echo e(route('backend.admin.permissions.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Xóa</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase w-12">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase flex-1 min-w-0">Tên</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase w-24">Guard Name</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-300 uppercase w-48">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-base text-white w-12"><?php echo e($permission->id); ?></td>
                    <td class="px-6 py-4 text-base font-medium text-white truncate" title="<?php echo e($permission->name); ?>"><?php echo e($permission->name); ?></td>
                    <td class="px-6 py-4 text-base text-gray-300 w-24"><?php echo e($permission->guard_name); ?></td>
                    <td class="px-6 py-4 text-base w-48">
                        <div class="flex flex-wrap gap-1 justify-start">
                            <a href="<?php echo e(route('backend.admin.permissions.show', $permission)); ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-sm whitespace-nowrap">Xem</a>
                            <a href="<?php echo e(route('backend.admin.permissions.edit', $permission)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-sm whitespace-nowrap">Sửa</a>
                            <form action="<?php echo e(route('backend.admin.permissions.destroy', $permission)); ?>" method="POST" class="inline-block">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-sm whitespace-nowrap swal-delete">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-400">Chưa có permission nào<?php echo e(request('search') ? ' phù hợp với tìm kiếm' : ''); ?>.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($permissions->hasPages()): ?>
    <div class="mt-4 flex justify-between items-center text-sm text-gray-300">
        <span>Hiển thị <?php echo e($permissions->firstItem()); ?> - <?php echo e($permissions->lastItem()); ?> của <?php echo e($permissions->total()); ?> kết quả</span>
        <nav aria-label="Pagination">
            <ul class="flex items-center space-x-1 bg-gray-700 rounded-md p-2">
                
                <?php if($permissions->onFirstPage()): ?>
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Đầu</span></li>
                <?php else: ?>
                <li><a href="<?php echo e($permissions->url(1)); ?>" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Đầu</a></li>
                <?php endif; ?>

                
                <?php if($permissions->onFirstPage()): ?>
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Trước</span></li>
                <?php else: ?>
                <li><a href="<?php echo e($permissions->previousPageUrl()); ?>" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Trước</a></li>
                <?php endif; ?>

                
                <?php $__currentLoopData = $permissions->getUrlRange(max(1, $permissions->currentPage() - 2), min($permissions->lastPage(), $permissions->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $permissions->currentPage()): ?>
                <li><span class="px-3 py-2 bg-blue-600 text-white rounded-md"><?php echo e($page); ?></span></li>
                <?php else: ?>
                <li><a href="<?php echo e($url); ?>" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors"><?php echo e($page); ?></a></li>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php if($permissions->hasMorePages()): ?>
                <li><a href="<?php echo e($permissions->nextPageUrl()); ?>" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Sau</a></li>
                <?php else: ?>
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Sau</span></li>
                <?php endif; ?>

                
                <?php if($permissions->lastPage() > 1 && !$permissions->hasMorePages()): ?>
                <li><span class="px-3 py-2 text-gray-400 cursor-not-allowed">Cuối</span></li>
                <?php else: ?>
                <li><a href="<?php echo e($permissions->url($permissions->lastPage())); ?>" class="px-3 py-2 text-blue-400 hover:text-blue-300 transition-colors">Cuối</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/permissions/index.blade.php ENDPATH**/ ?>
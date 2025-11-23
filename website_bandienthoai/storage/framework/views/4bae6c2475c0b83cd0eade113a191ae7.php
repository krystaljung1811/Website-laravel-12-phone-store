

<?php $__env->startSection('title', 'Quản Lý Users'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Users</h1>
        <a href="<?php echo e(route('backend.admin.users.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm User</a>
    </div>

    <!-- Phần tìm kiếm -->
    <div class="mb-6">
        <form method="GET" action="<?php echo e(route('backend.admin.users.index')); ?>" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative">
                <input
                    type="text"
                    name="search"
                    value="<?php echo e(request('search')); ?>"
                    placeholder="Tìm kiếm theo username hoặc email..."
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <button type="submit" class="absolute right-2 top-2 p-1 text-gray-400 hover:text-white">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <?php if(request('search')): ?>
            <a href="<?php echo e(route('backend.admin.users.index')); ?>" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded">Xóa tìm kiếm</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Username</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Roles</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Trạng Thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($user->id); ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-white"><?php echo e($user->username); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e($user->email); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php $__empty_2 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-600 text-white mr-1"><?php echo e($role->name); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                        <span class="text-gray-400">No roles</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo e($user->status ? 'bg-green-600 text-white' : 'bg-red-600 text-white'); ?>">
                            <?php echo e($user->status ? 'Active' : 'Inactive'); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="<?php echo e(route('backend.admin.users.show', $user)); ?>" class="bg-blue-500 text-white px-3 py-1 rounded">Xem</a>
                        <a href="<?php echo e(route('backend.admin.users.edit', $user)); ?>" class="bg-yellow-500 text-white px-3 py-1 rounded">Sửa</a>
                        <form action="<?php echo e(route('backend.admin.users.destroy', $user)); ?>" method="POST" class="d-inline swal-delete">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-400">Chưa có user nào<?php echo e(request('search') ? ' phù hợp với tìm kiếm.' : '.'); ?></td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Phân trang tùy chỉnh: Text ở cuối (bên phải), nút phân trang bên phải của text -->
    <div class="mt-6 flex justify-end items-center space-x-4">
        <!-- Text hiển thị ở cuối (justify-end đẩy toàn bộ row sang phải) -->
        <div class="text-xs text-gray-400">
            Hiển thị <?php echo e($users->firstItem() ?? 0); ?> - <?php echo e($users->lastItem() ?? 0); ?> của <?php echo e($users->total()); ?> kết quả
        </div>

        <!-- Nút phân trang (bên phải text) -->
        <nav aria-label="Pagination">
            <ul class="flex items-center space-x-1 text-sm bg-gray-700 rounded-lg p-2 border border-gray-600">
                <!-- Nút Previous: Chỉ là link nếu không phải trang đầu -->
                <?php if($users->onFirstPage()): ?>
                <li>
                    <span class="px-3 py-2 bg-gray-600 text-gray-400 cursor-not-allowed rounded transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                </li>
                <?php else: ?>
                <li>
                    <a href="<?php echo e($users->previousPageUrl()); ?>" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Các số trang -->
                <?php $__currentLoopData = $users->getUrlRange(1, $users->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e($url); ?>" class="px-3 py-2 <?php echo e($users->currentPage() == $page ? 'bg-blue-600 text-white' : 'bg-gray-600 hover:bg-gray-500 text-white'); ?> rounded transition-colors">
                        <?php echo e($page); ?>

                    </a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <!-- Nút Next: Chỉ là link nếu có trang sau -->
                <?php if($users->hasMorePages()): ?>
                <li>
                    <a href="<?php echo e($users->nextPageUrl()); ?>" class="px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
                <?php else: ?>
                <li>
                    <span class="px-3 py-2 bg-gray-600 text-gray-400 cursor-not-allowed rounded transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/users/index.blade.php ENDPATH**/ ?>
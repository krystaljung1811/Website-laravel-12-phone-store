

<?php $__env->startSection('title', 'Quản Lý Danh Mục'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6"> <!-- Dark theme -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Danh Mục</h1>
        <a href="<?php echo e(route('backend.admin.categories.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Danh Mục</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tên</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Số Sản Phẩm</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($category->id); ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-white"><?php echo e($category->category_name); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e($category->products_count); ?></td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="<?php echo e(route('backend.admin.categories.show', $category)); ?>" class="bg-blue-500 text-white px-3 py-1 rounded">Xem</a>
                        <a href="<?php echo e(route('backend.admin.categories.edit', $category)); ?>" class="bg-yellow-500 text-white px-3 py-1 rounded">Sửa</a>
                        <form action="<?php echo e(route('backend.admin.categories.destroy', $category)); ?>" method="POST" class="d-inline swal-delete">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-400">Chưa có danh mục.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        <?php echo e($categories->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/categories/index.blade.php ENDPATH**/ ?>
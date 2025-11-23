

<?php $__env->startSection('title', 'Quản Lý Nhà Cung Cấp'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Nhà Cung Cấp</h1>
        <a href="<?php echo e(route('backend.admin.suppliers.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Nhà Cung Cấp</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tên</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Mô Tả</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Số Sản Phẩm</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white"><?php echo e($supplier->id); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white"><?php echo e($supplier->supplier_name); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e(Str::limit($supplier->description, 50)); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300"><?php echo e($supplier->products_count); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="<?php echo e(route('backend.admin.suppliers.show', $supplier)); ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Xem</a>
                        <a href="<?php echo e(route('backend.admin.suppliers.edit', $supplier)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Sửa</a>
                        <form action="<?php echo e(route('backend.admin.suppliers.destroy', $supplier)); ?>" method="POST" class="d-inline swal-delete">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-400">Chưa có nhà cung cấp nào.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        <?php echo e($suppliers->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/suppliers/index.blade.php ENDPATH**/ ?>
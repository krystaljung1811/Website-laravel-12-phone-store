

<?php $__env->startSection('title', $category->category_name . ' - Admin Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
        <i class="fas fa-sitemap me-2"></i>Chi Tiết Danh Mục: <?php echo e($category->category_name); ?>

    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-700 p-6 rounded-lg shadow-lg">
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-white">Mã Danh Mục: <span class="text-gray-300"><?php echo e($category->category_code); ?></span></h3>
                <p class="text-gray-400">Số Sản Phẩm: <span class="text-blue-400"><?php echo e($category->products->count()); ?></span></p>
            </div>
            <div>
                <h5 class="text-lg font-semibold text-white">Mô Tả</h5>
                <p class="text-gray-400"><?php echo nl2br(e($category->description)); ?></p>
            </div>
            <div class="flex space-x-4">
                <a href="<?php echo e(route('backend.admin.categories.edit', $category)); ?>" class="btn bg-blue-600 text-white hover:bg-blue-700 px-4 py-2 rounded">
                    <i class="fas fa-edit me-2"></i>Sửa
                </a>
                <form action="<?php echo e(route('backend.admin.categories.destroy', $category)); ?>" method="POST" class="swal-delete">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded">
                        <i class="fas fa-trash me-2"></i>Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <h3 class="text-2xl font-bold text-white mb-4 flex items-center">
            <i class="fas fa-box me-2"></i>Danh Sách Sản Phẩm
        </h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
                <thead class="bg-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tên Sản Phẩm</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Giá</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Trạng Thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-600">
                    <?php $__empty_1 = true; $__currentLoopData = $category->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-600">
                        <td class="px-6 py-4 text-sm text-white"><?php echo e($product->id); ?></td>
                        <td class="px-6 py-4 text-sm font-medium text-white"><?php echo e($product->product_name); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-300"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full <?php echo e($product->status_active ? 'bg-green-600 text-white' : 'bg-red-600 text-white'); ?>">
                                <?php echo e($product->status_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-400">Chưa có sản phẩm nào trong danh mục này.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/categories/show.blade.php ENDPATH**/ ?>
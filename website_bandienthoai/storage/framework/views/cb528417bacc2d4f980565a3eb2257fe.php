

<?php $__env->startSection('title', 'Quản Lý Sản Phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Sản Phẩm</h1>
        <a href="<?php echo e(route('backend.products.create')); ?>"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            <i class="fas fa-plus mr-2"></i> Thêm Sản Phẩm
        </a>
    </div>

    <!-- Bảng sản phẩm -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tên</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Giá</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Danh Mục</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Số Biến Thể</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Trạng Thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600 transition">
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($product->id); ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-white">
                        <?php echo e(Str::limit($product->product_name, 40)); ?>

                    </td>
                    <td class="px-6 py-4 text-sm text-gray-300">
                        <?php if($product->variants->count() > 0): ?>
                        <?php $min = $product->min_variant_price; $max = $product->max_variant_price; ?>
                        <span class="<?php echo e($min < $product->price ? 'text-red-500' : 'text-blue-500'); ?>">
                            <?php echo e($min == $max ? number_format($min, 0, ',', '.') : 'Từ ' . number_format($min, 0, ',', '.') . ' - ' . number_format($max, 0, ',', '.')); ?> VNĐ
                        </span>
                        <?php if($min < $product->price): ?>
                            <br><small class="text-gray-500 line-through"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</small>
                            <?php endif; ?>
                            <?php else: ?>
                            <?php if($product->promotion_price): ?>
                            <span class="text-red-500"><?php echo e(number_format($product->promotion_price, 0, ',', '.')); ?></span>
                            <br><small class="text-gray-500 line-through"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</small>
                            <?php else: ?>
                            <?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ
                            <?php endif; ?>
                            <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-300">
                        <?php echo e($product->category->category_name ?? 'Không có'); ?>

                    </td>
                    <td class="px-6 py-4 text-sm text-gray-300">
                        <?php echo e($product->variants->count()); ?>

                        <span class="text-gray-400">(Tổng: <?php echo e($product->stockStatus); ?>)</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                                <?php echo e($product->status_active ? 'bg-green-600 text-white' : 'bg-red-600 text-white'); ?>">
                            <?php echo e($product->status_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm flex gap-2">
                        <a href="<?php echo e(route('backend.products.show', $product)); ?>"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?php echo e(route('backend.products.edit', $product)); ?>"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="<?php echo e(route('backend.products.destroy', $product)); ?>"
                            method="POST" class="swal-delete inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                <i class="fas fa-trash"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-400">
                        <i class="fas fa-box-open mr-2"></i>Chưa có sản phẩm nào.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Phân trang -->
    <?php if($products->hasPages()): ?>
    <div class="mt-6 flex justify-center">
        <?php echo e($products->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/products/index.blade.php ENDPATH**/ ?>
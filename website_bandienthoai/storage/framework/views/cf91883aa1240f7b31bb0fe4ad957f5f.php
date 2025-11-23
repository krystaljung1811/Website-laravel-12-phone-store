

<?php $__env->startSection('title', 'Quản Lý Đánh Giá'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Đánh Giá</h1>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Sản Phẩm</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Khách Hàng</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Điểm</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Bình Luận</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Ngày</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($review->id); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e($review->product->product_name); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e($review->customer->user->first_name); ?> <?php echo e($review->customer->user->last_name); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-600 text-white"><?php echo e($review->rating); ?> Sao</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e(Str::limit($review->comment, 50)); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e($review->created_at->format('d/m/Y')); ?></td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="<?php echo e(route('backend.admin.reviews.show', $review)); ?>" class="bg-blue-500 text-white px-3 py-1 rounded">Xem</a>
                        <form action="<?php echo e(route('backend.admin.reviews.destroy', $review)); ?>" method="POST" class="d-inline swal-delete">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-400">Chưa có đánh giá nào.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        <?php echo e($reviews->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/reviews/index.blade.php ENDPATH**/ ?>
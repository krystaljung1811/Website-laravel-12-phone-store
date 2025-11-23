

<?php $__env->startSection('title', 'Xem Nhà Cung Cấp: ' . $supplier->supplier_name); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Chi Tiết Nhà Cung Cấp: <?php echo e($supplier->supplier_name); ?></h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Thông Tin</h5>
            <p><strong>ID:</strong> <?php echo e($supplier->id); ?></p>
            <p><strong>Mã:</strong> <?php echo e($supplier->supplier_code); ?></p>
            <p><strong>Tên:</strong> <?php echo e($supplier->supplier_name); ?></p>
            <p><strong>Mô Tả:</strong> <?php echo e($supplier->description); ?></p>
            <?php if($supplier->image): ?>
            <div class="mt-3">
                <img src="<?php echo e(Storage::url($supplier->image)); ?>" alt="Supplier image" class="img-fluid rounded" style="max-width: 300px;">
            </div>
            <?php endif; ?>
        </div>
        <div class="bg-gray-700 p-4 rounded">
            <h5 class="text-lg font-semibold text-white mb-3">Sản Phẩm (<?php echo e($supplier->products_count); ?>)</h5>
            <?php $__empty_1 = true; $__currentLoopData = $supplier->products->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="border-b border-gray-600 pb-2 mb-2">
                <p class="text-sm text-white"><?php echo e($product->product_name); ?> - <?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400">Chưa có sản phẩm.</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="flex justify-end space-x-4 mt-6">
        <a href="<?php echo e(route('backend.admin.suppliers.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Quay Lại</a>
        <a href="<?php echo e(route('backend.admin.suppliers.edit', $supplier)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Sửa</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/suppliers/show.blade.php ENDPATH**/ ?>
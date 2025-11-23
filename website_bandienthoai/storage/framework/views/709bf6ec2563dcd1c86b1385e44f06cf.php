

<?php $__env->startSection('title', $product->product_name . ' - Admin Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6">
    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
        <i class="fas fa-box me-2"></i>Chi Tiết Sản Phẩm: <?php echo e($product->product_name); ?>

    </h2>

    <?php if(session('success')): ?>
    <div class="alert alert-success bg-green-900 border-green-600 text-white mb-4" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="alert alert-danger bg-red-900 border-red-600 text-white mb-4">
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-800 p-6 rounded-lg shadow-lg">
        <!-- Image Gallery Left -->
        <div>
            <div class="position-relative">
                <img src="<?php echo e($product->image ? Storage::url($product->image) : asset('images/default-product.jpg')); ?>" class="w-full h-96 object-cover rounded-lg mb-4" alt="<?php echo e($product->product_name); ?>">
                <div class="position-absolute top-0 end-0 p-2">
                    <span class="badge bg-primary text-white"><?php echo e($product->images->count() + ($product->image ? 1 : 0)); ?> Hình</span>
                </div>
            </div>
            <?php if($product->images->count() > 0): ?>
            <div class="grid grid-cols-4 gap-2">
                <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <img src="<?php echo e(Storage::url($image->image)); ?>" class="w-full h-20 object-cover rounded cursor-pointer" alt="Thumbnail" onclick="document.querySelector('.w-full').src = '<?php echo e(Storage::url($image->image)); ?>';">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Product Details Right -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-white">Mã sản phẩm: <span class="text-gray-300"><?php echo e($product->product_code); ?></span></h3>
                <p class="text-gray-400">Danh mục: <a href="<?php echo e(route('backend.admin.categories.show', $product->category)); ?>" class="text-blue-400 hover:underline"><?php echo e($product->category->category_name); ?></a></p>
            </div>

            <div>
                <?php if($product->variants->count() > 0): ?>
                <?php
                $minPrice = $product->min_variant_price;
                $maxPrice = $product->max_variant_price;
                $isDiscounted = $minPrice < $product->price;
                    ?>
                    <h4 class="text-xl font-bold <?php echo e($isDiscounted ? 'text-red-500' : 'text-blue-500'); ?>">
                        <?php if($minPrice == $maxPrice): ?>
                        <?php echo e(number_format($minPrice, 0, ',', '.')); ?> VNĐ
                        <?php else: ?>
                        Từ <?php echo e(number_format($minPrice, 0, ',', '.')); ?> - <?php echo e(number_format($maxPrice, 0, ',', '.')); ?> VNĐ
                        <?php endif; ?>
                    </h4>
                    <?php if($isDiscounted): ?>
                    <p class="text-gray-500 line-through"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</p>
                    <span class="badge bg-green-600 text-white">Giảm lên đến <?php echo e(number_format((1 - $minPrice / $product->price) * 100, 0)); ?>%</span>
                    <?php endif; ?>
                    <?php else: ?>
                    <?php if($product->promotion_price): ?>
                    <h4 class="text-xl font-bold text-red-500"><?php echo e(number_format($product->promotion_price, 0, ',', '.')); ?> VNĐ</h4>
                    <p class="text-gray-500 line-through"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</p>
                    <span class="badge bg-green-600 text-white">Giảm <?php echo e(number_format((1 - $product->promotion_price / $product->price) * 100, 0)); ?>%</span>
                    <?php else: ?>
                    <h4 class="text-xl font-bold text-blue-500"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</h4>
                    <?php endif; ?>
                    <?php endif; ?>
            </div>

            <hr class="border-gray-700">

            <div>
                <h5 class="text-lg font-semibold text-white">Mô Tả Chi Tiết</h5>
                <p class="text-gray-400"><?php echo nl2br(e($product->full_description)); ?></p>
            </div>

            <div>
                <h6 class="text-md font-semibold text-white">Trạng Thái</h6>
                <span class="badge <?php echo e($product->status_active ? 'bg-green-600' : 'bg-red-600'); ?> text-white">
                    <?php echo e($product->status_active ? 'Còn Hàng (' . $product->stockStatus . ')' : 'Hết Hàng'); ?>

                </span>
            </div>

            <!-- Danh sách Variants -->
            <?php if($product->variants->count() > 0): ?>
            <div>
                <h6 class="text-md font-semibold text-white">Biến Thể Sản Phẩm</h6>
                <ul class="text-gray-300 mt-2 space-y-1">
                    <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($variant->color ?? 'N/A'); ?> - <?php echo e($variant->ram_gb ?? 'N/A'); ?>: <?php echo e(number_format($variant->final_price, 0, ',', '.')); ?> VNĐ (Còn <?php echo e($variant->quantity); ?>)</li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="flex space-x-4">
                <a href="<?php echo e(route('backend.products.edit', $product)); ?>" class="btn bg-blue-600 text-white hover:bg-blue-700 px-4 py-2 rounded">
                    <i class="fas fa-edit me-2"></i>Sửa
                </a>
                <form action="<?php echo e(route('backend.products.destroy', $product)); ?>" method="POST" class="swal-delete">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded">
                        <i class="fas fa-trash me-2"></i>Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-6">
        <h3 class="text-2xl font-bold text-white mb-4 flex items-center">
            <i class="fas fa-comments me-2"></i>Đánh Giá Sản Phẩm
        </h3>
        <?php $__empty_1 = true; $__currentLoopData = $product->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-gray-800 p-4 rounded-lg shadow-md mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <h6 class="text-md font-semibold text-white"><?php echo e($review->customer->user->first_name ?? 'Khách Hàng'); ?> <?php echo e($review->customer->user->last_name ?? ''); ?></h6>
                    <div class="flex mb-1">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo e($i <= $review->rating ? 'text-yellow-500' : 'text-gray-500'); ?>"></i>
                            <?php endfor; ?>
                    </div>
                </div>
                <small class="text-gray-400"><?php echo e($review->created_at->format('d/m/Y H:i')); ?></small>
            </div>
            <p class="text-gray-300 mt-2"><?php echo e($review->comment); ?></p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5 text-gray-400">
            <i class="fas fa-star fa-3x mb-3"></i>
            <p>Chưa có đánh giá nào.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/products/show.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Danh Mục Sản Phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Danh Mục Sản Phẩm Samsung</h2>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img
                src="<?php echo e($category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/400x250?text=' . urlencode($category->category_name)); ?>"
                class="card-img-top"
                alt="<?php echo e($category->category_name); ?>"
                style="height: 250px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo e($category->category_name); ?></h5>
                <p class="card-text flex-grow-1"><?php echo e(Str::limit($category->description, 100)); ?></p>
                <a href="<?php echo e(route('frontend.categories.show', $category)); ?>" class="btn btn-primary mt-auto">Xem Sản Phẩm</a>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="alert alert-info text-center">
            <h4>Chưa có danh mục nào.</h4>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/categories/index.blade.php ENDPATH**/ ?>
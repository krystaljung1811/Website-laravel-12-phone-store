

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h1 class="mb-4">Tin Tức</h1>
    <div class="row">
        <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <?php if($item->image): ?>
                <img src="<?php echo e(asset('storage/' . $item->image)); ?>" class="card-img-top" alt="<?php echo e($item->title); ?>" style="height: 200px; object-fit: cover;">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo e($item->title); ?></h5>
                    <p class="card-text flex-grow-1"><?php echo e(Str::limit($item->excerpt ?? $item->content, 150)); ?></p>
                    <p class="text-muted small mb-2">Tác giả: <?php echo e($item->user->first_name ?? 'N/A'); ?> | <?php echo e($item->created_at->format('d/m/Y')); ?></p>
                    <a href="<?php echo e(route('frontend.news.show', $item)); ?>" class="btn btn-primary mt-auto">Đọc thêm</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="d-flex justify-content-center">
        <?php echo e($news->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/news/index.blade.php ENDPATH**/ ?>


<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <article class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white py-4 border-bottom border-secondary">
                    <h1 class="card-title mb-0"><?php echo e($news->title); ?></h1>
                </div>
                <div class="card-body p-0">
                    <?php if($news->image): ?>
                    <img src="<?php echo e(asset('storage/' . $news->image)); ?>" alt="<?php echo e($news->title); ?>" class="card-img-top img-fluid" style="height: 400px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user text-muted me-2"></i>
                                <span class="text-muted">Tác giả: <?php echo e($news->user->first_name ?? 'N/A'); ?></span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-muted me-2"></i>
                                <span class="text-muted"><?php echo e($news->created_at->format('d/m/Y H:i')); ?></span>
                            </div>
                        </div>
                        <?php if($news->excerpt): ?>
                        <div class="alert alert-info mb-3">
                            <strong>Tóm tắt:</strong> <?php echo e($news->excerpt); ?>

                        </div>
                        <?php endif; ?>
                        <div class="mb-4">
                            <?php echo $news->content; ?>

                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?php echo e(route('frontend.news.index')); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                            </a>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-success me-2"><?php echo e(ucfirst($news->status)); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/news/show.blade.php ENDPATH**/ ?>
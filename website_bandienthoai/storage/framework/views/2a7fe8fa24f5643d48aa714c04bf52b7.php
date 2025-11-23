

<?php $__env->startSection('title', 'Quản Lý Tin Tức'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Tin Tức</h1>
        <a href="<?php echo e(route('backend.admin.news.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Thêm Tin Tức</a>
    </div>

    
    <div class="mb-6">
        <form method="GET" action="<?php echo e(route('backend.admin.news.index')); ?>" class="flex space-x-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Tìm theo tiêu đề hoặc nội dung..." class="flex-1 px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tìm</button>
            <?php if(request('search')): ?>
            <a href="<?php echo e(route('backend.admin.news.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Xóa</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tiêu Đề</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Tác Giả</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Trạng Thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Ngày Tạo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($item->id); ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-white"><?php echo e(Str::limit($item->title, 50)); ?></td>
                    <td class="px-6 py-4 text-sm text-white"><?php echo e($item->user->first_name ?? 'N/A'); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo e($item->status == 'published' ? 'bg-green-100 text-green-800' : ($item->status == 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')); ?>">
                            <?php echo e(ucfirst($item->status)); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-300"><?php echo e($item->created_at->format('d/m/Y')); ?></td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="<?php echo e(route('backend.admin.news.show', $item)); ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">Xem</a>
                        <a href="<?php echo e(route('backend.admin.news.edit', $item)); ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">Sửa</a>
                        <form action="<?php echo e(route('backend.admin.news.destroy', $item)); ?>" method="POST" class="d-inline swal-delete">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-400">Chưa có tin tức nào<?php echo e(request('search') ? ' phù hợp với tìm kiếm' : ''); ?>.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">
        <?php echo e($news->appends(request()->query())->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/news/index.blade.php ENDPATH**/ ?>
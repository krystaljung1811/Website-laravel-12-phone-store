

<?php $__env->startSection('title', 'Quản Lý Vouchers'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Danh Sách Vouchers</h1>
        <a href="<?php echo e(route('backend.admin.vouchers.create')); ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition-colors">Thêm Voucher</a>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success bg-green-900 border border-green-600 text-white rounded mb-4 p-4">
        <?php echo e(session('success')); ?>

        <button type="button" class="float-end btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="alert alert-danger bg-red-900 border border-red-600 text-white rounded mb-4 p-4">
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-gray-700 border border-gray-600 rounded">
            <thead class="bg-gray-600">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-24">Mã Voucher</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase flex-1 max-w-[200px]">Tên</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-32">Giảm Giá</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-32">Loại</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-24">Sử Dụng</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-32">Ngày Hết Hạn</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-24">Trạng Thái</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase w-48">Hành Động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-600">
                <?php $__empty_1 = true; $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-600">
                    <td class="px-4 py-4 text-sm font-medium text-white whitespace-nowrap"><?php echo e($voucher->voucher_code); ?></td>
                    <td class="px-4 py-4 text-sm text-white truncate max-w-[200px]" title="<?php echo e($voucher->voucher_name); ?>">
                        <?php echo e(Str::limit($voucher->voucher_name, 30)); ?>

                    </td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">
                        <?php echo e($voucher->is_fixed ? number_format($voucher->discount_amount, 0, ',', '.') . ' VNĐ' : $voucher->discount_amount . '%'); ?>

                    </td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-600 text-white"><?php echo e($voucher->type == 1 ? 'Phần trăm' : 'Giá trị cố định'); ?></span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap"><?php echo e($voucher->uses); ?> / <?php echo e($voucher->max_uses); ?></td>
                    <td class="px-4 py-4 text-sm text-gray-300 whitespace-nowrap">
                        <?php if($voucher->end_date): ?>
                        <?php echo e(\Carbon\Carbon::parse($voucher->end_date)->format('d/m/Y')); ?>

                        <?php else: ?>
                        Không giới hạn
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo e($voucher->deleted_at ? 'bg-red-600' : 'bg-green-600'); ?> text-white">
                            <?php echo e($voucher->deleted_at ? 'Đã xóa' : 'Hoạt động'); ?>

                        </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex flex-nowrap space-x-1">
                            <a href="<?php echo e(route('backend.admin.vouchers.show', $voucher)); ?>"
                                class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition-colors w-8 h-8"
                                title="Xem">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('backend.admin.vouchers.edit', $voucher)); ?>"
                                class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium text-white bg-yellow-600 rounded hover:bg-yellow-700 transition-colors w-8 h-8"
                                title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('backend.admin.vouchers.destroy', $voucher)); ?>" method="POST" class="inline swal-delete">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                    class="inline-flex items-center justify-center px-2 py-1 text-xs font-medium text-white bg-red-600 rounded hover:bg-red-700 transition-colors w-8 h-8"
                                    title="Xóa">
                                    <i class="fas fa-trash"></i>
                                    <span class="sr-only">Xóa</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="px-4 py-4 text-center text-gray-400">Chưa có voucher nào.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-center">
        <?php echo e($vouchers->links('pagination::tailwind')); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/vouchers/index.blade.php ENDPATH**/ ?>
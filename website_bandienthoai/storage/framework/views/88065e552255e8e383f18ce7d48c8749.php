

<?php $__env->startSection('title', 'Chi Tiết Voucher: ' . $voucher->voucher_name); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Chi Tiết Voucher: <?php echo e($voucher->voucher_name); ?></h1>
        <div class="space-x-2">
            <a href="<?php echo e(route('backend.admin.vouchers.edit', $voucher)); ?>" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition-colors">Sửa</a>
            <a href="<?php echo e(route('backend.admin.vouchers.index')); ?>" class="bg-gray-600 text-white px-3 py-1 rounded hover:bg-gray-700 transition-colors">Quay Lại</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-700 p-4 rounded">
            <h3 class="text-lg font-semibold text-white mb-4">Thông Tin Cơ Bản</h3>
            <div class="space-y-3">
                <div>
                    <label class="text-gray-300">Mã Voucher:</label>
                    <p class="text-white font-medium"><?php echo e($voucher->voucher_code); ?></p>
                </div>
                <div>
                    <label class="text-gray-300">Tên Voucher:</label>
                    <p class="text-white font-medium"><?php echo e($voucher->voucher_name); ?></p>
                </div>
                <div>
                    <label class="text-gray-300">Mô Tả:</label>
                    <p class="text-white"><?php echo e($voucher->description ?? 'Không có mô tả'); ?></p>
                </div>
                <div>
                    <label class="text-gray-300">Loại Giảm Giá:</label>
                    <p class="text-white">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-600 text-white">
                            <?php echo e($voucher->type == 1 ? 'Phần trăm' : 'Giá trị cố định'); ?>

                        </span>
                    </p>
                </div>
                <div>
                    <label class="text-gray-300">Giảm Giá:</label>
                    <p class="text-white font-medium">
                        <?php echo e($voucher->is_fixed ? number_format($voucher->discount_amount, 0, ',', '.') . ' VNĐ' : $voucher->discount_amount . '%'); ?>

                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gray-700 p-4 rounded">
            <h3 class="text-lg font-semibold text-white mb-4">Thông Tin Sử Dụng</h3>
            <div class="space-y-3">
                <div>
                    <label class="text-gray-300">Đã Sử Dụng:</label>
                    <p class="text-white font-medium"><?php echo e($voucher->uses); ?></p>
                </div>
                <div>
                    <label class="text-gray-300">Tối Đa Sử Dụng:</label>
                    <p class="text-white font-medium"><?php echo e($voucher->max_uses ?: 'Không giới hạn'); ?></p>
                </div>
                <div>
                    <label class="text-gray-300">Ngày Bắt Đầu:</label>
                    <p class="text-white">
                        <?php echo e($voucher->start_date ? \Carbon\Carbon::parse($voucher->start_date)->format('d/m/Y H:i') : 'Không giới hạn'); ?>

                    </p>
                </div>
                <div>
                    <label class="text-gray-300">Ngày Kết Thúc:</label>
                    <p class="text-white">
                        <?php echo e($voucher->end_date ? \Carbon\Carbon::parse($voucher->end_date)->format('d/m/Y H:i') : 'Không giới hạn'); ?>

                    </p>
                </div>
                <div>
                    <label class="text-gray-300">Trạng Thái:</label>
                    <p class="text-white">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo e($voucher->deleted_at ? 'bg-red-600' : 'bg-green-600'); ?> text-white">
                            <?php echo e($voucher->deleted_at ? 'Đã xóa' : 'Hoạt động'); ?>

                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/vouchers/show.blade.php ENDPATH**/ ?>
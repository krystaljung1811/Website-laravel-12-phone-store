

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-white fw-bold">Chi tiết đơn hàng #<?php echo e($order->order_code); ?></h4>
        <a href="<?php echo e(route('backend.admin.orders.index')); ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-2"></i>Quay lại
        </a>
    </div>

    

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-dark border-0 shadow-sm h-100">
                <div class="card-header bg-secondary text-white fw-semibold border-bottom border-gray-600">
                    <i class="fas fa-user me-2"></i>Thông tin khách hàng
                </div>
                <div class="card-body text-light">
                    <p class="mb-2"><strong>Tên:</strong>
                        <?php echo e(trim(optional($order->customer?->user)->first_name . ' ' . optional($order->customer?->user)->last_name) ?: 'N/A'); ?>

                    </p>
                    <p class="mb-2"><strong>Email:</strong> <?php echo e(optional($order->customer?->user)->email ?? 'N/A'); ?></p>
                    <p class="mb-2"><strong>SĐT:</strong> <?php echo e(optional($order->customer)->phone ?? 'N/A'); ?></p>
                    <p class="mb-2"><strong>ĐC Thanh toán:</strong> <?php echo e(optional($order->customer)->billing_address ?? 'N/A'); ?></p>
                    <p class="mb-0"><strong>ĐC Giao hàng:</strong> <?php echo e(optional($order->customer)->shipping_address ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card bg-dark border-0 shadow-sm h-100">
                <div class="card-header bg-secondary text-white fw-semibold border-bottom border-gray-600">
                    <i class="fas fa-info-circle me-2"></i>Thông tin đơn hàng
                </div>
                <div class="card-body text-light">
                    <p class="mb-2"><strong>Mã đơn hàng:</strong> #<?php echo e($order->order_code); ?></p>
                    <p class="mb-2"><strong>Ngày tạo:</strong> <?php echo e($order->created_at->format('d/m/Y H:i:s')); ?></p>
                    <p class="mb-2"><strong>Trạng thái:</strong>
                        <span class="badge
                            <?php if($order->status === 'pending'): ?> bg-warning text-dark
                            <?php elseif($order->status === 'paid'): ?> bg-purple-600
                            <?php elseif($order->status === 'failed'): ?> bg-danger
                            <?php elseif($order->status === 'confirmed'): ?> bg-info text-dark
                            <?php elseif($order->status === 'shipped'): ?> bg-primary
                            <?php elseif($order->status === 'delivered'): ?> bg-success
                            <?php elseif($order->status === 'completed'): ?> bg-success text-white
                            <?php elseif($order->status === 'cancelled'): ?> bg-danger
                            <?php endif; ?>">
                            <?php echo e(ucfirst($order->status)); ?>

                        </span>
                    </p>
                    <p class="mb-2"><strong>Thanh toán:</strong> <?php echo e(strtoupper($order->payment_method ?? 'N/A')); ?></p>
                    <p class="mb-2 text-xl"><strong>Tổng tiền:</strong> <span class="text-green-400"><?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> ₫</span></p>
                    <p class="mb-0"><strong>Ghi chú:</strong> <span class="fst-italic text-gray-400"><?php echo e($order->notes ?? 'Không có'); ?></span></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-dark border-0 shadow-sm mb-4">
        <div class="card-header bg-secondary text-white fw-semibold border-bottom border-gray-600">
            <i class="fas fa-box-open me-2"></i>Danh sách sản phẩm
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Sản phẩm</th>
                            <th>Mã SP</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end">Đơn giá</th>
                            <th class="text-end pe-4">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3" style="width: 60px; height: 60px;">
                                        <img style="width: 60px; height: 60px; object-fit: cover;"
                                            src="<?php echo e(optional($item->product)->image ? Storage::url($item->product->image) : asset('images/default-product.jpg')); ?>"
                                            alt="<?php echo e(optional($item->product)->product_name); ?>"
                                            class="rounded object-cover border border-gray-600">
                                    </div>
                                    <div>
                                        <div class="fw-bold text-white"><?php echo e(optional($item->product)->product_name ?? 'Sản phẩm đã xóa'); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo e(optional($item->product)->product_code ?? 'N/A'); ?></td>
                            <td class="text-center"><?php echo e($item->quantity); ?></td>
                            <td class="text-end"><?php echo e(number_format($item->price, 0, ',', '.')); ?> ₫</td>
                            <td class="text-end pe-4 fw-bold text-green-400"><?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?> ₫</td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Không có sản phẩm nào trong đơn hàng này.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold text-white py-3">Tổng cộng:</td>
                            <td class="text-end pe-4 fw-bold text-green-400 fs-5 py-3"><?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> ₫</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-5">
        <?php if(in_array($order->status, ['pending', 'paid'])): ?>
        <form action="<?php echo e(route('backend.admin.orders.confirm', $order)); ?>" method="POST" class="d-inline swal-confirm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <button type="submit" class="btn btn-warning text-dark fw-bold">
                <i class="fas fa-check me-1"></i>Xác nhận đơn hàng
            </button>
        </form>
        <?php elseif($order->status === 'confirmed'): ?>
        <form action="<?php echo e(route('backend.admin.orders.ship', $order)); ?>" method="POST" class="d-inline swal-confirm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <button type="submit" class="btn btn-primary fw-bold">
                <i class="fas fa-shipping-fast me-1"></i>Giao hàng
            </button>
        </form>
        <?php elseif($order->status === 'delivered'): ?>
        <form action="<?php echo e(route('backend.admin.orders.complete', $order)); ?>" method="POST" class="d-inline swal-confirm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <button type="submit" class="btn btn-success text-white fw-bold">
                <i class="fas fa-check-double me-1"></i>Hoàn thành đơn hàng
            </button>
        </form>
        <?php endif; ?>

        <?php if(in_array($order->status, ['pending', 'paid', 'confirmed', 'shipped'])): ?>
        <form action="<?php echo e(route('backend.admin.orders.cancel', $order)); ?>" method="POST" class="d-inline swal-confirm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <button type="submit" class="btn btn-danger fw-bold">
                <i class="fas fa-times me-1"></i>Hủy đơn hàng
            </button>
        </form>
        <?php endif; ?>

        <form action="<?php echo e(route('backend.admin.orders.destroy', $order)); ?>" method="POST" class="d-inline swal-confirm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-outline-danger">
                <i class="fas fa-trash-alt me-1"></i>Xóa vĩnh viễn
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/orders/show.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Chi tiết đơn hàng #' . $order->order_code . ' - Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>


<?php
$statusMap = [
'pending' => ['label' => 'Chờ xử lý', 'class' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'],
'paid' => ['label' => 'Đã thanh toán','class' => 'bg-info-subtle text-info-emphasis border border-info-subtle'],
'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle'],
'shipped' => ['label' => 'Đang giao', 'class' => 'bg-primary text-white shadow-sm'],
'delivered' => ['label' => 'Giao thành công','class' => 'bg-success-subtle text-success-emphasis border border-success-subtle'],
'failed' => ['label' => 'Thanh toán lỗi','class' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle'],
'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle'],
];
$statusConfig = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-secondary text-white'];
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?php echo e(route('frontend.orders.index')); ?>" class="text-decoration-none text-secondary fw-bold">
            <i class="fas fa-arrow-left me-2"></i> Quay lại danh sách
        </a>
        <span class="text-muted small">Ngày đặt: <?php echo e($order->created_at?->format('d/m/Y H:i')); ?></span>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4">
        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4 h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="fas fa-shopping-bag me-2"></i>Sản phẩm
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Sản phẩm</th>
                                    <th class="text-center py-3">SL</th>
                                    <th class="text-end py-3 pe-4">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center py-2">
                                            <div class="bg-light rounded p-2 me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                                <img src="<?php echo e(asset('storage/' . ($item->product->image ?? 'no-image.png'))); ?>"
                                                    alt="<?php echo e($item->product->product_name); ?>"
                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                            </div>
                                            <div>
                                                <h6 class="mb-1 text-dark fw-semibold"><?php echo e($item->product->product_name ?? 'Sản phẩm đã xóa'); ?></h6>
                                                <small class="text-muted d-block">Đơn giá: <?php echo e(number_format($item->price, 0, ',', '.')); ?> ₫</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold"><?php echo e($item->quantity); ?></td>
                                    <td class="text-end pe-4 fw-bold text-dark"><?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?> ₫</td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center p-4">Không có sản phẩm.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="2" class="text-end py-3 fw-bold text-secondary">Tổng cộng:</td>
                                    <td class="text-end py-3 pe-4">
                                        <h4 class="mb-0 fw-bold text-primary"><?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> ₫</h4>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 text-center">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">Mã đơn hàng #<?php echo e($order->order_code); ?></h6>

                    <div class="mb-4">
                        <span class="badge rounded-pill px-4 py-2 fs-6 fw-bold <?php echo e($statusConfig['class']); ?>">
                            <?php if($order->status == 'shipped'): ?> <i class="fas fa-truck me-2"></i> <?php endif; ?>
                            <?php if($order->status == 'delivered'): ?> <i class="fas fa-check-circle me-2"></i> <?php endif; ?>
                            <?php echo e($statusConfig['label']); ?>

                        </span>
                    </div>

                    <?php if($order->status === 'shipped'): ?>
                    <form action="<?php echo e(route('frontend.orders.deliver', $order)); ?>" method="POST" class="swal-confirm w-100">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm rounded-pill">
                            <i class="fas fa-box-check me-2"></i> Xác nhận đã nhận hàng
                        </button>
                    </form>
                    <p class="text-muted small mt-2 fst-italic">Vui lòng kiểm tra kỹ hàng trước khi xác nhận.</p>
                    <?php elseif($order->status === 'delivered'): ?>
                    <div class="alert alert-success border-0 bg-success-subtle text-success small mb-0">
                        <i class="fas fa-check-circle me-1"></i> Đơn hàng đã hoàn tất.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-tag me-2 text-secondary"></i>Thông tin nhận hàng</h6>
                </div>
                <div class="card-body px-4 pb-4 pt-0">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex">
                            <i class="fas fa-user text-muted mt-1 me-3" style="width: 20px;"></i>
                            <div>
                                <strong class="d-block text-dark"><?php echo e($order->customer->user->name ?? 'N/A'); ?></strong>
                                <small class="text-muted">Khách hàng</small>
                            </div>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="fas fa-map-marker-alt text-muted mt-1 me-3" style="width: 20px;"></i>
                            <div>
                                <span class="d-block text-dark"><?php echo e($order->shipping_address ?? 'Chưa cập nhật'); ?></span>
                                <small class="text-muted">Địa chỉ giao hàng</small>
                            </div>
                        </li>
                        <li class="mb-3 d-flex">
                            <i class="fas fa-credit-card text-muted mt-1 me-3" style="width: 20px;"></i>
                            <div>
                                <span class="d-block text-dark text-uppercase"><?php echo e($order->payment_method ?? 'COD'); ?></span>
                                <small class="text-muted">Phương thức thanh toán</small>
                            </div>
                        </li>
                        <?php if($order->notes): ?>
                        <li class="d-flex">
                            <i class="fas fa-sticky-note text-muted mt-1 me-3" style="width: 20px;"></i>
                            <div>
                                <span class="d-block text-dark fst-italic">"<?php echo e($order->notes); ?>"</span>
                                <small class="text-muted">Ghi chú</small>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/orders/show.blade.php ENDPATH**/ ?>
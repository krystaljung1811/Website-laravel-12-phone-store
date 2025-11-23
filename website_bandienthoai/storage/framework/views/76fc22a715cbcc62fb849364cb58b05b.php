

<?php $__env->startSection('title', 'Báo Cáo Tổng Hợp - Admin Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 p-3 rounded-lg shadow-md mb-3">
    <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label for="from_date" class="block text-sm font-medium text-gray-300 mb-1">Từ Ngày</label>
            <input type="date" name="from_date" id="from_date" value="<?php echo e($fromDate); ?>"
                class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                max="<?php echo e(now()->format('Y-m-d')); ?>">
        </div>
        <div>
            <label for="to_date" class="block text-sm font-medium text-gray-300 mb-1">Đến Ngày</label>
            <input type="date" name="to_date" id="to_date" value="<?php echo e($toDate); ?>"
                class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                max="<?php echo e(now()->format('Y-m-d')); ?>">
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-gray-300 mb-1">Trạng Thái</label>
            <select name="status" id="status"
                class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Tất Cả</option>
                <option value="pending" <?php echo e($status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                <option value="paid" <?php echo e($status == 'paid' ? 'selected' : ''); ?>>Paid</option>
                <option value="failed" <?php echo e($status == 'failed' ? 'selected' : ''); ?>>Failed</option>
                <option value="confirmed" <?php echo e($status == 'confirmed' ? 'selected' : ''); ?>>Confirmed</option>
                <option value="shipped" <?php echo e($status == 'shipped' ? 'selected' : ''); ?>>Shipped</option>
                <option value="delivered" <?php echo e($status == 'delivered' ? 'selected' : ''); ?>>Delivered</option>
                <option value="completed" <?php echo e($status == 'completed' ? 'selected' : ''); ?>>Completed</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg w-full transition duration-200">
                <i class="fas fa-filter mr-2"></i>Lọc
            </button>
        </div>
    </form>
</div>

<?php if(session('success')): ?>
<div class="bg-green-800 border border-green-700 text-white p-2 rounded-lg mb-3 flex items-center">
    <i class="fas fa-check-circle mr-2"></i><?php echo e(session('success')); ?>

    <button type="button" class="ml-auto text-white hover:text-gray-300" onclick="$(this).parent().hide()">×</button>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
    <div class="bg-gray-800 p-3 rounded-lg shadow-md hover:shadow-lg text-center">
        <div class="flex items-center justify-center mb-1">
            <i class="fas fa-shopping-cart text-blue-400 text-xl"></i>
        </div>
        <h3 class="text-sm font-medium text-gray-300">Tổng Đơn Hàng</h3>
        <p class="text-xl font-bold text-green-400"><?php echo e(number_format($ordersCount ?? 0, 0, ',', '.')); ?></p>
    </div>
    <div class="bg-gray-800 p-3 rounded-lg shadow-md hover:shadow-lg text-center">
        <div class="flex items-center justify-center mb-1">
            <i class="fas fa-money-bill-wave text-purple-400 text-xl"></i>
        </div>
        <h3 class="text-sm font-medium text-gray-300">Doanh Thu (Từ Paid+)</h3>
        <p class="text-xl font-bold text-green-400"><?php echo e(number_format($revenue ?? 0, 0, ',', '.')); ?> VNĐ</p>
    </div>
</div>

<div class="bg-gray-800 p-3 rounded-lg shadow-md mb-3">
    <h2 class="text-lg font-bold text-white mb-2">So Sánh Doanh Thu Theo Tháng</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="bg-gray-700 p-2 rounded-lg">
            <h3 class="text-sm font-medium text-gray-300">Tháng Này / Tháng Trước</h3>
            <div class="space-y-1 mt-1">
                <p class="flex justify-between">
                    <span>Tháng này:</span>
                    <span class="text-green-400"><?php echo e(number_format($thisMonthRevenue ?? 0, 0, ',', '.')); ?> VNĐ</span>
                </p>
                <p class="flex justify-between">
                    <span>Tháng trước:</span>
                    <span class="text-red-400"><?php echo e(number_format($lastMonthRevenue ?? 0, 0, ',', '.')); ?> VNĐ</span>
                </p>
            </div>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg">
            <h3 class="text-sm font-medium text-gray-300">Năm Này / Năm Trước</h3>
            <div class="space-y-1 mt-1">
                <p class="flex justify-between">
                    <span>Năm nay:</span>
                    <span class="text-green-400"><?php echo e(number_format($thisYearRevenue ?? 0, 0, ',', '.')); ?> VNĐ</span>
                </p>
                <p class="flex justify-between">
                    <span>Năm trước:</span>
                    <span class="text-red-400"><?php echo e(number_format($lastYearRevenue ?? 0, 0, ',', '.')); ?> VNĐ</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="bg-gray-800 p-3 rounded-lg shadow-md mb-3">
    <h2 class="text-lg font-bold text-white mb-2">Top 3 Sản Phẩm Bán Chạy Nhất</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Sản Phẩm</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Số Lượng Bán</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Doanh Thu</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-700 transition duration-200">
                    <td class="px-3 py-2 text-sm text-white">
                        <span class="font-bold text-yellow-400">#<?php echo e($index + 1); ?> </span>
                        <?php echo e($product->product_name); ?>

                    </td>
                    <td class="px-3 py-2 text-sm text-green-400"><?php echo e(number_format($product->total_quantity ?? 0, 0, ',', '.')); ?></td>
                    <td class="px-3 py-2 text-sm text-blue-400"><?php echo e(number_format($product->total_revenue ?? 0, 0, ',', '.')); ?> VNĐ</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3" class="px-3 py-3 text-center text-gray-400">Không có dữ liệu sản phẩm bán chạy.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="bg-gray-800 p-3 rounded-lg shadow-md mb-3">
    <h2 class="text-lg font-bold text-white mb-2">Top 3 Khách Hàng Mua Nhiều Nhất</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Khách Hàng</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Số Lượng Mua</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Tổng Tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $topUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-700 transition duration-200">
                    <td class="px-3 py-2 text-sm text-white">
                        <span class="font-bold text-yellow-400">#<?php echo e($index + 1); ?> </span>
                        <?php echo e($user->first_name ?? ''); ?> <?php echo e($user->last_name ?? ''); ?>

                    </td>
                    <td class="px-3 py-2 text-sm text-green-400"><?php echo e(number_format($user->total_quantity ?? 0, 0, ',', '.')); ?></td>
                    <td class="px-3 py-2 text-sm text-blue-400"><?php echo e(number_format($user->total_revenue ?? 0, 0, ',', '.')); ?> VNĐ</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3" class="px-3 py-3 text-center text-gray-400">Không có dữ liệu khách hàng mua hàng.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="bg-gray-800 p-3 rounded-lg shadow-md mb-3">
    <h2 class="text-lg font-bold text-white mb-2">Thống Kê Trạng Thái Đơn Hàng</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3">
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-clock text-orange-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Pending</h3>
            <p class="text-base font-bold text-orange-400"><?php echo e(number_format($ordersPending ?? 0, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-credit-card text-purple-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Paid</h3>
            <p class="text-base font-bold text-purple-400"><?php echo e(number_format($ordersPaid ?? 0, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-times-circle text-red-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Failed</h3>
            <p class="text-base font-bold text-red-400"><?php echo e(number_format($ordersFailed ?? 0, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-check-circle text-yellow-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Confirmed</h3>
            <p class="text-base font-bold text-yellow-400"><?php echo e(number_format($ordersConfirmed ?? 0, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-truck text-blue-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Shipped</h3>
            <p class="text-base font-bold text-blue-400"><?php echo e(number_format($ordersShipped ?? 0, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-box-open text-green-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Delivered</h3>
            <p class="text-base font-bold text-green-400"><?php echo e(number_format($ordersDelivered ?? 0, 0, ',', '.')); ?></p>
        </div>
        <div class="bg-gray-700 p-2 rounded-lg text-center">
            <i class="fas fa-check-double text-emerald-400 text-lg mb-1"></i>
            <h3 class="text-xs font-medium text-gray-300">Completed</h3>
            <p class="text-base font-bold text-emerald-400"><?php echo e(number_format($ordersCompleted ?? 0, 0, ',', '.')); ?></p>
        </div>
    </div>
</div>

<div class="flex justify-end gap-3 mb-3">
    <a href="<?php echo e(route('backend.admin.reports.export.pdf')); ?>?from_date=<?php echo e($fromDate); ?>&to_date=<?php echo e($toDate); ?>&status=<?php echo e($status ?? ''); ?>"
        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition duration-200">
        <i class="fas fa-file-pdf"></i>Xuất PDF
    </a>
    <a href="<?php echo e(route('backend.admin.reports.export.excel')); ?>?from_date=<?php echo e($fromDate); ?>&to_date=<?php echo e($toDate); ?>&status=<?php echo e($status ?? ''); ?>"
        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition duration-200">
        <i class="fas fa-file-excel"></i>Xuất Excel
    </a>
</div>

<div class="bg-gray-800 p-3 rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-white mb-2">Chi Tiết Đơn Hàng</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Mã Đơn</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Khách Hàng</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Tổng Tiền</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Trạng Thái</th>
                    <th class="px-3 py-2 text-sm font-medium text-gray-300">Ngày Đặt</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-700 transition duration-200">
                    <td class="px-3 py-2 text-sm text-white">#<?php echo e($order->order_code); ?></td>
                    <td class="px-3 py-2 text-sm text-gray-300"><?php echo e($order->customer->user->first_name ?? ''); ?> <?php echo e($order->customer->user->last_name ?? ''); ?></td>
                    <td class="px-3 py-2 text-sm text-green-400"><?php echo e(number_format($order->total_amount ?? 0, 0, ',', '.')); ?> VNĐ</td>
                    <td class="px-3 py-2 text-sm">
                        <span class="inline-block px-2 py-1 rounded-full 
                            <?php echo e($order->status == 'pending' ? 'bg-orange-500' : 
                               ($order->status == 'paid' ? 'bg-purple-500' : 
                               ($order->status == 'failed' ? 'bg-red-500' : 
                               ($order->status == 'confirmed' ? 'bg-yellow-500' : 
                               ($order->status == 'shipped' ? 'bg-blue-500' : 
                               ($order->status == 'delivered' ? 'bg-green-500' : 
                               ($order->status == 'completed' ? 'bg-emerald-500' : 'bg-red-500'))))))); ?> text-white">
                            <?php echo e(ucfirst($order->status ?? '')); ?>

                        </span>
                    </td>
                    <td class="px-3 py-2 text-sm text-gray-300"><?php echo e($order->created_at->format('d/m/Y H:i') ?? ''); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-3 py-3 text-center text-gray-400">
                        <i class="fas fa-box text-2xl mb-1 opacity-50"></i>
                        <p>Không có đơn hàng trong khoảng thời gian này.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($orders->hasPages()): ?>
    <div class="bg-gray-700 px-4 py-3 border-t border-gray-600 mt-4 rounded-b-lg">
        <div class="flex justify-end">
            <nav aria-label="Phân trang">
                <ul class="flex items-center space-x-1 text-sm">
                    
                    <li>
                        <a href="<?php echo e($orders->appends(request()->query())->url(1)); ?>"
                            class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e($orders->onFirstPage() ? 'bg-gray-600 text-gray-400 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700'); ?> transition-colors">
                            <i class="fas fa-angle-double-left mr-1"></i> Đầu
                        </a>
                    </li>

                    
                    <li>
                        <?php if($orders->onFirstPage()): ?>
                        <span class="flex items-center justify-center px-3 py-2 rounded-md bg-gray-600 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-angle-left mr-1"></i> Trước
                        </span>
                        <?php else: ?>
                        <a href="<?php echo e($orders->previousPageUrl()); ?>" class="flex items-center justify-center px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                            <i class="fas fa-angle-left mr-1"></i> Trước
                        </a>
                        <?php endif; ?>
                    </li>

                    
                    <?php if($orders->lastPage() <= 7): ?>
                        <?php for($i=1; $i <=$orders->lastPage(); $i++): ?>
                        <li>
                            <a href="<?php echo e($orders->url($i)); ?>"
                                class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e($orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600'); ?> transition-colors">
                                <?php echo e($i); ?>

                            </a>
                        </li>
                        <?php endfor; ?>
                        <?php else: ?>
                        
                        <?php for($i = 1; $i <= 2; $i++): ?>
                            <li><a href="<?php echo e($orders->url($i)); ?>" class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e($orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600'); ?> transition-colors"><?php echo e($i); ?></a></li>
                            <?php endfor; ?>

                            
                            <?php if($orders->currentPage() > 3): ?>
                            <li><span class="px-3 py-2 text-gray-400">...</span></li>
                            <?php endif; ?>

                            
                            <?php for($i = max(3, $orders->currentPage() - 1); $i <= min($orders->lastPage() - 2, $orders->currentPage() + 1); $i++): ?>
                                <li>
                                    <a href="<?php echo e($orders->url($i)); ?>"
                                        class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e($orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600'); ?> transition-colors">
                                        <?php echo e($i); ?>

                                    </a>
                                </li>
                                <?php endfor; ?>

                                
                                <?php if($orders->currentPage() < $orders->lastPage() - 2): ?>
                                    <li><span class="px-3 py-2 text-gray-400">...</span></li>
                                    <?php endif; ?>

                                    
                                    <?php for($i = $orders->lastPage() - 1; $i <= $orders->lastPage(); $i++): ?>
                                        <li>
                                            <a href="<?php echo e($orders->url($i)); ?>"
                                                class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e($orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600'); ?> transition-colors">
                                                <?php echo e($i); ?>

                                            </a>
                                        </li>
                                        <?php endfor; ?>
                                        <?php endif; ?>

                                        
                                        <li>
                                            <?php if($orders->hasMorePages()): ?>
                                            <a href="<?php echo e($orders->nextPageUrl()); ?>" class="flex items-center justify-center px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                                                Sau <i class="fas fa-angle-right ml-1"></i>
                                            </a>
                                            <?php else: ?>
                                            <span class="flex items-center justify-center px-3 py-2 rounded-md bg-gray-600 text-gray-400 cursor-not-allowed">
                                                Sau <i class="fas fa-angle-right ml-1"></i>
                                            </span>
                                            <?php endif; ?>
                                        </li>

                                        
                                        <li>
                                            <a href="<?php echo e($orders->appends(request()->query())->url($orders->lastPage())); ?>"
                                                class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e(!$orders->hasMorePages() ? 'bg-gray-600 text-gray-400 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700'); ?> transition-colors">
                                                Cuối <i class="fas fa-angle-double-right ml-1"></i>
                                            </a>
                                        </li>
                </ul>
            </nav>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/reports/index.blade.php ENDPATH**/ ?>
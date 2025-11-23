

<?php $__env->startSection('title', 'Quản Lý Đơn Hàng - Admin Samsung Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-800 p-4 rounded-lg shadow-md mb-4">
    <form method="GET" action="<?php echo e(route('backend.admin.orders.index')); ?>" class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div class="flex flex-col md:flex-row gap-3 flex-1">
            <div class="flex-1">
                <label for="status" class="block text-sm font-medium text-gray-300 mb-2">Trạng Thái</label>
                <select name="status" id="status" class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tất cả trạng thái</option>
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($statusName); ?>" <?php echo e(($status ?? '') == $statusName ? 'selected' : ''); ?>>
                        <?php echo e(ucfirst(str_replace('_', ' ', $statusName))); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="flex-[2]">
                <label for="search" class="block text-sm font-medium text-gray-300 mb-2">Tìm kiếm</label>
                <input type="text" name="search" id="search" value="<?php echo e($search ?? ''); ?>"
                    placeholder="Nhập mã đơn, tên sản phẩm..."
                    class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        <div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200 flex items-center">
                <i class="fas fa-filter mr-2"></i>Lọc
            </button>
        </div>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-8 gap-4 mb-6">
    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="bg-gray-700 p-3 rounded-lg text-center">
        <div class="text-2xl font-bold 
            <?php echo e($status == 'completed' || $status == 'delivered' ? 'text-green-400' : 
               ($status == 'paid' ? 'text-purple-400' : 
               ($status == 'pending' ? 'text-orange-400' : 
               ($status == 'failed' || $status == 'cancelled' ? 'text-red-400' : 
               ($status == 'confirmed' ? 'text-yellow-400' : 'text-blue-400'))))); ?>">
            <?php echo e($statusCounts[$status] ?? 0); ?>

        </div>
        <div class="text-xs text-gray-300 mt-1"><?php echo e(ucfirst(str_replace('_', ' ', $status))); ?></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="bg-gray-800 rounded-lg shadow-md overflow-hidden">
    <div class="p-4 border-b border-gray-700">
        <h2 class="text-lg font-bold text-white">Danh Sách Đơn Hàng</h2>
        <p class="text-sm text-gray-400">Tổng: <?php echo e($orders->total()); ?> đơn hàng</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-20">Mã Đơn</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-64">Sản Phẩm</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-40">Khách Hàng</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-28">Tổng Tiền</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-24">Trạng Thái</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-32">Ngày Tạo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-24">Thao Tác</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider w-32">Hành Động</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-gray-700 transition duration-200">
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-white">#<?php echo e($order->order_code); ?></span>
                    </td>

                    <td class="px-4 py-4">
                        <?php
                        $firstItem = $order->items->first();
                        $remainingItems = $order->items->count() - 1;
                        ?>
                        <?php if($firstItem && $firstItem->product): ?>
                        <div class="flex items-center">
                            <div class="flex-shrink-0" style="width: 50px; height: 50px;">
                                <img style="width: 50px; height: 50px; object-fit: cover;"
                                    class="rounded-md border border-gray-600"
                                    src="<?php echo e($firstItem->product->image ? Storage::url($firstItem->product->image) : asset('images/default-product.jpg')); ?>"
                                    alt="Product">
                            </div>

                            <div class="overflow-hidden" style="margin-left: 20px;">
                                <div class="text-sm font-medium text-white truncate w-40" title="<?php echo e($firstItem->product->product_name); ?>">
                                    <?php echo e($firstItem->product->product_name); ?>

                                </div>
                                <?php if($remainingItems > 0): ?>
                                <div class="text-xs text-gray-400 bg-gray-800 inline-block px-2 py-0.5 rounded border border-gray-600 mt-1">
                                    +<?php echo e($remainingItems); ?> khác
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <span class="text-gray-500 text-xs italic">Sản phẩm đã xóa</span>
                        <?php endif; ?>
                    </td>

                    <td class="px-4 py-4">
                        <div class="text-sm text-gray-300 truncate w-32" title="<?php echo e(optional($order->customer?->user)->first_name ?? 'N/A'); ?> <?php echo e(optional($order->customer?->user)->last_name ?? ''); ?>">
                            <?php echo e(optional($order->customer?->user)->first_name ?? 'N/A'); ?>

                            <?php echo e(optional($order->customer?->user)->last_name ?? ''); ?>

                        </div>
                        <?php if(optional($order->customer)->email): ?>
                        <div class="text-xs text-gray-500 truncate w-32" title="<?php echo e($order->customer->email); ?>"><?php echo e($order->customer->email); ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-green-400 font-medium">
                        <?php echo e(number_format($order->total_amount ?? 0, 0, ',', '.')); ?> ₫
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium
                            <?php echo e($order->status == 'pending' ? 'bg-orange-500' : 
                               ($order->status == 'paid' ? 'bg-purple-500' : 
                               ($order->status == 'failed' ? 'bg-red-500' : 
                               ($order->status == 'confirmed' ? 'bg-yellow-500' : 
                               ($order->status == 'shipped' ? 'bg-blue-500' : 
                               ($order->status == 'delivered' ? 'bg-green-500' : 
                               ($order->status == 'completed' ? 'bg-emerald-500' : 'bg-red-500'))))))); ?> text-white">
                            <?php echo e(ucfirst(str_replace('_', ' ', $order->status))); ?>

                        </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-300">
                        <?php echo e($order->created_at?->format('d/m/Y H:i') ?? 'N/A'); ?>

                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">
                        <?php if($order->status == 'pending' || $order->status == 'paid'): ?>
                        <form action="<?php echo e(route('backend.admin.orders.confirm', $order)); ?>" method="POST" class="inline swal-confirm">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Xác Nhận
                            </button>
                        </form>
                        <?php elseif($order->status === 'confirmed'): ?>
                        <form action="<?php echo e(route('backend.admin.orders.ship', $order)); ?>" method="POST" class="inline swal-confirm">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Giao Hàng
                            </button>
                        </form>
                        <?php elseif($order->status === 'delivered'): ?>
                        <form action="<?php echo e(route('backend.admin.orders.complete', $order)); ?>" method="POST" class="inline swal-confirm">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Hoàn Thành
                            </button>
                        </form>
                        <?php elseif(in_array($order->status, ['pending', 'paid', 'confirmed', 'shipped'])): ?>
                        <form action="<?php echo e(route('backend.admin.orders.cancel', $order)); ?>" method="POST" class="inline swal-confirm">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                Hủy
                            </button>
                        </form>
                        <?php else: ?>
                        <span class="text-gray-400 text-xs italic">--</span>
                        <?php endif; ?>
                    </td>

                    <td class="px-4 py-4 whitespace-nowrap">
                        <div class="flex gap-2">
                            <a href="<?php echo e(route('backend.admin.orders.show', $order)); ?>"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1 rounded transition duration-200"
                                title="Xem chi tiết">
                                Xem
                            </a>
                            <form action="<?php echo e(route('backend.admin.orders.destroy', $order)); ?>" method="POST" class="inline swal-confirm">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded transition duration-200">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-4 opacity-50"></i>
                        <p class="text-lg">Không tìm thấy đơn hàng nào</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <?php if($orders->hasPages()): ?>
    <div class="bg-gray-700 px-4 py-3 border-t border-gray-600">
        <div class="flex justify-end">
            <nav aria-label="Phân trang đơn hàng">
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
                            <li>
                            <a href="<?php echo e($orders->url($i)); ?>"
                                class="flex items-center justify-center px-3 py-2 rounded-md <?php echo e($orders->currentPage() == $i ? 'bg-blue-700 text-white' : 'bg-gray-600 text-white hover:bg-blue-600'); ?> transition-colors">
                                <?php echo e($i); ?>

                            </a>
                            </li>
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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/orders/index.blade.php ENDPATH**/ ?>
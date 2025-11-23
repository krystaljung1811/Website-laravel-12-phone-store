
<?php $__env->startSection('title', $product->product_name . ' - Samsung Shop'); ?>
<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row g-4">
        <!-- Image Gallery Left (col-lg-5 cho cân đối hơn) -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-3 position-relative">
                    <img src="<?php echo e($product->image ? Storage::url($product->image) : asset('images/default-product.jpg')); ?>" class="card-img-top rounded mb-3" alt="<?php echo e($product->product_name); ?>" style="height: 450px; object-fit: cover;">
                    <?php if($product->isOutOfStock): ?>
                    <span class="position-absolute top-0 start-0 badge bg-danger fs-5 m-3 rounded-pill fw-bold" style="z-index: 1;">
                        <i class="fas fa-ban me-1"></i>Hết Hàng
                    </span>
                    <?php endif; ?>
                    <?php if($product->isOnSale || $product->variants->some(fn($v) => $v->is_on_sale)): ?>
                    <span class="position-absolute top-0 end-0 badge bg-danger rounded-pill px-3 py-2 fs-5 fw-bold m-3">Sale</span>
                    <?php endif; ?>
                    <div class="position-absolute bottom-0 end-0 p-2">
                        <span class="badge bg-primary fs-6 rounded-pill px-2 py-1"><?php echo e($product->images->count() + ($product->image ? 1 : 0)); ?> Hình</span>
                    </div>
                </div>
            </div>
            <?php if($product->images->count() > 0): ?>
            <div class="row g-2 mt-3">
                <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-3">
                    <img src="<?php echo e(Storage::url($image->image)); ?>" class="img-thumbnail rounded border-2 border-light cursor-pointer" alt="Thumbnail" style="height: 80px; object-fit: cover;" onclick="document.querySelector('.card-img-top').src = '<?php echo e(Storage::url($image->image)); ?>';">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
        <!-- Product Details Right (col-lg-7) -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h1 class="card-title mb-3 fw-bold text-primary"><?php echo e($product->product_name); ?></h1>
                    <p class="text-muted mb-2 fs-6"><i class="fas fa-barcode text-primary me-1"></i>Mã sản phẩm: <strong><?php echo e($product->product_code); ?></strong></p>
                    <p class="text-muted mb-4 fs-6"><i class="fas fa-tag text-primary me-1"></i>Danh mục: <a href="<?php echo e(route('frontend.categories.show', $product->category)); ?>" class="text-decoration-none fw-semibold"><?php echo e($product->category->category_name); ?></a></p>
                    <!-- Giá (bg-light cho nổi bật) -->
                    <div class="bg-light p-3 rounded mb-4">
                        <?php if($product->variants->count() > 0): ?>
                            <?php
                                $minP = $product->variants->min('final_price');
                                $maxP = $product->variants->max('final_price');
                                $hasSale = $product->variants->some(fn($v) => $v->is_on_sale);
                                $maxDisc = $product->variants->where('is_on_sale', true)->max('discount_percentage') ?? 0;
                                $minFinalVariant = $product->variants->sortBy('final_price')->first();
                                $isMinOnSale = $minFinalVariant && $minFinalVariant->is_on_sale;
                                $minOrig = $isMinOnSale ? $minFinalVariant->original_price : null;
                                $minDisc = $isMinOnSale ? $minFinalVariant->discount_percentage : 0;
                            ?>
                            <div class="d-flex align-items-start flex-column">
                                <?php if($minP == $maxP): ?>
                                    <?php if($isMinOnSale): ?>
                                    <div class="d-flex align-items-baseline mb-1">
                                        <h2 id="mainPrice" class="display-5 text-danger fw-bold mb-0 me-2"><?php echo e(number_format($minP, 0, ',', '.')); ?><small class="d-block d-md-inline"> VNĐ</small></h2>
                                        <small class="text-muted text-decoration-line-through"><?php echo e(number_format($minOrig, 0, ',', '.')); ?> VNĐ</small>
                                    </div>
                                    <span class="badge bg-success">Giảm <?php echo e($minDisc); ?>%</span>
                                    <?php else: ?>
                                    <h2 id="mainPrice" class="display-5 text-primary fw-bold mb-0"><?php echo e(number_format($minP, 0, ',', '.')); ?> <small>VNĐ</small></h2>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <h2 id="mainPrice" class="display-5 text-primary fw-bold mb-0 mb-1">Từ <?php echo e(number_format($minP, 0, ',', '.')); ?> - <?php echo e(number_format($maxP, 0, ',', '.')); ?> <small>VNĐ</small></h2>
                                    <?php if($hasSale): ?>
                                    <span class="badge bg-success">Giảm đến <?php echo e($maxDisc); ?>%</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <?php if($product->promotion_price): ?>
                            <div class="d-flex align-items-baseline mb-1">
                                <h2 id="mainPrice" class="display-5 text-danger fw-bold mb-0 me-2"><?php echo e(number_format($product->promotion_price, 0, ',', '.')); ?> <small class="d-block d-md-inline">VNĐ</small></h2>
                                <small class="text-muted text-decoration-line-through"><?php echo e(number_format($product->price, 0, ',', '.')); ?> VNĐ</small>
                            </div>
                            <span class="badge bg-success">Giảm <?php echo e(number_format((1 - $product->promotion_price / $product->price) * 100, 0)); ?>%</span>
                            <?php else: ?>
                            <h2 id="mainPrice" class="display-5 text-primary fw-bold mb-0"><?php echo e(number_format($product->price, 0, ',', '.')); ?> <small>VNĐ</small></h2>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <!-- Variants Form -->
                    <form action="<?php echo e(route('frontend.cart.store', $product)); ?>" method="POST" class="mb-4 <?php echo e($product->isOutOfStock ? 'opacity-50' : ''); ?>">
                        <?php echo csrf_field(); ?>
                        <?php if($product->isOutOfStock): ?>
                        <div class="alert alert-warning mb-3 border-0">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Sản phẩm tạm thời hết hàng. Vui lòng kiểm tra sau!
                        </div>
                        <?php endif; ?>
                        <?php
                        $uniqueColors = $product->variants->pluck('color')->filter()->unique();
                        $uniqueRams = $product->variants->pluck('ram_gb')->filter()->unique();
                        $hasColors = $uniqueColors->count() > 1;
                        $hasRams = $uniqueRams->count() > 1;
                        $hasVariants = $product->variants->count() > 0;
                        ?>
                        <!-- Variant Selection Row -->
                        <?php if($hasColors || $hasRams): ?>
                        <div class="row g-3 mb-3">
                            <?php if($hasColors): ?>
                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-2">Màu Sắc <span class="text-danger">*</span></label>
                                <div class="d-flex flex-wrap gap-2" role="group">
                                    <?php $__currentLoopData = $uniqueColors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <input type="radio" class="btn-check" name="variant_color" id="color_<?php echo e(Str::slug($color)); ?>" value="<?php echo e($color); ?>" onchange="updateVariant()" <?php echo e($product->isOutOfStock ? 'disabled' : ''); ?>>
                                    <label class="btn btn-outline-primary rounded-pill px-3 py-1" for="color_<?php echo e(Str::slug($color)); ?>"><?php echo e($color); ?></label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if($hasRams): ?>
                            <div class="col-md-<?php echo e($hasColors ? '6' : '12'); ?>">
                                <label class="form-label fw-bold mb-2">Dung Lượng <span class="text-danger">*</span></label>
                                <div class="d-flex flex-wrap gap-2" role="group">
                                    <?php $__currentLoopData = $uniqueRams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ramGb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <input type="radio" class="btn-check" name="variant_ram" id="ram_<?php echo e($ramGb); ?>" value="<?php echo e($ramGb); ?>" onchange="updateVariant()" <?php echo e($product->isOutOfStock ? 'disabled' : ''); ?>>
                                    <label class="btn btn-outline-success rounded-pill px-3 py-1" for="ram_<?php echo e($ramGb); ?>"><?php echo e($ramGb); ?> GB</label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <!-- Quantity & Price/Submit Row -->
                        <div class="row g-3 align-items-end">
                            <!-- Số lượng -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số Lượng <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" id="quantityInput" value="1" min="1" max="<?php echo e($hasVariants ? 0 : ($product->quantity ?? 1)); ?>" class="form-control" <?php echo e($product->isOutOfStock ? 'disabled' : ''); ?>>
                                <small class="text-muted d-block mt-1" id="stockInfo">Còn lại: <?php echo e($product->stockStatus); ?></small>
                            </div>
                            <!-- Giá & Submit -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Giá</label>
                                <div id="priceDisplay" class="h4 fw-bold text-primary mb-3">
                                    <?php if($hasVariants): ?>
                                        <?php $minPD = $product->variants->min('final_price'); $maxPD = $product->variants->max('final_price'); ?>
                                        <?php if($minPD == $maxPD): ?>
                                            <?php echo e(number_format($minPD, 0, ',', '.')); ?> VNĐ
                                        <?php else: ?>
                                            Từ <?php echo e(number_format($minPD, 0, ',', '.')); ?> - <?php echo e(number_format($maxPD, 0, ',', '.')); ?> VNĐ
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php echo e(number_format($product->promotion_price ?? $product->price, 0, ',', '.')); ?> VNĐ
                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="variant_id" id="variantId" value="">
                                <button type="submit" class="btn btn-success btn-lg w-100 <?php echo e($product->isOutOfStock ? 'disabled opacity-50' : ''); ?>" <?php echo e($product->isOutOfStock ? 'disabled title="Sản phẩm hết hàng"' : ''); ?>>
                                    <i class="fas fa-cart-plus me-2"></i><?php echo e($product->isOutOfStock ? 'Hết Hàng' : 'Thêm Vào Giỏ Hàng'); ?>

                                </button>
                            </div>
                        </div>
                    </form>
                    <!-- Wishlist -->
                    <div class="mb-4">
                        <form action="<?php echo e(route('frontend.wishlist.store', $product)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php if(auth()->guard()->check()): ?>
                            <button type="submit" class="btn <?php echo e(Auth::user()->wishlists()->where('product_id', $product->id)->exists() ? 'btn-outline-secondary' : 'btn-outline-danger'); ?> btn-lg w-100 border-2 rounded-pill">
                                <i class="fas fa-heart me-2 <?php echo e(Auth::user()->wishlists()->where('product_id', $product->id)->exists() ? 'text-danger' : ''); ?>"></i>
                                <?php echo e(Auth::user()->wishlists()->where('product_id', $product->id)->exists() ? 'Đã Yêu Thích' : 'Thêm Vào Yêu Thích'); ?>

                            </button>
                            <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-danger btn-lg w-100 border-2 rounded-pill">
                                <i class="fas fa-heart me-2"></i>Đăng Nhập Để Yêu Thích
                            </a>
                            <?php endif; ?>
                        </form>
                    </div>
                    <!-- Rating & Stock (row g-3 cho spacing) -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <h6 class="mb-2 fw-bold"><i class="fas fa-star text-warning me-1"></i>Đánh Giá</h6>
                            <div class="d-flex align-items-center">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?php echo e($i <= ($product->reviews->avg('rating') ?? 0) ? 'text-warning' : 'text-muted'); ?> fs-5"></i>
                                <?php endfor; ?>
                                <span class="ms-2 fw-bold text-warning h6"><?php echo e(number_format($product->reviews->avg('rating') ?? 0, 1)); ?>/5</span>
                                <small class="text-muted ms-2">(<?php echo e($product->reviews->count()); ?> đánh giá)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-2 fw-bold"><i class="fas fa-info-circle text-info me-1"></i>Trạng Thái</h6>
                            <span class="badge <?php echo e($product->isOutOfStock ? 'bg-danger' : 'bg-success'); ?> fs-5 px-3 py-2 rounded-pill">
                                <?php echo e($product->stockStatus); ?>

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Mô Tả Ngắn (nếu có) -->
    <?php if($product->short_description): ?>
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Mô Tả Ngắn</h5>
                    <p class="card-text text-muted lh-lg"><?php echo e($product->short_description); ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <!-- Reviews Section (Card với border-left) -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-start border-primary border-4 mb-4">
                <div class="card-body p-4">
                    <h3 class="card-title mb-4 fw-bold text-primary"><i class="fas fa-comments me-2"></i>Đánh Giá Sản Phẩm</h3>
                    <?php if(auth()->guard()->check()): ?>
                    <div class="card shadow-sm mb-4 border-0">
                        <div class="card-body p-4">
                            <form action="<?php echo e(route('frontend.products.reviews.store', $product)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="row g-3">
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold">Điểm Số <span class="text-danger">*</span></label>
                                        <select name="rating" class="form-select <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                            <option value="">Chọn</option>
                                            <?php for($i = 5; $i >= 1; $i--): ?>
                                            <option value="<?php echo e($i); ?>" <?php echo e(old('rating') == $i ? 'selected' : ''); ?>><?php echo e($i); ?> ★</option>
                                            <?php endfor; ?>
                                        </select>
                                        <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label fw-bold">Bình Luận <span class="text-danger">*</span></label>
                                        <textarea name="comment" class="form-control <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="3" placeholder="Chia sẻ trải nghiệm..." required><?php echo e(old('comment')); ?></textarea>
                                        <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-paper-plane me-2"></i>Gửi Đánh Giá
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info mb-4 border-0">
                        <i class="fas fa-user me-2"></i>Đăng nhập để gửi đánh giá!
                    </div>
                    <?php endif; ?>
                    <?php $__empty_1 = true; $__currentLoopData = $product->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold"><?php echo e($review->customer->user->first_name ?? 'Khách Hàng'); ?> <?php echo e($review->customer->user->last_name ?? ''); ?></h6>
                                    <div class="d-flex mb-1">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo e($i <= $review->rating ? 'text-warning' : 'text-muted'); ?>"></i>
                                            <?php endfor; ?>
                                    </div>
                                </div>
                                <small class="text-muted ms-2"><?php echo e($review->created_at->format('d/m/Y H:i')); ?></small>
                            </div>
                            <p class="card-text text-muted mt-2"><?php echo e($review->comment); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-star fa-3x mb-3 opacity-50"></i>
                        <p class="h6">Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$variantData = $product->variants->map(fn($v) => [
    'id' => $v->id,
    'color' => $v->color,
    'ram_gb' => $v->ram_gb ? (string) $v->ram_gb : null,
    'final_price' => $v->final_price,
    'original_price' => $v->original_price,
    'promotion_price' => $v->promotion_price,
    'quantity' => $v->quantity,
    'is_out_of_stock' => $v->isOutOfStock,
])->toArray();
?>
<script>
    const variants = <?php echo json_encode($variantData); ?>;
    const hasVariants = <?php echo e($hasVariants ? 'true' : 'false'); ?>;
    const originalPrice = <?php echo e($product->price); ?>;
    const promotionPrice = <?php echo e($product->promotion_price ?? 'null'); ?>;
    const hasPromotion = <?php echo e($product->promotion_price ? 'true' : 'false'); ?>;
    const productOutOfStock = <?php echo e($product->isOutOfStock ? 'true' : 'false'); ?>;
    variants.forEach(v => {
        if (v.ram_gb !== null) v.ram_gb = String(v.ram_gb);
    });
    function updateMainPrice(price, original = null, isSale = false) {
        const container = document.querySelector('.bg-light .d-flex');
        if (!container) return;
        let innerHTML = `<div class="d-flex align-items-start flex-column">`;
        if (isSale) {
            innerHTML += `<div class="d-flex align-items-baseline mb-1">
                <h2 class="display-5 text-danger fw-bold mb-0 me-2" id="mainPrice">${new Intl.NumberFormat('vi-VN').format(price)}<small class="d-block d-md-inline"> VNĐ</small></h2>
                <small class="text-muted text-decoration-line-through">${new Intl.NumberFormat('vi-VN').format(original)} VNĐ</small>
            </div>
            <span class="badge bg-success">Giảm ${Math.round((1 - price / original) * 100)}%</span>`;
        } else {
            innerHTML += `<h2 class="display-5 text-primary fw-bold mb-0" id="mainPrice">${new Intl.NumberFormat('vi-VN').format(price)} <small>VNĐ</small></h2>`;
        }
        innerHTML += `</div>`;
        container.innerHTML = innerHTML;
    }
    function updateAvailableOptions(selectedColor, selectedRam) {
        const ramInputs = document.querySelectorAll('input[name="variant_ram"]');
        ramInputs.forEach(input => {
            const ram = String(input.value);
            const available = !selectedColor || variants.some(v => v.color === selectedColor && v.ram_gb === ram && v.quantity > 0);
            input.disabled = !available || productOutOfStock;
            const label = document.querySelector(`label[for="${input.id}"]`);
            if (label) {
                label.style.opacity = (available && !productOutOfStock) ? '1' : '0.5';
                label.style.pointerEvents = (available && !productOutOfStock) ? 'auto' : 'none';
                label.classList.toggle('text-muted', !available || productOutOfStock);
                if (input.checked && (!available || productOutOfStock)) {
                    input.checked = false;
                    updateVariant();
                }
            }
        });
        const colorInputs = document.querySelectorAll('input[name="variant_color"]');
        colorInputs.forEach(input => {
            const color = input.value;
            const available = !selectedRam || variants.some(v => v.color === color && v.ram_gb === selectedRam && v.quantity > 0);
            input.disabled = !available || productOutOfStock;
            const label = document.querySelector(`label[for="${input.id}"]`);
            if (label) {
                label.style.opacity = (available && !productOutOfStock) ? '1' : '0.5';
                label.style.pointerEvents = (available && !productOutOfStock) ? 'auto' : 'none';
                label.classList.toggle('text-muted', !available || productOutOfStock);
                if (input.checked && (!available || productOutOfStock)) {
                    input.checked = false;
                    updateVariant();
                }
            }
        });
    }
    function updateVariant() {
        const selectedColorInput = document.querySelector('input[name="variant_color"]:checked');
        const selectedColor = selectedColorInput ? selectedColorInput.value : null;
        const selectedRamInput = document.querySelector('input[name="variant_ram"]:checked');
        const selectedRam = selectedRamInput ? String(selectedRamInput.value) : null;
        updateAvailableOptions(selectedColor, selectedRam);
        let selectedVariant = null;
        let variantStock = 0;
        if (hasVariants && selectedColor && selectedRam) {
            selectedVariant = variants.find(v => v.color === selectedColor && v.ram_gb === selectedRam);
            if (selectedVariant) variantStock = selectedVariant.quantity;
        }
        const variantIdInput = document.getElementById('variantId');
        const priceDisplay = document.getElementById('priceDisplay');
        const quantityInput = document.getElementById('quantityInput');
        const stockInfo = document.getElementById('stockInfo');
        const submitBtn = document.querySelector('button[type="submit"]');
        if (hasVariants) {
            if (selectedVariant) {
                variantIdInput.value = selectedVariant.id;
                const displayPrice = selectedVariant.final_price;
                const origPrice = selectedVariant.original_price;
                const isSale = selectedVariant.promotion_price && selectedVariant.promotion_price < origPrice;
                priceDisplay.innerHTML = `${new Intl.NumberFormat('vi-VN').format(displayPrice)} VNĐ`;
                updateMainPrice(displayPrice, isSale ? origPrice : null, isSale);
                quantityInput.max = variantStock;
                quantityInput.disabled = variantStock <= 0 || productOutOfStock;
                stockInfo.innerHTML = `Còn lại: ${variantStock > 0 ? variantStock : 'Hết hàng'}`;
                submitBtn.disabled = variantStock <= 0 || productOutOfStock;
                submitBtn.innerHTML = (variantStock <= 0 || productOutOfStock)
                    ? '<i class="fas fa-ban me-2"></i>Hết Hàng'
                    : '<i class="fas fa-cart-plus me-2"></i>Thêm Vào Giỏ Hàng';
                submitBtn.classList.toggle('opacity-50', variantStock <= 0 || productOutOfStock);
            } else {
                variantIdInput.value = '';
                const minP = Math.min(...variants.map(v => v.final_price));
                const maxP = Math.max(...variants.map(v => v.final_price));
                const rangeStr = minP === maxP ? new Intl.NumberFormat('vi-VN').format(minP) : `Từ ${new Intl.NumberFormat('vi-VN').format(minP)} - ${new Intl.NumberFormat('vi-VN').format(maxP)}`;
                priceDisplay.innerHTML = `${rangeStr} VNĐ`;
                quantityInput.max = 0;
                quantityInput.value = 1;
                quantityInput.disabled = true;
                stockInfo.innerHTML = 'Chọn màu và dung lượng để xem tồn kho';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Chọn Biến Thể';
                submitBtn.classList.remove('opacity-50');
            }
        } else {
            variantIdInput.value = '';
            const baseP = promotionPrice || originalPrice;
            const isBaseSale = hasPromotion;
            priceDisplay.innerHTML = `${new Intl.NumberFormat('vi-VN').format(baseP)} VNĐ`;
            updateMainPrice(baseP, isBaseSale ? originalPrice : null, isBaseSale);
            quantityInput.max = <?php echo e($product->quantity ?? 0); ?>;
            quantityInput.disabled = productOutOfStock;
            stockInfo.innerHTML = `Còn lại: <?php echo e($product->stockStatus); ?>`;
            submitBtn.disabled = productOutOfStock;
            submitBtn.innerHTML = productOutOfStock
                ? '<i class="fas fa-ban me-2"></i>Hết Hàng'
                : '<i class="fas fa-cart-plus me-2"></i>Thêm Vào Giỏ Hàng';
            submitBtn.classList.toggle('opacity-50', productOutOfStock);
        }
    }
    document.addEventListener('DOMContentLoaded', updateVariant);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/frontend/products/show.blade.php ENDPATH**/ ?>
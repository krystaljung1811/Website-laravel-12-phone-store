<footer class="bg-dark text-white py-5 mt-4"> <!-- bg-dark thay bg-gray-900 -->
    <div class="container">
        <div class="row g-4"> <!-- row và g-4 thay grid grid-cols-1 md:grid-cols-3 -->
            <div class="col-12 col-md-4"> <!-- col-12 col-md-4 thay grid-cols -->
                <h3 class="h5 fw-bold mb-3">Samsung Shop</h3>
                <p class="text-muted">Cửa hàng điện thoại Samsung chính hãng, giá tốt nhất thị trường.</p>
            </div>
            <div class="col-12 col-md-4">
                <h3 class="h5 fw-bold mb-3">Liên Kết</h3>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?php echo e(route('frontend.home')); ?>" class="text-white text-decoration-none hover-text-primary">Trang chủ</a></li>
                    <li class="mb-2"><a href="<?php echo e(route('frontend.categories.index')); ?>" class="text-white text-decoration-none hover-text-primary">Danh mục</a></li>
                    <li class="mb-2"><a href="<?php echo e(route('frontend.cart.index')); ?>" class="text-white text-decoration-none hover-text-primary">Giỏ hàng</a></li>
                </ul>
            </div>
            <div class="col-12 col-md-4">
                <h3 class="h5 fw-bold mb-3">Liên Hệ</h3>
                <p class="text-muted">Email: <a href="mailto:info@samsungshop.vn" class="text-white text-decoration-none hover-text-primary">info@samsungshop.vn</a></p>
                <p class="text-muted">Phone: <a href="tel:0123456789" class="text-white text-decoration-none hover-text-primary">0123 456 789</a></p>
                <p class="text-muted">Địa chỉ: Hà Nội, Việt Nam</p>
            </div>
        </div>
        <hr class="my-4 border-secondary">
        <p class="text-center text-muted">&copy; <?php echo e(date('Y')); ?> Samsung Shop. All rights reserved.</p>
    </div>
</footer>

<style>
    .hover-text-primary:hover {
        color: #0d6efd !important;
        /* Bootstrap primary color */
    }
</style><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/layouts/partials/footer.blade.php ENDPATH**/ ?>
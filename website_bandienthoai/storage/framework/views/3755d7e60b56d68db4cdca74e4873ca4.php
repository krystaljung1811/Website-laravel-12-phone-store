<aside class="col-md-3 bg-dark text-white p-3">
    <h5 class="text-white mb-4">Admin Menu</h5>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo e(route('backend.admin.dashboard')); ?>">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo e(route('backend.products.index')); ?>">Sản phẩm</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo e(route('backend.admin.users.index')); ?>">Quản lý Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo e(route('backend.admin.roles.index')); ?>">Quản lý Roles</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo e(route('backend.admin.permissions.index')); ?>">Quản lý Permissions</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Đăng xuất</a>
        </li>
    </ul>
    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
</aside><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/layouts/partials/sidebar.blade.php ENDPATH**/ ?>
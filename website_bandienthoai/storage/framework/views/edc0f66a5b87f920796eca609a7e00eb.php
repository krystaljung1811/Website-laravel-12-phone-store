<!DOCTYPE html>
<html lang="vi" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin - Samsung Shop'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
    <!-- CSS Override cho CKEditor Dark (fallback nếu không load) -->
    <style>
        .ck-editor__editable {
            background: #374151 !important;
            color: white !important;
            min-height: 200px;
            border: 1px solid #4b5563 !important;
        }

        .ck-editor__editable_inline {
            background: #374151 !important;
            color: white !important;
        }

        textarea#editor {
            background: #374151 !important;
            color: white !important;
            border: 1px solid #4b5563 !important;
            min-height: 200px;
            width: 100%;
            padding: 8px;
            font-family: inherit;
        }

        .ck {
            /* Dark toolbar nếu load */
            background: #1f2937 !important;
            color: white !important;
        }

        .ck.ck-toolbar {
            background: #1f2937 !important;
            border-bottom: 1px solid #4b5563 !important;
        }
    </style>
    <script src="https://unpkg.com/@ckeditor/ckeditor5-build-classic@42.0.2/build/ckeditor.js"></script>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="bg-gray-900 text-white min-h-screen">
    <!-- Header Admin: Đơn giản, không search/cart -->
    <nav class="bg-gray-800 shadow-lg border-b border-gray-700">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <a href="<?php echo e(route('backend.admin.dashboard')); ?>" class="text-xl font-bold text-white">
                    <i class="fas fa-cogs me-2"></i>Samsung Shop Admin
                </a>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300">Chào, <?php echo e(Auth::user()->username ?? Auth::user()->username); ?>!</span>
                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-white hover:text-red-300 flex items-center">
                        <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main: Sidebar + Content -->
    <div class="flex">
        <!-- Sidebar: Chỉ menu quản lý, dark -->
        <aside class="w-64 bg-gray-800 h-[calc(100vh-80px)] overflow-y-auto p-4 border-r border-gray-700">
            <ul class="space-y-2">
                <li><a href="<?php echo e(route('backend.admin.dashboard')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>

                <?php if(Auth::user()->hasRole('administrator')): ?>
                <li><a href="<?php echo e(route('backend.admin.users.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-users me-2"></i>Users</a></li>
                <li><a href="<?php echo e(route('backend.admin.roles.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-user-tag me-2"></i>Roles</a></li>
                <li><a href="<?php echo e(route('backend.admin.permissions.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-key me-2"></i>Permissions</a></li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('products-view')): ?>
                <li><a href="<?php echo e(route('backend.products.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-box me-2"></i>Sản Phẩm</a></li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('categories-view')): ?>
                <li><a href="<?php echo e(route('backend.admin.categories.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-tags me-2"></i>Danh Mục</a></li>
                <?php endif; ?>

                <?php if(Auth::user()->hasRole('administrator')): ?>
                <li><a href="<?php echo e(route('backend.admin.suppliers.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-truck me-2"></i>Nhà Cung Cấp</a></li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('news-view')): ?>
                <li><a href="<?php echo e(route('backend.admin.news.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-newspaper me-2"></i>Tin Tức</a></li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('orders-view')): ?>
                <li><a href="<?php echo e(route('backend.admin.orders.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-shopping-bag me-2"></i>Đơn Hàng</a></li>
                <?php endif; ?>

                <?php if(Auth::user()->hasRole('administrator')): ?>
                <li><a href="<?php echo e(route('backend.admin.vouchers.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-ticket-alt me-2"></i>Vouchers</a></li>
                <li><a href="<?php echo e(route('backend.admin.orders.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-shopping-bag me-2"></i>Đơn Hàng</a></li>
                <li><a href="<?php echo e(route('backend.admin.reviews.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-star me-2"></i>Đánh Giá</a></li>
                <li><a href="<?php echo e(route('backend.admin.reports.index')); ?>" class="flex items-center py-2 px-4 rounded hover:bg-gray-700 text-white"><i class="fas fa-chart-pie me-2"></i>Báo Cáo</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <!-- Content: White/dark hybrid cho dễ đọc -->
        <main class="flex-1 p-6 bg-gray-900">
            <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show bg-green-900 border-green-600 text-white" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show bg-red-900 border-red-600 text-white" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
            <div class="alert alert-danger bg-red-900 border-red-600 text-white">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Scripts chung -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Global SweetAlert for All Confirmations (delete + confirm/ship/complete/cancel) -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            $(document).on('submit', 'form', function(e) {
                const $form = $(this);

                // 🔹 Chỉ áp dụng SweetAlert cho form có class swal-delete hoặc swal-confirm
                if (!$form.hasClass('swal-delete') && !$form.hasClass('swal-confirm')) {
                    return true; // không chặn form khác (như form cập nhật)
                }

                e.preventDefault(); // tạm thời chặn gửi form

                const isDelete = $form.hasClass('swal-delete');
                const title = isDelete ? 'Bạn có chắc chắn muốn xóa?' : 'Xác nhận hành động?';
                const text = isDelete ? 'Hành động này không thể hoàn tác!' : 'Bạn có chắc muốn tiếp tục không?';
                const icon = isDelete ? 'warning' : 'question';
                const confirmBtnText = isDelete ? 'Xóa' : 'Xác nhận';
                const confirmBtnColor = isDelete ? '#d33' : '#3085d6';

                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonColor: confirmBtnColor,
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: confirmBtnText,
                    cancelButtonText: 'Hủy',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        e.target.submit(); // ✅ chỉ submit sau khi xác nhận
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // ==== Custom Validation Methods ====
            $.validator.addMethod("noSpace", function(value, element) {
                return value.trim().length > 0;
            }, "Không được để trống hoặc chỉ có khoảng trắng");

            $.validator.addMethod("onlyLetters", function(value, element) {
                return this.optional(element) || /^[A-Za-zÀ-ỹ\s]+$/u.test(value.trim());
            }, "Chỉ được nhập ký tự chữ cái");

            $.validator.addMethod("validEmail", function(value, element) {
                return /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(value.trim());
            }, "Email không hợp lệ");

            $.validator.addMethod("noHTML", function(value, element) {
                return !/<[a-z][\s\S]*>/i.test(value);
            }, "Không được chứa thẻ HTML");
            $.validator.addMethod("noSpecialChars", function(value, element) {
                return this.optional(element) || /^[a-zA-Z0-9_\-\s]+$/.test(value);
            }, "Không được chứa ký tự đặc biệt");
            // không được chứa khoảng trắng ở bất kỳ vị trí nào
            jQuery.validator.addMethod("noWhitespace", function(value, element) {
                return this.optional(element) || !/\s/.test(value);
            }, "Không được chứa khoảng trắng");
            // ==== Default Settings ====
            $.validator.setDefaults({
                errorElement: "p",
                errorClass: "text-red-500 text-sm mt-1",
                highlight: function(element) {
                    $(element).addClass("border-red-500");
                },
                unhighlight: function(element) {
                    $(element).removeClass("border-red-500");
                }
            });

            // ==== Global Auto-Trim on Submit ====
            $(document).on("submit", "form", function() {
                $(this).find("input[type='text'], input[type='email']").each(function() {
                    $(this).val($(this).val().trim());
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // ==== Dịch toàn bộ message mặc định của jQuery Validate sang tiếng Việt ====
            $.extend($.validator.messages, {
                required: "Vui lòng nhập thông tin này",
                remote: "Vui lòng sửa thông tin này",
                email: "Vui lòng nhập địa chỉ email hợp lệ",
                url: "Vui lòng nhập URL hợp lệ",
                date: "Vui lòng nhập ngày hợp lệ",
                dateISO: "Vui lòng nhập ngày hợp lệ (ISO)",
                number: "Vui lòng nhập số hợp lệ",
                digits: "Vui lòng chỉ nhập chữ số",
                equalTo: "Giá trị không khớp",
                maxlength: $.validator.format("Vui lòng không nhập quá {0} ký tự"),
                minlength: $.validator.format("Vui lòng nhập ít nhất {0} ký tự"),
                rangelength: $.validator.format("Độ dài phải từ {0} đến {1} ký tự"),
                range: $.validator.format("Vui lòng nhập giá trị từ {0} đến {1}"),
                max: $.validator.format("Vui lòng nhập giá trị nhỏ hơn hoặc bằng {0}"),
                min: $.validator.format("Vui lòng nhập giá trị lớn hơn hoặc bằng {0}")
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Tìm tất cả input, select, textarea có thuộc tính required
            document.querySelectorAll("input[required], select[required], textarea[required]").forEach(function(el) {
                // Tìm label gần nhất đứng trước phần tử input/select đó
                const label = el.closest("div")?.querySelector("label");

                // Nếu tìm được label và label chưa có dấu *
                if (label && !label.querySelector(".required-star")) {
                    const star = document.createElement("span");
                    star.textContent = " *";
                    star.classList.add("required-star");
                    star.style.color = "#f87171"; // đỏ nhạt
                    star.style.fontWeight = "bold";
                    label.appendChild(star);
                }
            });
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
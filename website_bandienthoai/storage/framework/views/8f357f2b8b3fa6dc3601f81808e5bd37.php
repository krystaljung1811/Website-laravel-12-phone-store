<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Samsung Shop - Điện Thoại Chính Hãng'); ?></title>

    <!-- Bootstrap CSS từ CDN (ignore warning Edge nếu có) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">

    <!-- Font Awesome cho icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- ✅ THÊM MỚI: CSRF Token cho AJAX (Laravel - BẮT BUỘC) -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- Custom CSS nếu có -->
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
    <?php echo $__env->make('layouts.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="flex-grow-1 container py-4">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('layouts.partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- jQuery 3.7 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery Validation -->
    <script src="<?php echo e(asset('vendor/jquery-validation/dist/jquery.validate.min.js')); ?>"></script>
    <script src="<?php echo e(asset('vendor/jquery-validation/dist/additional-methods.min.js')); ?>"></script>

    <script src="<?php echo e(asset('vendor/jquery-validation/dist/localization/messages_vi.min.js')); ?>"></script>

    <!-- jQuery Validation Script Chung -->
    <script>
        $(document).ready(function() {

            // ✅ Rule: không cho phép toàn khoảng trắng
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value.trim().length > 0;
            }, "Vui lòng nhập thông tin hợp lệ");

            // ✅ Rule: chỉ cho phép chữ cái (kể cả có dấu tiếng Việt)
            jQuery.validator.addMethod("onlyLetters", function(value, element) {
                return this.optional(element) || /^[A-Za-zÀ-ỹ\s]+$/u.test(value.trim());
            }, "Chỉ được nhập ký tự chữ cái");

            // ✅ Rule: kiểm tra định dạng email hợp lệ (chuẩn RFC)
            jQuery.validator.addMethod("validEmail", function(value, element) {
                if (this.optional(element)) return true;
                // Regex kiểm tra email chuẩn, không chứa ký tự đặc biệt sai
                return /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(value.trim());
            }, "Email không hợp lệ");

            // ✅ Rule: kiểm tra không chứa thẻ HTML
            jQuery.validator.addMethod("noHTML", function(value, element) {
                return this.optional(element) || !/<[a-z][\s\S]*>/i.test(value);
            }, "Không được chứa thẻ HTML");
            // không được chứa khoảng trắng ở bất kỳ vị trí nào
            jQuery.validator.addMethod("noWhitespace", function(value, element) {
                return this.optional(element) || !/\s/.test(value);
            }, "Không được chứa khoảng trắng");

            // ✅ Validate form đăng ký
            $("#register-form").validate({
                rules: {
                    first_name: {
                        required: true,
                        noSpace: true,
                        onlyLetters: true,
                        minlength: 1,
                        maxlength: 50
                    },
                    last_name: {
                        required: true,
                        noSpace: true,
                        onlyLetters: true,
                        minlength: 1,
                        maxlength: 100
                    },
                    username: {
                        required: true,
                        noSpace: true,
                        minlength: 3,
                        maxlength: 100
                    },
                    email: {
                        required: true,
                        email: true,
                        validEmail: true,
                        noSpace: true,
                        noHTML: true
                    },
                    password: {
                        required: true,
                        minlength: 8,
                        noWhitespace: true,
                        maxlength: 100
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: "#password",
                        noSpace: true,
                    }
                },
                messages: {
                    first_name: {
                        required: "Vui lòng nhập họ",
                        noSpace: "Vui lòng không được chỉ nhập khoảng trắng",
                        onlyLetters: "Vui lòng nhập họ chỉ được chứa ký tự chữ cái",
                        minlength: "Vui lòng nhập họ ít nhất 1 ký tự",
                        maxlength: "Vui lòng nhập họ cần ít hơn 50 ký tự"
                    },
                    last_name: {
                        required: "Vui lòng nhập tên",
                        noSpace: "Vui lòng không được chỉ nhập khoảng trắng",
                        onlyLetters: "Vui lòng nhập tên chỉ được chứa ký tự chữ cái",
                        minlength: "Tên ít nhất 1 ký tự",
                        maxlength: "Vui lòng nhập tên cần ít hơn 100 ký tự"
                    },
                    username: {
                        required: "Vui lòng nhập username",
                        noSpace: "Vui lòng không được chỉ nhập khoảng trắng",
                        minlength: "Vui lòng nhập username ít nhất 3 ký tự",
                        maxlength: "Vui lòng nhập username cần ít hơn 100 ký tự"
                    },
                    email: {
                        required: "Vui lòng nhập email",
                        email: "Email không hợp lệ",
                        validEmail: "Email không hợp lệ, vui lòng nhập đúng định dạng",
                        noSpace: "Vui lòng không được chỉ nhập khoảng trắng",
                        noHTML: "Không được chứa thẻ HTML trong email"
                    },
                    password: {
                        required: "Vui lòng nhập mật khẩu",
                        minlength: "Vui lòng nhập mật khẩu ít nhất 8 ký tự",
                        maxlength: "Vui lòng nhập mật khẩu cần ít hơn 100 ký tự",
                        noWhitespace: "Vui lòng nhập mật khẩu không được chứa khoảng trắng"
                    },
                    password_confirmation: {
                        required: "Vui lòng nhập xác nhận mật khẩu",
                        equalTo: "Mật khẩu không khớp",
                        noWhitespace: "Vui lòng không được chỉ nhập khoảng trắng"
                    }
                },
                errorElement: "span",
                errorClass: "text-danger small"
            });
            $("#login-form").validate({
                rules: {
                    email: {
                        required: true,
                        email: true,
                        validEmail: true,
                        noSpace: true,
                    },
                    password: {
                        required: true,
                        minlength: 8,
                        noWhitespace: true,
                        maxlength: 100
                    }
                },
                messages: {
                    email: {
                        required: "Vui lòng nhập email",
                        email: "Email không hợp lệ",
                        validEmail: "Email không hợp lệ, vui lòng nhập đúng định dạng",
                        noSpace: "Vui lòng không được chỉ nhập khoảng trắng",
                    },
                    password: {
                        required: "Vui lòng nhập mật khẩu",
                        minlength: "Vui lòng nhập mật khẩu ít nhất 8 ký tự",
                        maxlength: "Vui lòng nhập mật khẩu cần ít hơn 100 ký tự",
                        noWhitespace: "Vui lòng nhập mật khẩu không được chứa nhập khoảng trắng"
                    }
                },
                errorElement: "span",
                errorClass: "text-danger small"
            });

            // ✅ Trim text khi submit
            $("form").on("submit", function() {
                $(this).find("input[type='text'], input[type='email']").each(function() {
                    $(this).val($(this).val().trim());
                });
            });
        });
    </script>


    <!-- ✅ Thêm dấu * cho label required -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll("label[for]").forEach(function(label) {
                const inputId = label.getAttribute("for");
                const input = document.getElementById(inputId);
                if (input && input.hasAttribute("required")) {
                    const star = document.createElement("span");
                    star.textContent = " *";
                    star.classList.add("text-danger");
                    label.appendChild(star);
                }
            });
        });
    </script>
    <script>
        $(document).on('submit', 'form.swal-delete', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Bạn có chắc?',
                text: 'Hành động này không thể hoàn tác!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Xóa',
                cancelButtonText: 'Hủy',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        });
    </script>
    <script>
        $(document).on('submit', 'form.swal-confirm', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Xác nhận đã nhận hàng?',
                text: 'Bạn có chắc chắn rằng bạn đã nhận được đơn hàng này chưa?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Có, tôi đã nhận',
                cancelButtonText: 'Hủy',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
            return false;
        });

        // Kích hoạt tooltip Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/layouts/master.blade.php ENDPATH**/ ?>
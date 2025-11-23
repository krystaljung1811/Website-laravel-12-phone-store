<!DOCTYPE html>
<html>

<head>
    <title>Mật Khẩu Tạm Thời - Samsung Shop</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f4f4f4; padding: 20px;">
        <h2 style="color: #333;">Chào <?php echo e($user->first_name ?? $user->username); ?>,</h2>
        <p>Bạn đã yêu cầu đặt lại mật khẩu. Đây là mật khẩu tạm thời để đăng nhập:</p>
        <div style="background-color: #fff; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;">
            <strong>Mật khẩu tạm: <?php echo e($tempPassword); ?></strong>
        </div>
        <p>Sau khi đăng nhập, vui lòng đổi mật khẩu ngay tại <a href="<?php echo e(route('frontend.my-account.edit')); ?>" style="color: #007bff;">tài khoản của bạn</a>.</p>
        <p>Nếu bạn không yêu cầu, vui lòng bỏ qua email này.</p>
        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
        <p>Trân trọng,<br>Đội ngũ Samsung Shop</p>
        <p style="font-size: 12px; color: #666;">Email này được gửi tự động. Vui lòng không trả lời.</p>
    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/emails/forgot-password.blade.php ENDPATH**/ ?>


<?php $__env->startSection('content'); ?>
<div style="display:flex;align-items:center;justify-content:center;padding:48px 12px;">
    <div style="max-width:720px;width:100%;background:#fff;border-radius:12px;padding:28px;box-shadow:0 8px 24px rgba(16,24,40,.06);text-align:center;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial;">
        <div style="width:72px;height:72px;margin:0 auto;border-radius:16px;background:#10b981;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:22px">✓</div>
        <h1 style="margin-top:18px;font-size:22px;color:#0f172a">Xác thực email thành công</h1>
        <p style="color:#475569;margin-top:12px">Cảm ơn bạn — tài khoản của bạn đã được kích hoạt. Bây giờ bạn có thể đăng nhập và bắt đầu sử dụng dịch vụ.</p>
        <div style="margin-top:18px"><a href="<?php echo e(route('login')); ?>" style="background:#0d6efd;color:#fff;padding:12px 20px;border-radius:10px;text-decoration:none;font-weight:600">Đăng nhập</a></div>
        <p style="margin-top:18px;color:#94a3b8;font-size:13px">Nếu bạn gặp sự cố, liên hệ bộ phận hỗ trợ của chúng tôi.</p>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/auth/verified.blade.php ENDPATH**/ ?>
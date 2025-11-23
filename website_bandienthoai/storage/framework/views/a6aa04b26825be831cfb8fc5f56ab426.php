<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Xác thực email — Samsung Shop</title>
    <style>
        /* Simple, email-friendly styles */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            margin: 0;
            padding: 0;
            background: #f4f6f8;
            color: #333
        }

        .wrap {
            max-width: 680px;
            margin: 0 auto;
            padding: 24px
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(16, 24, 40, .08)
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand .logo {
            width: 48px;
            height: 48px;
            background: #0d6efd;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-weight: 700
        }

        h1 {
            font-size: 20px;
            margin: 14px 0
        }

        p {
            margin: 10px 0;
            color: #444
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600
        }

        .muted {
            color: #6b7280;
            font-size: 13px
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 18px
        }

        @media (max-width:420px) {
            .wrap {
                padding: 12px
            }

            .card {
                padding: 18px
            }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="card">
            <div class="brand">
                <div class="logo">SS</div>
                <div>
                    <div class="muted">Samsung Shop</div>
                    <strong>Xác thực email</strong>
                </div>
            </div>

            <h1>Xin chào <?php echo e($user->username ?? ($user->first_name ?? '')); ?> <?php echo e($user->last_name ?? ''); ?>,</h1>

            <p>Cảm ơn bạn đã tạo tài khoản. Nhấn nút dưới đây để xác thực email và hoàn tất việc đăng ký.</p>

            <p style="text-align:center; margin:22px 0">
                <a href="<?php echo e($verificationUrl); ?>" class="btn">Xác thực email</a>
            </p>

            <p class="muted">Nếu nút trên không hoạt động, sao chép đường dẫn bên dưới và dán vào trình duyệt của bạn:</p>
            <p class="muted" style="word-break:break-all"><a href="<?php echo e($verificationUrl); ?>"><?php echo e($verificationUrl); ?></a></p>

            <p class="muted">Link này có hiệu lực trong 24 giờ.</p>

            <div class="footer">&copy; <?php echo e(date('Y')); ?> Samsung Shop — Nếu bạn không tạo tài khoản này, vui lòng bỏ qua email.</div>
        </div>
    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/emails/verify.blade.php ENDPATH**/ ?>
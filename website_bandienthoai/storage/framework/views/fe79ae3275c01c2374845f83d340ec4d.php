<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Báo Cáo Kết Quả Kinh Doanh - Samsung Shop</title>
    <style>
        @page {
            margin: 20mm;
            size: A4;
            @bottom-center {
                content: "Trang " counter(page) " / " counter(pages);
                font-size: 8pt;
                color: #9ca3af;
                border-top: 1pt solid #e5e7eb;
                padding-top: 5mm;
            }
        }

        body {
             font-family: "DejaVu Sans", sans-serif !important;
            color: #2d3748;
            line-height: 1.5;
            font-size: 11pt;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 170mm;
            margin: 0 auto;
        }

        /* Header - Trang trọng hơn */
        .header {
            text-align: center;
            margin-bottom: 20mm;
            padding: 15mm 0;
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 3pt solid #1e40af;
            box-shadow: 0 4pt 12pt rgba(0, 0, 0, 0.1);
        }

        .header img {
            width: 50mm;
            height: auto;
            margin-bottom: 8mm;
            border-radius: 50%;
            box-shadow: 0 2pt 8pt rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 24pt;
            margin: 0 0 5mm 0;
            font-weight: 800;
            color: #1e40af;
            letter-spacing: 1pt;
            text-transform: uppercase;
        }

        .header .subtitle {
            font-size: 12pt;
            color: #64748b;
            margin: 0 0 3mm 0;
            font-weight: 500;
        }

        .header .details {
            font-size: 10pt;
            color: #9ca3af;
            margin: 0;
            line-height: 1.6;
        }

        /* Meta thông tin báo cáo */
        .report-meta {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15mm;
            padding: 12mm;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 12px;
            border: 2pt solid #3b82f6;
            box-shadow: 0 4pt 12pt rgba(59, 130, 246, 0.1);
        }

        .report-meta h2 {
            margin: 0;
            font-size: 18pt;
            color: #1e40af;
            font-weight: 700;
            letter-spacing: 0.5pt;
        }

        .period {
            font-size: 10pt;
            color: #64748b;
            text-align: right;
            background: white;
            padding: 8mm;
            border-radius: 8px;
            border-left: 3pt solid #10b981;
            box-shadow: 0 2pt 4pt rgba(0, 0, 0, 0.05);
        }

        .period strong {
            color: #1e40af;
            display: block;
            margin-bottom: 2mm;
        }

        /* Thống kê chính - Mở rộng thành grid chuyên nghiệp */
        .executive-summary {
            margin-bottom: 20mm;
            padding: 0;
        }

        .summary-title {
            font-size: 16pt;
            color: #1e40af;
            font-weight: 700;
            margin-bottom: 10mm;
            text-align: center;
            border-bottom: 2pt solid #3b82f6;
            padding-bottom: 5mm;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80mm, 1fr));
            gap: 10mm;
            margin-bottom: 15mm;
        }

        .stat-card {
            background: white;
            padding: 15mm;
            border-radius: 12px;
            box-shadow: 0 4pt 12pt rgba(0, 0, 0, 0.08);
            border: 1pt solid #e5e7eb;
            text-align: center;
            transition: box-shadow 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 6pt 20pt rgba(0, 0, 0, 0.12);
        }

        .stat-card.revenue {
            border-top: 3pt solid #3b82f6;
        }

        .stat-card.orders {
            border-top: 3pt solid #f59e0b;
        }

        .stat-content h3 {
            margin: 0 0 4mm 0;
            font-size: 12pt;
            color: #64748b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }

        .stat-content .value {
            font-size: 22pt;
            font-weight: 800;
            color: #1e40af;
            margin: 0 0 2mm 0;
        }

        .stat-content .subtext {
            font-size: 9pt;
            color: #9ca3af;
            margin: 0;
            font-style: italic;
        }

        /* Bảng dữ liệu - Chuyên nghiệp hơn */
        .data-section {
            margin-bottom: 20mm;
        }

        .data-title {
            font-size: 16pt;
            color: #1e40af;
            font-weight: 700;
            margin-bottom: 10mm;
            text-align: center;
            border-bottom: 2pt solid #10b981;
            padding-bottom: 5mm;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4pt 12pt rgba(0, 0, 0, 0.08);
            margin-bottom: 10mm;
        }

        th,
        td {
            padding: 8mm 6mm;
            text-align: left;
            border-bottom: 1pt solid #e5e7eb;
        }

        th {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: #1e40af;
            font-weight: 700;
            font-size: 10pt;
            text-transform: uppercase;
            letter-spacing: 1pt;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        tr:hover {
            background: #eff6ff;
        }

        td {
            font-size: 10pt;
            color: #374151;
        }

        .status-badge {
            display: inline-block;
            padding: 3mm 8mm;
            border-radius: 25px;
            font-size: 9pt;
            font-weight: 600;
            text-transform: capitalize;
            box-shadow: 0 1pt 3pt rgba(0, 0, 0, 0.1);
        }

        .status-pending { background: #fef3c7; color: #d97706; border: 1pt solid #f59e0b; }
        .status-paid { background: #dbeafe; color: #1d4ed8; border: 1pt solid #3b82f6; }
        .status-failed { background: #fecaca; color: #dc2626; border: 1pt solid #ef4444; }
        .status-confirmed { background: #fef3c7; color: #d97706; border: 1pt solid #f59e0b; }
        .status-shipped { background: #dbeafe; color: #1d4ed8; border: 1pt solid #3b82f6; }
        .status-delivered { background: #d1fae5; color: #059669; border: 1pt solid #10b981; }
        .status-completed { background: #d1fae5; color: #059669; border: 1pt solid #10b981; }

        .no-data {
            text-align: center;
            padding: 25mm;
            color: #9ca3af;
            font-style: italic;
            font-size: 12pt;
        }

        /* Phần kết thúc - Chữ ký trang trọng */
        .signature-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 25mm;
            padding: 15mm;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 12px;
            border-top: 3pt solid #1e40af;
            box-shadow: 0 -4pt 12pt rgba(0, 0, 0, 0.05);
        }

        .signature {
            text-align: center;
            width: 100mm;
            border: 1pt solid #e5e7eb;
            padding: 10mm;
            background: white;
            border-radius: 8px;
        }

        .signature p {
            margin: 3mm 0;
            font-size: 10pt;
            color: #64748b;
            font-weight: 500;
        }

        .signature .line {
            border-bottom: 2pt solid #1e40af;
            margin: 8mm 0;
            width: 60mm;
        }

        .signature .name {
            font-weight: 700;
            color: #1e40af;
            margin: 2mm 0;
            font-size: 11pt;
        }

        .signature .position {
            color: #9ca3af;
            font-style: italic;
            margin: 0;
        }

        .footer {
            margin-top: 15mm;
            padding-top: 10mm;
            border-top: 2pt solid #e5e7eb;
            text-align: center;
            font-size: 9pt;
            color: #9ca3af;
            line-height: 1.6;
        }

        .footer p {
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header trang trọng -->
        <div class="header">
            <img src="<?php echo e(public_path('images/company-logo.png')); ?>" alt="Samsung Shop Logo" onerror="this.src='https://via.placeholder.com/200x200/1e40af/ffffff?text=Samsung+Shop';">
            <h1>Samsung Shop</h1>
            <p class="subtitle">Báo Cáo Kết Quả Kinh Doanh</p>
            <p class="details">Công ty TNHH Samsung Việt Nam</p>
            <p class="details">Địa chỉ: 123 Điện Biên Phủ, Quận 3, TP. Hồ Chí Minh</p>
            <p class="details">Email: info@samsung.vn | Điện thoại: 0909-123-456 | Website: www.samsungshop.vn</p>
        </div>

        <!-- Meta báo cáo -->
        <div class="report-meta">
            <h2>Tóm Tắt Điều Hành</h2>
            <div class="period">
                <strong>Kỳ Báo Cáo:</strong><br>
                <?php echo e(\Carbon\Carbon::parse($fromDate)->format('d/m/Y')); ?> - <?php echo e(\Carbon\Carbon::parse($toDate)->format('d/m/Y')); ?>

            </div>
        </div>

        <!-- Executive Summary -->
        <div class="executive-summary">
            <h3 class="summary-title">Chỉ Số Chính</h3>
            <div class="stats-grid">
                <div class="stat-card revenue">
                    <div class="stat-content">
                        <h3>Doanh Thu Thuần</h3>
                        <p class="value"><?php echo e(number_format($revenue, 0, ',', '.')); ?> VNĐ</p>
                        <p class="subtext">Từ các đơn hàng đã thanh toán (Paid+)</p>
                    </div>
                </div>
                <div class="stat-card orders">
                    <div class="stat-content">
                        <h3>Tổng Số Đơn Hàng</h3>
                        <p class="value"><?php echo e(number_format($ordersCount, 0, ',', '.')); ?></p>
                        <p class="subtext">Tất cả trạng thái trong kỳ báo cáo</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng chi tiết -->
        <div class="data-section">
            <h3 class="data-title">Chi Tiết Đơn Hàng</h3>
            <table>
                <thead>
                    <tr>
                        <th>Mã Đơn</th>
                        <th>Khách Hàng</th>
                        <th>Tổng Tiền</th>
                        <th>Trạng Thái</th>
                        <th>Ngày Đặt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong>#<?php echo e($order->order_code); ?></strong></td>
                        <td><?php echo e($order->customer->user->first_name ?? ''); ?> <?php echo e($order->customer->user->last_name ?? ''); ?></td>
                        <td><strong><?php echo e(number_format($order->total_amount, 0, ',', '.')); ?> VNĐ</strong></td>
                        <td><span class="status-badge status-<?php echo e($order->status); ?>"><?php echo e(ucfirst($order->status)); ?></span></td>
                        <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="no-data">Không có đơn hàng trong khoảng thời gian này.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Chữ ký trang trọng -->
        <div class="signature-section">
            <div class="signature">
                <p>Người Lập Báo Cáo</p>
                <div class="line"></div>
                <p class="name">Nguyễn Văn A</p>
                <p class="position">Chức vụ: Quản Lý Kinh Doanh</p>
                <p>Ngày: <?php echo e(date('d/m/Y')); ?></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>© 2025 Samsung Shop. Tất cả quyền được bảo lưu. Báo cáo được tạo tự động theo Thông tư 133 & 200.</p>
            <p>Báo cáo này là tài liệu nội bộ, chỉ sử dụng cho mục đích quản lý kinh doanh.</p>
        </div>
    </div>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_bandienthoai\resources\views/backend/admin/reports/pdf.blade.php ENDPATH**/ ?>
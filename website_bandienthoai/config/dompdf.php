<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    |
    | Các giá trị cấu hình mặc định cho DomPDF.
    | Cho phép hiển thị tiếng Việt bằng font DejaVu Sans.
    |
    */

    'show_warnings' => false,
    'public_path' => null,
    'convert_entities' => true,

    'options' => [
        // Thư mục lưu font và cache font
        'font_dir' => storage_path('fonts'),
        'font_cache' => storage_path('fonts'),

        // Thư mục tạm (đảm bảo có quyền ghi)
        'temp_dir' => sys_get_temp_dir(),

        // Giới hạn truy cập file
        'chroot' => realpath(base_path()),

        'allowed_protocols' => [
            'data://' => ['rules' => []],
            'file://' => ['rules' => []],
            'http://' => ['rules' => []],
            'https://' => ['rules' => []],
        ],

        // Không cần ghi log
        'log_output_file' => null,

        // Không cần subset font (tùy chọn)
        'enable_font_subsetting' => false,

        // Backend PDF
        'pdf_backend' => 'CPDF',

        // Loại hiển thị
        'default_media_type' => 'screen',

        // Kích thước giấy
        'default_paper_size' => 'a4',

        // Hướng giấy
        'default_paper_orientation' => 'portrait',

        // ⚡ Font mặc định hỗ trợ tiếng Việt
        'default_font' => 'DejaVu Sans',

        // DPI
        'dpi' => 96,

        // Bảo mật
        'enable_php' => false,
        'enable_javascript' => true,

        // Bật tải file CSS, hình ảnh từ xa (nếu có logo online)
        'enable_remote' => true,

        // Cho phép tất cả host (hoặc bạn có thể giới hạn lại)
        'allowed_remote_hosts' => null,

        // Tỷ lệ chiều cao font
        'font_height_ratio' => 1.1,

        // Luôn bật HTML5 parser
        'enable_html5_parser' => true,
    ],
];

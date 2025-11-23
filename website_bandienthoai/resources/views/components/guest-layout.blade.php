<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Local Bootstrap CSS (tránh CDN block) -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Local Font Awesome -->
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">

    <!-- Vite chỉ cho JS (bỏ CSS để tránh Tailwind override) -->
    @vite(['resources/js/app.js'])

    <style>
        /* Fallback inline CSS cho card/button/input (nếu local fail) */
        .card {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            border-radius: 1rem !important;
            border: none !important;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
            border-radius: 1rem 1rem 0 0 !important;
        }

        .btn {
            border-radius: 0.5rem !important;
            padding: 0.75rem 1.5rem !important;
            font-weight: 600 !important;
        }

        .input-group-text {
            background: #f8f9fa !important;
            border: 1px solid #dee2e6 !important;
        }

        .form-control {
            border-radius: 0.5rem !important;
            border: 1px solid #dee2e6 !important;
        }

        .alert {
            border-radius: 0.75rem !important;
            border: none !important;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
        }

        .opacity-75 {
            opacity: 0.75 !important;
        }

        .opacity-90 {
            opacity: 0.9 !important;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .text-dark {
            color: #212529 !important;
        }

        .fw-semibold {
            font-weight: 600 !important;
        }
    </style>
</head>

<body>
    <div class="d-flex min-vh-100 align-items-center justify-content-center py-4" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; border-radius: 1rem !important;">
                {{ $slot }}
            </div>
        </div>
    </div>

    <!-- Local Bootstrap JS (tránh CDN block) -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
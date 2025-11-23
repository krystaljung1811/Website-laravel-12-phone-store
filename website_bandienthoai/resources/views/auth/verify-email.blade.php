@extends('layouts.master')

@section('title', 'Xác Thực Email')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0"><i class="fas fa-envelope me-2"></i>Xác Thực Email</h4>
            </div>
            <div class="card-body">
                @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Một email xác thực mới đã được gửi đến địa chỉ email của bạn.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <p class="mb-4">Trước khi tiếp tục, vui lòng kiểm tra email để xác thực tài khoản của bạn. Nếu bạn chưa nhận được email, bạn có thể yêu cầu gửi lại.</p>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100">Gửi lại email xác thực</button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('logout') }}" class="text-muted" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Đăng xuất</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
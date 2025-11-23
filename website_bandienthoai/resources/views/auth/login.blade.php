@extends('layouts.master')

@section('title', 'Đăng Nhập')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0"><i class="fas fa-sign-in-alt me-2"></i>Đăng Nhập</h4>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- Form đăng nhập thường -->
                <form id="login-form" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng Nhập</button>
                </form>

                <!-- Phân cách cho social login -->
                <div class="d-flex align-items-center my-3">
                    <div class="flex-grow-1 border-bottom"></div>
                    <span class="px-2 text-muted small">hoặc</span>
                    <div class="flex-grow-1 border-bottom"></div>
                </div>

                <!-- Hai button social trên cùng 1 hàng (responsive) -->
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <a href="{{ route('auth.google') }}" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center">
                            <i class="fab fa-google me-2"></i>Google
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('auth.github') }}" class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center">
                            <i class="fab fa-github me-2"></i>GitHub
                        </a>
                    </div>
                </div>

                @if (Route::has('password.request'))
                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}" class="text-muted">Quên mật khẩu?</a>
                </div>
                @endif
                <div class="text-center mt-3">
                    <a href="{{ route('register') }}" class="text-muted">Chưa có tài khoản? Đăng ký</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<x-guest-layout>
    <div class="row justify-content-center" style="width: 100%; margin: 0;">
        <div class="col-md-6 col-lg-5" style="padding: 0 15px;">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; border-radius: 1rem !important; border: none !important;">
                <div class="card-header bg-info text-white text-center py-4" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important; color: white !important; border-radius: 1rem 1rem 0 0 !important;">
                    <i class="fas fa-shield-alt fa-3x mb-3 opacity-75" style="opacity: 0.75 !important; font-size: 3rem;"></i>
                    <h4 class="mb-0">Xác Nhận OTP</h4>
                    <p class="mb-0 opacity-90" style="opacity: 0.9 !important;">Nhập mã OTP được gửi đến {{ request('email') }}.</p>
                </div>
                <div class="card-body p-4">
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert" style="border-radius: 0.75rem !important; background: #d4edda !important; border: 1px solid #c3e6cb !important; color: #155724 !important;">
                        <i class="fas fa-check-circle me-2" style="color: #155724 !important;"></i>{{ session('status') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" style="filter: invert(1);"></button>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('password.otp.verify') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ request('email') }}">

                        <!-- OTP Input (6 chữ số) -->
                        <div class="mb-4">
                            <label for="otp" class="form-label fw-semibold text-dark" style="font-weight: 600 !important; color: #212529 !important;">Mã OTP (6 chữ số)</label>
                            <div class="input-group" style="border-radius: 0.5rem !important;">
                                <span class="input-group-text" style="background: #f8f9fa !important; border: 1px solid #dee2e6 !important; border-right: none !important;"><i class="fas fa-key" style="color: #6c757d !important;"></i></span>
                                <input type="text" class="form-control @error('otp') is-invalid @enderror" id="otp" name="otp" maxlength="6" pattern="[0-9]{6}" placeholder="Nhập mã OTP" required autofocus autocomplete="one-time-code" style="border: 1px solid #dee2e6 !important; border-left: none !important; border-radius: 0 0.5rem 0.5rem 0 !important;">
                            </div>
                            @error('otp')
                            <div class="invalid-feedback" style="color: #dc3545 !important;">{{ $message }}</div>
                            @enderror
                            <div class="form-text" style="color: #6c757d !important;">Mã OTP hết hạn sau 5 phút. Nếu không nhận được, <a href="{{ route('password.email') }}" class="text-primary" style="color: #007bff !important;">gửi lại</a>.</div>
                        </div>

                        <button type="submit" class="btn btn-info w-100 rounded-3 fw-semibold py-3" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important; color: white !important; border: none !important; border-radius: 0.75rem !important; padding: 0.75rem 1.5rem !important; font-weight: 600 !important;">
                            <i class="fas fa-check me-2" style="color: white !important;"></i>Xác Nhận OTP
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('password.request') }}" class="text-muted text-decoration-none" style="color: #6c757d !important;">
                            <i class="fas fa-arrow-left me-1" style="color: #6c757d !important;"></i>Quay lại nhập email
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
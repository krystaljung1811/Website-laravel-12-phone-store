<x-guest-layout>
    <div class="row justify-content-center" style="width: 100%; margin: 0;">
        <div class="col-md-6 col-lg-5" style="padding: 0 15px;">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; border-radius: 1rem !important; border: none !important;">
                <div class="card-header bg-primary text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; color: white !important; border-radius: 1rem 1rem 0 0 !important;">
                    <i class="fas fa-key fa-3x mb-3 opacity-75" style="opacity: 0.75 !important; font-size: 3rem;"></i>
                    <h3 class="mb-0">Quên Mật Khẩu?</h3>
                    <p class="mb-0 opacity-90" style="opacity: 0.9 !important;">Nhập email để đặt lại mật khẩu.</p>
                </div>
                <div class="card-body p-4">
                    <!-- Session Status -->
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert" style="border-radius: 0.75rem !important; background: #d4edda !important; border: 1px solid #c3e6cb !important; color: #155724 !important;">
                        <i class="fas fa-check-circle me-2" style="color: #155724 !important;"></i>{{ session('status') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" style="filter: invert(1);"></button>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold text-dark" style="font-weight: 600 !important; color: #212529 !important;">Email</label>
                            <div class="input-group" style="border-radius: 0.5rem !important;">
                                <span class="input-group-text" style="background: #f8f9fa !important; border: 1px solid #dee2e6 !important; border-right: none !important;"><i class="fas fa-envelope" style="color: #6c757d !important;"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Nhập email của bạn" autocomplete="email" style="border: 1px solid #dee2e6 !important; border-left: none !important; border-radius: 0 0.5rem 0.5rem 0 !important;">
                            </div>
                            @error('email')
                            <div class="invalid-feedback" style="color: #dc3545 !important;">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; color: white !important; border: none !important; border-radius: 0.75rem !important; padding: 0.75rem 1.5rem !important; font-weight: 600 !important;">
                            <i class="fas fa-paper-plane me-2" style="color: white !important;"></i>Gửi
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-muted text-decoration-none" style="color: #6c757d !important;">
                            <i class="fas fa-arrow-left me-1" style="color: #6c757d !important;"></i>Quay lại đăng nhập
                        </a>
                    </div>
                </div>
                <div class="card-footer bg-light text-center py-3" style="background: #f8f9fa !important; border-top: 1px solid #dee2e6 !important;">
                    <small class="text-muted" style="color: #6c757d !important;">Bạn sẽ nhận mật khẩu mới qua email trong vài giây.</small>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const emailInput = document.getElementById("email");
            if (emailInput) {
                emailInput.focus();
            }
        });
    </script>
</x-guest-layout>
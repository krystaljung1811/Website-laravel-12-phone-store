<x-guest-layout>
    <div class="row justify-content-center" style="width: 100%; margin: 0;">
        <div class="col-md-6 col-lg-5" style="padding: 0 15px;">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; border-radius: 1rem !important; border: none !important;">
                <div class="card-header bg-success text-white text-center py-4" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important; color: white !important; border-radius: 1rem 1rem 0 0 !important;">
                    <i class="fas fa-lock-open fa-3x mb-3 opacity-75" style="opacity: 0.75 !important; font-size: 3rem;"></i>
                    <h4 class="mb-0">Cập Nhật Mật Khẩu Mới</h4>
                    <p class="mb-0 opacity-90" style="opacity: 0.9 !important;">Nhập mật khẩu mới cho tài khoản {{ request('email') ?? old('email') }}.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('password.store') }}">
                        @csrf

                        <!-- Email (ẩn hoặc hiển thị) -->
                        <input type="hidden" name="email" value="{{ request('email') ?? old('email') }}">
                        <input type="hidden" name="token" value="{{ $request->route('token') ?? '' }}">

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-dark" style="font-weight: 600 !important; color: #212529 !important;">Mật khẩu mới</label>
                            <div class="input-group" style="border-radius: 0.5rem !important;">
                                <span class="input-group-text" style="background: #f8f9fa !important; border: 1px solid #dee2e6 !important; border-right: none !important;"><i class="fas fa-lock" style="color: #6c757d !important;"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password" placeholder="Nhập mật khẩu mới" style="border: 1px solid #dee2e6 !important; border-left: none !important; border-radius: 0 0.5rem 0.5rem 0 !important;">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')" style="border: 1px solid #dee2e6 !important; border-left: none !important;">
                                    <i class="fas fa-eye" id="toggleIconPassword" style="color: #6c757d !important;"></i>
                                </button>
                            </div>
                            @error('password')
                            <div class="invalid-feedback" style="color: #dc3545 !important;">{{ $message }}</div>
                            @enderror
                            <div class="form-text" style="color: #6c757d !important;">Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ hoa, số và ký tự đặc biệt.</div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold text-dark" style="font-weight: 600 !important; color: #212529 !important;">Xác nhận mật khẩu</label>
                            <div class="input-group" style="border-radius: 0.5rem !important;">
                                <span class="input-group-text" style="background: #f8f9fa !important; border: 1px solid #dee2e6 !important; border-right: none !important;"><i class="fas fa-lock" style="color: #6c757d !important;"></i></span>
                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Xác nhận mật khẩu" style="border: 1px solid #dee2e6 !important; border-left: none !important; border-radius: 0 0.5rem 0.5rem 0 !important;">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')" style="border: 1px solid #dee2e6 !important; border-left: none !important;">
                                    <i class="fas fa-eye" id="toggleIconPasswordConfirmation" style="color: #6c757d !important;"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                            <div class="invalid-feedback" style="color: #dc3545 !important;">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 rounded-3 fw-semibold py-3" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important; color: white !important; border: none !important; border-radius: 0.75rem !important; padding: 0.75rem 1.5rem !important; font-weight: 600 !important;">
                            <i class="fas fa-save me-2" style="color: white !important;"></i>Cập Nhật Mật Khẩu
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="text-muted text-decoration-none" style="color: #6c757d !important;">
                            <i class="fas fa-arrow-left me-1" style="color: #6c757d !important;"></i>Quay lại đăng nhập
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById('toggleIcon' + (fieldId === 'password' ? 'Password' : 'PasswordConfirmation'));
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>
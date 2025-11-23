@extends('layouts.master')
@section('title', 'Thanh Toán - Samsung Shop')
@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4"><i class="fas fa-credit-card me-2 text-primary"></i>Thông Tin Thanh Toán & Giao Hàng</h2>
            @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            @if (!$customer)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>Vui lòng cập nhật <a href="{{ route('frontend.my-account.edit') }}" class="alert-link">thông tin tài khoản</a> trước khi thanh toán.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @else
            <form action="{{ route('frontend.checkout.store') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Thông Tin Khách Hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Họ Tên</label>
                                <input type="text" class="form-control" value="{{ $customer->company ?? (($customer->user && $customer->user->first_name) ? $customer->user->first_name . ' ' . $customer->user->last_name : 'N/A') }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Số Điện Thoại</label>
                                <input type="text" class="form-control" value="{{ $customer->phone ?? 'N/A' }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Địa Chỉ Giao Hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Địa Chỉ <span class="text-danger">*</span></label>
                            <textarea name="shipping_address" class="form-control @error('shipping_address') is-invalid @enderror" rows="2" required>{{ old('shipping_address', $customer->shipping_address ?? '') }}</textarea>
                            @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Thành Phố <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city', $customer->city ?? '') }}" required>
                                @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Quốc Gia <span class="text-danger">*</span></label>
                                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $customer->country ?? 'Việt Nam') }}" required>
                                @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Phương Thức Thanh Toán <span class="text-danger">*</span></h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" value="cash" id="cash" {{ old('payment_method') == 'cash' ? 'checked' : '' }} required onchange="togglePaymentFields()">
                            <label class="form-check-label" for="cash">
                                <i class="fas fa-money-bill-wave me-2 text-success"></i>Thanh toán khi nhận hàng (COD)
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" value="card" id="card" {{ old('payment_method') == 'card' ? 'checked' : '' }} onchange="togglePaymentFields()">
                            <label class="form-check-label" for="card">
                                <i class="fas fa-credit-card me-2 text-primary"></i>Thẻ tín dụng/Thẻ ghi nợ
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" value="transfer" id="transfer" {{ old('payment_method') == 'transfer' ? 'checked' : '' }} onchange="togglePaymentFields()">
                            <label class="form-check-label" for="transfer">
                                <i class="fas fa-university me-2 text-info"></i>Chuyển khoản ngân hàng
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" value="momo" id="momo" {{ old('payment_method') == 'momo' ? 'checked' : '' }} onchange="togglePaymentFields()">
                            <label class="form-check-label" for="momo">
                                <i class="fas fa-mobile-alt me-2 text-warning"></i>Thanh toán qua MoMo (ATM)
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" value="vnpay" id="vnpay" {{ old('payment_method') == 'vnpay' ? 'checked' : '' }} onchange="togglePaymentFields()">
                            <label class="form-check-label" for="vnpay">
                                <i class="fas fa-credit-card me-2 text-info"></i>Thanh toán qua VNPAY (Thẻ/ATM)
                            </label>
                        </div>
                        @error('payment_method')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <!-- Conditional Fields -->
                <div id="cardFields" class="card shadow-sm mb-4" style="display: none;">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-credit-card me-2"></i>Thông Tin Thẻ</h6>
                    </div>
                    <div class="card-body">
                        <!-- ... Giữ nguyên fields card ... -->
                    </div>
                </div>
                <div id="transferFields" class="card shadow-sm mb-4" style="display: none;">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-university me-2"></i>Thông Tin Chuyển Khoản</h6>
                    </div>
                    <div class="card-body">
                        <!-- ... Giữ nguyên fields transfer ... -->
                    </div>
                </div>

                <!-- Voucher Section -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Mã Giảm Giá (Tùy Chọn)</h5>
                    </div>
                    <div class="card-body">
                        <div class="input-group">
                            <input type="text" id="voucherCode" class="form-control" placeholder="Nhập mã voucher (VD: QUYNH036)" maxlength="50">
                            <button type="button" id="applyVoucherBtn" class="btn btn-outline-success">Áp Dụng</button>
                        </div>
                        <div id="voucherMessage" class="mt-2"></div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Ghi Chú (Tùy Chọn)</h5>
                    </div>
                    <div class="card-body">
                        <textarea name="notes" class="form-control" rows="3" placeholder="Yêu cầu đặc biệt về giao hàng, màu sắc, v.v...">{{ old('notes') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('frontend.cart.index') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Quay Lại Giỏ Hàng
                    </a>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check me-2"></i>Hoàn Tất Đặt Hàng
                    </button>
                </div>
            </form>
            @endif
        </div>
        <div class="col-md-4">
            <h2 class="mb-3">Tóm Tắt Đơn Hàng</h2>
            <div class="card shadow-sm">
                <div class="card-body">
                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                        <div>
                            <div class="fw-bold">{{ $item['name'] }}</div>
                            <small class="text-muted">x {{ $item['quantity'] }}</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} VNĐ</div>
                            <small class="text-muted">{{ number_format($item['price'], 0, ',', '.') }} VNĐ/chiếc</small>
                        </div>
                    </div>
                    @endforeach
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Tổng Tiền Hàng:</span>
                        <span id="subtotal">{{ number_format($total, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2" id="discountRow" style="display: none;">
                        <span>Giảm Giá:</span>
                        <span class="text-success" id="discountAmount">-0 VNĐ</span>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center fs-5 fw-bold text-success">
                        <span>Tổng Cuối Cùng:</span>
                        <span id="finalTotal">{{ number_format($total, 0, ',', '.') }} VNĐ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const applyBtn = document.getElementById('applyVoucherBtn');

        if (applyBtn) {
            applyBtn.addEventListener('click', function() {
                console.log('Button clicked!');
                const code = document.getElementById('voucherCode').value.trim();

                if (!code) {
                    showMessage('Vui lòng nhập mã voucher.', 'error');
                    return;
                }

                console.log('Sending AJAX with code:', code);

                // ✅ FIX: Lấy CSRF token đúng cách
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                    document.querySelector('input[name="_token"]')?.value ||
                    '{{ csrf_token() }}';

                if (!csrfToken) {
                    console.error('CSRF token not found!');
                    showMessage('Lỗi bảo mật. Vui lòng tải lại trang.', 'error');
                    return;
                }

                // ✅ FIX: Thêm loading state
                applyBtn.disabled = true;
                applyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';

                fetch('{{ route("frontend.checkout.applyVoucher") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            voucher_code: code
                        })
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            // ✅ FIX: Parse error response để lấy thông báo lỗi chi tiết
                            return response.json().then(errorData => {
                                throw new Error(errorData.error || `HTTP ${response.status}`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);

                        if (data.success) {
                            document.getElementById('discountRow').style.display = 'flex';
                            document.getElementById('discountAmount').textContent = '-' + data.discount + ' VNĐ';
                            document.getElementById('finalTotal').textContent = data.final_total + ' VNĐ';
                            showMessage(data.message, 'success');
                        } else {
                            showMessage(data.error || 'Lỗi không xác định.', 'error');
                            resetVoucherDisplay();
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        showMessage('Lỗi: ' + error.message, 'error');
                        resetVoucherDisplay();
                    })
                    .finally(() => {
                        // ✅ FIX: Reset button state
                        applyBtn.disabled = false;
                        applyBtn.innerHTML = 'Áp Dụng';
                    });
            });
        } else {
            console.error('Apply button not found!');
        }

        function resetVoucherDisplay() {
            document.getElementById('discountRow').style.display = 'none';
            document.getElementById('discountAmount').textContent = '-0 VNĐ';
            document.getElementById('finalTotal').textContent = '{{ number_format($total, 0, ",", ".") }} VNĐ';
        }

        function togglePaymentFields() {
            const method = document.querySelector('input[name="payment_method"]:checked')?.value;
            const cardFields = document.getElementById('cardFields');
            const transferFields = document.getElementById('transferFields');
            if (cardFields) cardFields.style.display = method === 'card' ? 'block' : 'none';
            if (transferFields) transferFields.style.display = method === 'transfer' ? 'block' : 'none';
        }

        togglePaymentFields();
    });

    function showMessage(msg, type) {
        const msgDiv = document.getElementById('voucherMessage');
        if (msgDiv) {
            msgDiv.innerHTML = `<div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
            ${msg}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`;
            setTimeout(() => {
                const alert = msgDiv.querySelector('.alert');
                if (alert) alert.remove();
            }, 5000);
        }
    }
</script>
@endpush
@endsection
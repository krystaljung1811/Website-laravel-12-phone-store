@extends('layouts.master')

@section('title', 'Giỏ Hàng')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Giỏ Hàng Của Bạn ({{ count($cart) }} sản phẩm)</h1>
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if (empty($cart))
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Giỏ hàng của bạn đang trống. <a href="{{ route('frontend.home') }}">Tiếp tục mua sắm</a> để thêm sản phẩm!
        </div>
        @else

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Hình Ảnh</th>
                        <th>Sản Phẩm</th>
                        <th>Giá</th>
                        <th>Số Lượng</th>
                        <th>Tổng</th>
                        <th>Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr>
                        <td>
                            <img src="{{ Storage::url($item['image']) }}" width="60" height="60" class="img-thumbnail rounded" alt="{{ $item['name'] }}">
                        </td>
                        <td>
                            <h6 class="mb-1">{{ $item['name'] }}</h6>
                            <small class="text-muted">Mã: {{ $id }}</small>
                        </td>
                        <td>
                            <strong class="text-primary">{{ number_format($item['price'], 0, ',', '.') }} VNĐ</strong>
                        </td>
                        <td>
                            @if(!empty($id) && $id !== null)
                            <form action="{{ route('frontend.cart.update', ['cart' => $id]) }}" method="POST" class="d-inline"> <!-- match {cart} param from resource route -->
                                @csrf
                                @method('PUT')
                                <div class="input-group input-group-sm" style="width: 120px;">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">Cập Nhật</button>
                                </div>
                            </form>
                            @else
                            <span class="text-muted">Không xác định mã sản phẩm</span>
                            @endif
                        </td>
                        <td>
                            <strong class="text-success">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} VNĐ</strong>
                        </td>
                        <td>
                            @if(!empty($id) && $id !== null)
                            <form action="{{ route('frontend.cart.destroy', ['cart' => $id]) }}" method="POST" class="d-inline swal-delete"> <!-- match {cart} param from resource route -->
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                            @else
                            <span class="text-muted">Không xác định mã sản phẩm</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="4" class="text-end">Tổng Tiền ({{ count($cart) }} loại sản phẩm):</th>
                        <th colspan="2"><strong class="text-success fs-5">{{ number_format($total, 0, ',', '.') }} VNĐ</strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('frontend.home') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Tiếp Tục Mua Sắm
            </a>
            @auth
            <a href="{{ route('frontend.checkout') }}" class="btn btn-success btn-lg">
                <i class="fas fa-credit-card me-2"></i>Tiến Hành Thanh Toán ({{ number_format($total, 0, ',', '.') }} VNĐ)
            </a>

            @else
            <a href="{{ route('login') }}" class="btn btn-warning btn-lg">
                <i class="fas fa-sign-in-alt me-2"></i>Đăng Nhập Để Thanh Toán
            </a>
            @endauth
        </div>
        @endif
    </div>
</div>
@endsection
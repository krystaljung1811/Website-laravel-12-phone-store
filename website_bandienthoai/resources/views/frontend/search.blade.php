@extends('layouts.master')

@section('title', 'Tìm Kiếm: ' . $query . ' - Samsung Shop')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="mb-3">Kết Quả Tìm Kiếm Cho: "<strong class="text-primary">{{ $query }}</strong>"</h1>
        <p class="text-muted">Tìm thấy {{ $products->total() }} sản phẩm.</p>
    </div>
</div>
<div class="row">
    @forelse($products as $product)
    <!-- Reuse card from products index -->
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ Storage::url($product->image) }}" class="card-img-top" alt="{{ $product->product_name }}" style="height: 200px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ Str::limit($product->product_name, 50) }}</h5>
                <p class="card-text flex-grow-1 text-muted">{{ Str::limit($product->short_description, 100) }}</p>
                <div class="mb-2">
                    @if($product->promotion_price)
                    <p class="text-danger fw-bold mb-0 fs-5">{{ number_format($product->promotion_price, 0, ',', '.') }} VNĐ</p>
                    <small class="text-muted text-decoration-line-through">{{ number_format($product->price, 0, ',', '.') }} VNĐ</small>
                    @else
                    <p class="text-primary fw-bold mb-0 fs-5">{{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
                    @endif
                </div>
                <div class="mt-auto d-flex gap-2">
                    <a href="{{ route('frontend.products.show', $product) }}" class="btn btn-primary btn-sm flex-fill">Xem Chi Tiết</a>
                    <form action="{{ route('frontend.cart.store', ['product' => $product->id]) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <div class="alert alert-warning">
            <i class="fas fa-search me-2"></i>Không tìm thấy sản phẩm nào phù hợp với "{{ $query }}". <a href="{{ route('frontend.home') }}" class="alert-link">Quay về trang chủ</a> hoặc thử từ khóa khác.
        </div>
    </div>
    @endforelse
</div>
@if($products->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $products->appends(['q' => $query])->links() }}
</div>
@endif
@endsection
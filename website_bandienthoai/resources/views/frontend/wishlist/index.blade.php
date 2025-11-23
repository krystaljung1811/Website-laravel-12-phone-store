@extends('layouts.master')

@section('title', 'Danh Sách Yêu Thích - Samsung Shop')

@push('styles')
<style>
    /* --- ĐỒNG BỘ STYLE TỪ INDEX --- */
    .product-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        background: #fff;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        border-color: #0056D6;
    }

    .card-img-top {
        height: 220px;
        object-fit: contain;
        padding: 20px;
        transition: transform 0.5s ease;
    }

    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .badge-overlay {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    /* Style riêng cho nút xóa trong card */
    .btn-remove-wishlist {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 20;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: all 0.2s;
        border: none;
        color: #dc3545;
    }

    .btn-remove-wishlist:hover {
        background: #dc3545;
        color: #fff;
        transform: scale(1.1);
    }
</style>
@endpush

@section('content')
<div class="container my-4">
    <div class="row mb-4 align-items-center">
        <div class="col-12">
            <h2 class="fw-bold mb-2 border-start border-4 border-danger ps-3">
                Danh Sách Yêu Thích <i class="fas fa-heart text-danger ms-2"></i>
            </h2>
            <p class="text-muted small ps-3 mb-0">
                Bạn đang lưu {{ $wishlist->total() }} sản phẩm.
            </p>
        </div>
    </div>

    {{-- Thông báo --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($wishlist->isEmpty())
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-heart-broken fa-4x text-muted opacity-25"></i>
        </div>
        <h5 class="text-muted fw-bold">Danh sách yêu thích đang trống</h5>
        <p class="text-muted mb-4">Hãy thêm những sản phẩm bạn quan tâm vào đây để xem lại sau.</p>
        <a href="{{ route('frontend.products.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
            <i class="fas fa-shopping-bag me-2"></i>Tiếp Tục Mua Sắm
        </a>
    </div>
    @else
    <div class="row g-4">
        @foreach($wishlist as $item)
        @php
        $product = $item->product;
        $savedVariant = $item->variant; // Variant cụ thể đã lưu (nếu có)

        // --- LOGIC TÍNH GIÁ & STOCK ---
        // Nếu user đã lưu variant cụ thể, ta ưu tiên hiển thị thông tin variant đó
        if ($savedVariant) {
        $minPrice = $savedVariant->final_price;
        $maxPrice = $savedVariant->final_price; // Giá duy nhất
        $oldPrice = $savedVariant->original_price;
        $isSale = $savedVariant->is_on_sale;
        $discountPercent = $savedVariant->discount_percentage;
        $isOutOfStock = $savedVariant->quantity <= 0;
            $hasVariants=false; // Coi như sản phẩm đơn lẻ để hiển thị giá chính xác
            } else {
            // Logic chung giống Index (Range giá)
            $hasVariants=$product->variants->count() > 0;
            $minPrice = 0; $maxPrice = 0;
            $isSale = false; $discountPercent = 0; $oldPrice = 0;

            if ($hasVariants) {
            $minPrice = $product->variants->min('final_price');
            $maxPrice = $product->variants->max('final_price');
            $minVariant = $product->variants->sortBy('final_price')->first();
            if ($minVariant) {
            $isSale = $minVariant->is_on_sale;
            $oldPrice = $minVariant->original_price;
            $discountPercent = $minVariant->discount_percentage;
            }
            $isOutOfStock = $product->isOutOfStock;
            } else {
            $minPrice = $product->promotion_price ?? $product->price;
            $oldPrice = $product->price;
            $isSale = ($product->promotion_price && $product->promotion_price < $product->price);
                if($isSale && $product->price > 0) {
                $discountPercent = round((1 - $product->promotion_price / $product->price) * 100);
                }
                $isOutOfStock = $product->quantity <= 0;
                    }
                    }

                    $reviewCount=$product->reviews->count();
                    $avgRating = $product->reviews->avg('rating');
                    @endphp

                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card product-card h-100 border-0 shadow-sm position-relative">

                            {{-- Nút Xóa Khỏi Wishlist (Góc trên phải) --}}
                            <form action="{{ route('frontend.wishlist.destroy', $item->id) }}" method="POST" class="d-inline swal-delete">
                                @csrf
                                @method('DELETE')

                                {{-- Lưu ý: Đã xóa onclick="return confirm(...)" --}}
                                <button type="submit" class="btn-remove-wishlist" title="Xóa khỏi danh sách">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>

                            {{-- BADGES --}}
                            <div class="badge-overlay">
                                @if($product->status_featured)
                                <span class="badge bg-warning text-dark shadow-sm"><i class="fas fa-fire me-1"></i>Hot</span>
                                @endif
                                @if($isSale)
                                <span class="badge bg-danger shadow-sm">Giảm {{ $discountPercent }}%</span>
                                @endif
                            </div>

                            {{-- HÌNH ẢNH --}}
                            <div class="position-relative text-center bg-light rounded-top overflow-hidden">
                                <a href="{{ route('frontend.products.show', $product) }}">
                                    <img src="{{ $product->image ? Storage::url($product->image) : asset('images/default-product.jpg') }}"
                                        class="card-img-top"
                                        alt="{{ $product->product_name }}">
                                </a>
                                @if($isOutOfStock)
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                                    <span class="badge bg-secondary fs-6 px-3 py-2">Hết Hàng</span>
                                </div>
                                @endif
                            </div>

                            {{-- BODY --}}
                            <div class="card-body d-flex flex-column p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small text-uppercase ls-1">{{ $product->supplier->supplier_name ?? 'N/A' }}</span>

                                    @if($reviewCount > 0)
                                    <span class="small text-warning fw-bold">
                                        <i class="fas fa-star"></i> {{ number_format($avgRating, 1) }}
                                        <span class="text-muted fw-normal">({{ $reviewCount }})</span>
                                    </span>
                                    @else
                                    <span class="small text-muted fst-italic" style="font-size: 0.75rem;">Chưa đánh giá</span>
                                    @endif
                                </div>

                                <h5 class="card-title mb-1">
                                    <a href="{{ route('frontend.products.show', $product) }}" class="text-decoration-none text-dark fw-bold stretched-link">
                                        {{ Str::limit($product->product_name, 40) }}
                                    </a>
                                </h5>

                                {{-- Hiển thị thông tin Variant đã lưu (nếu có) --}}
                                @if($savedVariant)
                                <p class="text-info small mb-2"><i class="fas fa-check-circle me-1"></i>Đã chọn: {{ $savedVariant->color ?? '' }} {{ $savedVariant->ram_gb ? '- '.$savedVariant->ram_gb.'GB' : '' }}</p>
                                @else
                                <p class="small text-muted mb-2 opacity-0">Placeholder</p> {{-- Giữ khoảng cách --}}
                                @endif

                                <div class="mt-auto">
                                    @if($hasVariants && !$savedVariant)
                                    {{-- Case: Sản phẩm có biến thể nhưng user lưu sản phẩm chung --}}
                                    @if($minPrice == $maxPrice)
                                    <span class="text-primary fw-bold fs-5">{{ number_format($minPrice, 0, ',', '.') }}₫</span>
                                    @else
                                    <div class="d-flex flex-column">
                                        <span class="text-primary fw-bold fs-6">
                                            {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}₫
                                        </span>
                                    </div>
                                    @endif
                                    @else
                                    {{-- Case: Sản phẩm đơn hoặc Variant cụ thể --}}
                                    @if($isSale)
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="text-danger fw-bold fs-5">{{ number_format($minPrice, 0, ',', '.') }}₫</span>
                                        <small class="text-decoration-line-through text-muted">{{ number_format($oldPrice, 0, ',', '.') }}₫</small>
                                    </div>
                                    @else
                                    <span class="text-primary fw-bold fs-5">{{ number_format($minPrice, 0, ',', '.') }}₫</span>
                                    @endif
                                    @endif
                                </div>

                                {{-- BUTTON ACTIONS --}}
                                <div class="d-grid mt-3" style="position: relative; z-index: 2;">
                                    @if(!$isOutOfStock)
                                    {{-- Nếu đã lưu variant cụ thể -> Nút thêm vào giỏ ngay --}}
                                    @if($savedVariant)
                                    <form action="{{ route('frontend.cart.store', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="variant_id" value="{{ $savedVariant->id }}">
                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100">
                                            <i class="fas fa-cart-plus me-1"></i>Thêm vào giỏ
                                        </button>
                                    </form>
                                    @else
                                    {{-- Nếu lưu chung chung -> Xem chi tiết --}}
                                    <a href="{{ route('frontend.products.show', $product) }}" class="btn btn-outline-primary btn-sm rounded-pill">
                                        Xem Chi Tiết <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                    @endif
                                    @else
                                    <button class="btn btn-light btn-sm rounded-pill text-muted" disabled>Hết Hàng</button>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                    @endforeach
    </div>

    {{-- Phân trang --}}
    @if($wishlist->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $wishlist->links('pagination::bootstrap-5') }}
    </div>
    @endif
    @endif
</div>
@endsection
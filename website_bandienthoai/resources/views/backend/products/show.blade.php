@extends('layouts.admin')

@section('title', $product->product_name . ' - Admin Samsung Shop')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
        <i class="fas fa-box me-2"></i>Chi Tiết Sản Phẩm: {{ $product->product_name }}
    </h2>

    @if (session('success'))
    <div class="alert alert-success bg-green-900 border-green-600 text-white mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger bg-red-900 border-red-600 text-white mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-800 p-6 rounded-lg shadow-lg">
        <!-- Image Gallery Left -->
        <div>
            <div class="position-relative">
                <img src="{{ $product->image ? Storage::url($product->image) : asset('images/default-product.jpg') }}" class="w-full h-96 object-cover rounded-lg mb-4" alt="{{ $product->product_name }}">
                <div class="position-absolute top-0 end-0 p-2">
                    <span class="badge bg-primary text-white">{{ $product->images->count() + ($product->image ? 1 : 0) }} Hình</span>
                </div>
            </div>
            @if($product->images->count() > 0)
            <div class="grid grid-cols-4 gap-2">
                @foreach($product->images as $image)
                <img src="{{ Storage::url($image->image) }}" class="w-full h-20 object-cover rounded cursor-pointer" alt="Thumbnail" onclick="document.querySelector('.w-full').src = '{{ Storage::url($image->image) }}';">
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Details Right -->
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold text-white">Mã sản phẩm: <span class="text-gray-300">{{ $product->product_code }}</span></h3>
                <p class="text-gray-400">Danh mục: <a href="{{ route('backend.admin.categories.show', $product->category) }}" class="text-blue-400 hover:underline">{{ $product->category->category_name }}</a></p>
            </div>

            <div>
                @if($product->variants->count() > 0)
                @php
                $minPrice = $product->min_variant_price;
                $maxPrice = $product->max_variant_price;
                $isDiscounted = $minPrice < $product->price;
                    @endphp
                    <h4 class="text-xl font-bold {{ $isDiscounted ? 'text-red-500' : 'text-blue-500' }}">
                        @if($minPrice == $maxPrice)
                        {{ number_format($minPrice, 0, ',', '.') }} VNĐ
                        @else
                        Từ {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }} VNĐ
                        @endif
                    </h4>
                    @if($isDiscounted)
                    <p class="text-gray-500 line-through">{{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
                    <span class="badge bg-green-600 text-white">Giảm lên đến {{ number_format((1 - $minPrice / $product->price) * 100, 0) }}%</span>
                    @endif
                    @else
                    @if($product->promotion_price)
                    <h4 class="text-xl font-bold text-red-500">{{ number_format($product->promotion_price, 0, ',', '.') }} VNĐ</h4>
                    <p class="text-gray-500 line-through">{{ number_format($product->price, 0, ',', '.') }} VNĐ</p>
                    <span class="badge bg-green-600 text-white">Giảm {{ number_format((1 - $product->promotion_price / $product->price) * 100, 0) }}%</span>
                    @else
                    <h4 class="text-xl font-bold text-blue-500">{{ number_format($product->price, 0, ',', '.') }} VNĐ</h4>
                    @endif
                    @endif
            </div>

            <hr class="border-gray-700">

            <div>
                <h5 class="text-lg font-semibold text-white">Mô Tả Chi Tiết</h5>
                <p class="text-gray-400">{!! nl2br(e($product->full_description)) !!}</p>
            </div>

            <div>
                <h6 class="text-md font-semibold text-white">Trạng Thái</h6>
                <span class="badge {{ $product->status_active ? 'bg-green-600' : 'bg-red-600' }} text-white">
                    {{ $product->status_active ? 'Còn Hàng (' . $product->stockStatus . ')' : 'Hết Hàng' }}
                </span>
            </div>

            <!-- Danh sách Variants -->
            @if($product->variants->count() > 0)
            <div>
                <h6 class="text-md font-semibold text-white">Biến Thể Sản Phẩm</h6>
                <ul class="text-gray-300 mt-2 space-y-1">
                    @foreach($product->variants as $variant)
                    <li>{{ $variant->color ?? 'N/A' }} - {{ $variant->ram_gb ?? 'N/A' }}: {{ number_format($variant->final_price, 0, ',', '.') }} VNĐ (Còn {{ $variant->quantity }})</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="flex space-x-4">
                <a href="{{ route('backend.products.edit', $product) }}" class="btn bg-blue-600 text-white hover:bg-blue-700 px-4 py-2 rounded">
                    <i class="fas fa-edit me-2"></i>Sửa
                </a>
                <form action="{{ route('backend.products.destroy', $product) }}" method="POST" class="swal-delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded">
                        <i class="fas fa-trash me-2"></i>Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-6">
        <h3 class="text-2xl font-bold text-white mb-4 flex items-center">
            <i class="fas fa-comments me-2"></i>Đánh Giá Sản Phẩm
        </h3>
        @forelse($product->reviews as $review)
        <div class="bg-gray-800 p-4 rounded-lg shadow-md mb-4">
            <div class="flex justify-between items-start">
                <div>
                    <h6 class="text-md font-semibold text-white">{{ $review->customer->user->first_name ?? 'Khách Hàng' }} {{ $review->customer->user->last_name ?? '' }}</h6>
                    <div class="flex mb-1">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-500' }}"></i>
                            @endfor
                    </div>
                </div>
                <small class="text-gray-400">{{ $review->created_at->format('d/m/Y H:i') }}</small>
            </div>
            <p class="text-gray-300 mt-2">{{ $review->comment }}</p>
        </div>
        @empty
        <div class="text-center py-5 text-gray-400">
            <i class="fas fa-star fa-3x mb-3"></i>
            <p>Chưa có đánh giá nào.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
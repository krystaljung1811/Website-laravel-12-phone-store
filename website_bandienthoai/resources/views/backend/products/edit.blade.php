@extends('layouts.admin')

@section('title', 'Sửa Sản Phẩm: ' . $product->product_name)

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-white mb-6">Sửa Sản Phẩm: {{ $product->product_name }}</h1>

    <!-- ✅ Form CẬP NHẬT - Submit trực tiếp, KHÔNG có class đặc biệt -->
    <form id="updateProductForm" action="{{ route('backend.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tên Sản Phẩm</label>
                <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('product_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Mã Sản Phẩm</label>
                <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('product_code')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Giá</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ✅ Thêm field Giá Khuyến Mãi -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Giá Khuyến Mãi (để trống nếu không)</label>
                <input type="number" name="promotion_price" value="{{ old('promotion_price', $product->promotion_price) }}" step="0.01" min="0" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                <small class="text-gray-400 block mt-1">Giá khuyến mãi phải nhỏ hơn giá gốc để áp dụng giảm giá</small>
                @error('promotion_price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Số Lượng (Tổng nếu không có variants)</label>
                <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="0" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                @error('quantity')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Danh Mục</label>
                <select name="category_id" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                    <option value="">Chọn Danh Mục</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Nhà Cung Cấp</label>
                <select name="supplier_id" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                    <option value="">Chọn Nhà Cung Cấp</option>
                    @forelse($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->supplier_name }}
                    </option>
                    @empty
                    <option value="" disabled>Chưa có nhà cung cấp nào</option>
                    @endforelse
                </select>
                @error('supplier_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                @if($suppliers->isEmpty())
                <p class="text-yellow-500 text-sm mt-1">Vui lòng thêm nhà cung cấp trước khi chỉnh sửa sản phẩm.</p>
                @endif
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Mô Tả Ngắn</label>
                <textarea name="short_description" rows="3" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>{{ old('short_description', $product->short_description) }}</textarea>
                @error('short_description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Mô Tả Đầy Đủ</label>
                <textarea name="full_description" rows="5" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>{{ old('full_description', $product->full_description) }}</textarea>
                @error('full_description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Hình Ảnh (để trống nếu không thay đổi)</label>
                @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="Current image" class="mb-2 rounded" style="max-width: 200px;">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white">
                @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Status Active</label>
                <select name="status_active" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                    <option value="1" {{ old('status_active', $product->status_active) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status_active', $product->status_active) == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status_active')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Status Featured</label>
                <select name="status_featured" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-white" required>
                    <option value="1" {{ old('status_featured', $product->status_featured) == 1 ? 'selected' : '' }}>Featured</option>
                    <option value="0" {{ old('status_featured', $product->status_featured) == 0 ? 'selected' : '' }}>Normal</option>
                </select>
                @error('status_featured')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- ========================================== -->
        <!-- PHẦN BIẾN THỂ SẢN PHẨM (VARIANTS) -->
        <!-- ========================================== -->
        <div class="mt-6">
            <h3 class="text-lg font-semibold text-white mb-4">Biến Thể Sản Phẩm (Màu/RAM)</h3>
            <p class="text-gray-400 mb-4">Danh sách biến thể hiện tại:</p>

            @forelse($product->variants as $variant)
            <div class="bg-gray-700 p-3 rounded mb-2 flex justify-between items-center">
                <span class="text-white">
                    {{ $variant->color ?? 'N/A' }} - {{ $variant->ram_gb ?? 'N/A' }}
                    (Còn: {{ $variant->quantity }}) |
                    Giá: {{ number_format($variant->final_price, 0, ',', '.') }} VNĐ
                </span>
                <!-- ✅ Nút XÓA VARIANT - Sử dụng button riêng với onclick -->
                <button type="button"
                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs"
                    onclick="deleteVariant({{ $product->id }}, {{ $variant->id }})">
                    Xóa
                </button>
            </div>
            @empty
            <p class="text-gray-400">Chưa có biến thể. Thêm mới để quản lý màu/RAM.</p>
            @endforelse

            <!-- Container cho variants mới -->
            <div id="newVariantsContainer"></div>

            <button type="button"
                onclick="addVariantForm()"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded mt-2">
                Thêm Biến Thể Mới
            </button>
            <input type="hidden" name="new_variants_count" id="newVariantsCount" value="0">
        </div>

        <!-- ========================================== -->
        <!-- CÁC NÚT HÀNH ĐỘNG -->
        <!-- ========================================== -->
        <div class="flex justify-end space-x-4 mt-6">
            <a href="{{ route('backend.products.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Hủy
            </a>
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Cập Nhật Sản Phẩm
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    let newVariantCount = 0;

    // ========================================
    // THÊM VARIANT FORM MỚI
    // ========================================
    function addVariantForm() {
    newVariantCount++;
    const container = document.getElementById('newVariantsContainer');
    const html = `
<div id="new-variant-${newVariantCount}" class="bg-gray-700 p-4 rounded-md mb-4 mt-4">
    <h4 class="text-white mb-3">Biến Thể Mới #${newVariantCount}</h4>
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4"> <!-- 5 cols: color, ram, adjustment, promotion, quantity -->
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Màu Sắc</label>
            <input type="text"
                   name="new_variants[${newVariantCount}][color]"
                   placeholder="VD: Đen"
                   class="w-full px-3 py-2 bg-gray-600 border border-gray-500 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">RAM (GB)</label>
            <input type="text"
                   name="new_variants[${newVariantCount}][ram_gb]"
                   placeholder="VD: 8GB"
                   class="w-full px-3 py-2 bg-gray-600 border border-gray-500 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Giá Điều Chỉnh (+/-)</label>
            <input type="number"
                   name="new_variants[${newVariantCount}][price_adjustment]"
                   step="0.01"
                   value="0"
                   class="w-full px-3 py-2 bg-gray-600 border border-gray-500 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Giá Khuyến Mãi (riêng)</label>
            <input type="number"
                   name="new_variants[${newVariantCount}][promotion_price]"
                   step="0.01"
                   value=""
                   placeholder="VD: 5000000"
                   class="w-full px-3 py-2 bg-gray-600 border border-gray-500 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            <small class="text-gray-400 block mt-1 text-xs">Để trống nếu không (phải < giá điều chỉnh)</small>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-1">Số Lượng</label>
            <input type="number"
                   name="new_variants[${newVariantCount}][quantity]"
                   min="0"
                   value="0"
                   class="w-full px-3 py-2 bg-gray-600 border border-gray-500 rounded-md text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
    </div>
    <button type="button"
            onclick="removeNewVariant(${newVariantCount})"
            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded mt-3 text-sm">
        Xóa Biến Thể Này
    </button>
</div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    document.getElementById('newVariantsCount').value = newVariantCount;
    console.log('✅ Added new variant form #' + newVariantCount);
}

    // ========================================
    // XÓA VARIANT FORM MỚI (chưa lưu)
    // ========================================
    function removeNewVariant(id) {
        const element = document.getElementById(`new-variant-${id}`);
        if (element) {
            element.remove();
            console.log('✅ Removed new variant form #' + id);
        }
    }

    // ========================================
    // XÓA VARIANT ĐÃ LƯU (gọi API)
    // ========================================
    function deleteVariant(productId, variantId) {
        console.log('⚠️ Attempting to delete variant:', variantId);

        Swal.fire({
            title: 'Bạn có chắc chắn muốn xóa biến thể này?',
            text: 'Hành động này không thể hoàn tác!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                console.log('✅ User confirmed deletion');

                // Tạo form ẩn để gửi DELETE request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/backend/products/${productId}/variants/${variantId}`;

                // CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                form.appendChild(csrfInput);

                // Method DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                // Submit form
                document.body.appendChild(form);
                form.submit();
            } else {
                console.log('❌ User cancelled deletion');
            }
        });
    }

    // ========================================
    // DEBUG: Theo dõi form submit
    // ========================================
    document.getElementById('updateProductForm').addEventListener('submit', function(e) {
        console.log('🚀 Form is submitting...');
        console.log('📋 Form action:', this.action);
        console.log('📋 Form method:', this.method);
        // KHÔNG preventDefault - để form submit bình thường
    });

    console.log('✅ All edit page functions loaded');
</script>
@endpush
@endsection
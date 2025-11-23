@extends('layouts.master')

@section('title', 'Danh Mục Sản Phẩm')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Danh Mục Sản Phẩm Samsung</h2>
    </div>
    @forelse($categories as $category)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <img
                src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/400x250?text=' . urlencode($category->category_name) }}"
                class="card-img-top"
                alt="{{ $category->category_name }}"
                style="height: 250px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $category->category_name }}</h5>
                <p class="card-text flex-grow-1">{{ Str::limit($category->description, 100) }}</p>
                <a href="{{ route('frontend.categories.show', $category) }}" class="btn btn-primary mt-auto">Xem Sản Phẩm</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <h4>Chưa có danh mục nào.</h4>
        </div>
    </div>
    @endforelse
</div>
@endsection
@extends('layouts.master')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Tin Tức</h1>
    <div class="row">
        @foreach($news as $item)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $item->title }}</h5>
                    <p class="card-text flex-grow-1">{{ Str::limit($item->excerpt ?? $item->content, 150) }}</p>
                    <p class="text-muted small mb-2">Tác giả: {{ $item->user->first_name ?? 'N/A' }} | {{ $item->created_at->format('d/m/Y') }}</p>
                    <a href="{{ route('frontend.news.show', $item) }}" class="btn btn-primary mt-auto">Đọc thêm</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center">
        {{ $news->links() }}
    </div>
</div>
@endsection
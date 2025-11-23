@extends('layouts.master')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <article class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white py-4 border-bottom border-secondary">
                    <h1 class="card-title mb-0">{{ $news->title }}</h1>
                </div>
                <div class="card-body p-0">
                    @if($news->image)
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="card-img-top img-fluid" style="height: 400px; object-fit: cover;">
                    @endif
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user text-muted me-2"></i>
                                <span class="text-muted">Tác giả: {{ $news->user->first_name ?? 'N/A' }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar text-muted me-2"></i>
                                <span class="text-muted">{{ $news->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        @if($news->excerpt)
                        <div class="alert alert-info mb-3">
                            <strong>Tóm tắt:</strong> {{ $news->excerpt }}
                        </div>
                        @endif
                        <div class="mb-4">
                            {!! $news->content !!}
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('frontend.news.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                            </a>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-success me-2">{{ ucfirst($news->status) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
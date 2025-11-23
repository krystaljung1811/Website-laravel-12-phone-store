@extends('layouts.master')

@section('title', 'Thông Báo - Samsung Shop')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-bell me-2 text-warning"></i>Thông Báo</h1>
        @if(Auth::check() && Auth::user()->notifications()->where('is_read', false)->count() > 0)
        <a href="{{ route('frontend.notifications.mark-all-read') }}" class="btn btn-primary">Đánh Dấu Tất Cả Đã Đọc</a>
        @endif
    </div>
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if($notifications->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">Không có thông báo mới</h5>
        <p class="text-muted">Bạn sẽ nhận thông báo khi có cập nhật đơn hàng hoặc khuyến mãi.</p>
    </div>
    @else
    <div class="list-group list-group-flush">
        @forelse($notifications as $notification)
        <a href="{{ route('frontend.notifications.mark-read', $notification) }}" class="list-group-item list-group-item-action {{ $notification->is_read ? 'list-group-item-secondary' : 'list-group-item-primary' }}">
            <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">{{ $notification->title }}</h6>
                <small class="text-muted">{{ $notification->created_at->format('d/m/Y H:i') }}</small>
            </div>
            <p class="mb-1">{{ $notification->message }}</p>
            <small class="text-muted">Loại: {{ ucfirst($notification->type) }}</small>
        </a>
        @empty
        <div class="list-group-item text-center text-muted py-5">
            <i class="fas fa-bell-slash fa-2x mb-2"></i>
            <p>Không có thông báo</p>
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $notifications->links() }}
    </div>
    @endif
    @endif
</div>
@endsection
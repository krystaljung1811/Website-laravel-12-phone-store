<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('frontend.home') }}">
            <i class="fas fa-mobile-alt me-2"></i>Samsung Shop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.home') }}">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.categories.index') }}">Danh mục</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.news.index') }}">Tin tức</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="productsMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Sản phẩm
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="productsMenu">
                        <li><a class="dropdown-item" href="{{ route('frontend.products.index') }}">Tất cả sản phẩm</a></li>
                        @foreach(App\Models\ShopSupplier::all() as $supplier)
                        <li><a class="dropdown-item" href="{{ route('frontend.products.index', ['supplier' => $supplier->id]) }}">{{ $supplier->supplier_name }}</a></li>
                        @endforeach
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('frontend.products.index', ['price' => 'under_5m']) }}">Dưới 5 triệu</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.products.index', ['price' => '5m_to_10m']) }}">5 - 10 triệu</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.products.index', ['price' => 'above_10m']) }}">Trên 10 triệu</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('frontend.products.index', ['sort' => 'bestseller']) }}">Bán chạy nhất</a></li>
                    </ul>
                </li>
            </ul>

            <form class="d-flex me-3" method="GET" action="{{ route('frontend.search') }}">
                <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm sản phẩm..." value="{{ request('q') }}">
                <button class="btn btn-outline-light" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <ul class="navbar-nav">
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="dropdownMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-1"></i>{{ Auth::user()->username ?? 'User' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenu">
                        <li><a class="dropdown-item" href="{{ route('frontend.my-account.edit') }}"><i class="fas fa-cog me-2"></i>My Account</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.orders.index') }}"><i class="fas fa-shopping-bag me-2"></i>Track Orders</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.wishlist.index') }}"><i class="fas fa-heart me-2"></i>Wishlist</a></li>
                        <li><a class="dropdown-item" href="{{ route('frontend.notifications.index') }}"><i class="fas fa-bell me-2"></i>Notifications</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('frontend.support') }}"><i class="fas fa-headset me-2"></i>Support</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('frontend.cart.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge bg-danger">
                            @php
                            $cart = session('cart', []);
                            $totalQuantity = array_sum(array_map(fn($item) => $item['quantity'], $cart));
                            @endphp
                            {{ $totalQuantity ?: 0 }}
                        </span>
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Đăng ký</a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
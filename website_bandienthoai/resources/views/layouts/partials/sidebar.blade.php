<aside class="col-md-3 bg-dark text-white p-3">
    <h5 class="text-white mb-4">Admin Menu</h5>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('backend.admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('backend.products.index') }}">Sản phẩm</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('backend.admin.users.index') }}">Quản lý Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('backend.admin.roles.index') }}">Quản lý Roles</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('backend.admin.permissions.index') }}">Quản lý Permissions</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Đăng xuất</a>
        </li>
    </ul>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
</aside>
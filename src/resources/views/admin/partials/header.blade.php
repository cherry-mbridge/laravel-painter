<header class="navbar navbar-expand-md d-print-none">
    <div class="container-xl" style="max-width: 100%;">
        <div class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
        </div>
        <div class="navbar-nav flex-row order-md-last">
            <div class="nav-item dropdown">
                <a href="#" class="btn btn-5" data-bs-toggle="dropdown" aria-label="Open user menu">
                    <i class="ti ti-user me-1"></i>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{ auth()->user()->name}}</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <a href="{{ route('admin.edit', auth()->user()->public_id) }}" class="dropdown-item"><i
                            class="ti ti-edit me-2"></i>編集</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="ti ti-logout me-2"></i>
                            ログアウト
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
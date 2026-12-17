<div class="navbar-expand-md">
    <div class="collapse navbar-collapse" id="navbar-menu">
        <div class="navbar">
            <div class="container-xl">
                <div class="row flex-column flex-md-row flex-fill align-items-center">
                    <div class="col">
                        <nav aria-label="Primary">
                            <ul class="navbar-nav">
                                <li class="nav-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                                    <a href="{{ route('admin.index') }}" class="nav-link">
                                        <span class="nav-link-icon">
                                            <i class="ti ti-building-store"></i>
                                        </span>
                                        <span class="nav-link-title">
                                            admin
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
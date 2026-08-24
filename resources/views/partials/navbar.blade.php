<nav class="navbar navbar-expand app-navbar px-3">
    <div class="d-flex align-items-center">
        <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" type="button" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <a class="navbar-brand fw-semibold mb-0" href="{{ route(auth()->user()->dashboardRouteName()) }}">
            <i class="bi bi-mortarboard-fill text-primary me-1"></i>
            {{ config('app.name') }}
        </a>
    </div>

    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="badge text-bg-secondary text-uppercase d-none d-sm-inline">
            {{ auth()->user()->role->name }}
        </span>
        <div class="dropdown">
            <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5"></i>
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

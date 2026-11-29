<nav class="navbar navbar-expand-lg bg-secondary navbar-dark sticky-top px-4 py-3">
    <a href="{{ route('guest.home') }}" class="navbar-brand d-flex align-items-center me-4">
        <h3 class="text-primary mb-0"><i class="fa fa-utensils me-2"></i>Laperin</h3>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto align-items-center">
            <a href="{{ route('guest.home') }}" class="nav-item nav-link {{ request()->routeIs('guest.home') ? 'active' : '' }}">
                <i class="fa fa-home me-1"></i> Home
            </a>

            @if(Auth::check())
                <span class="nav-item nav-link text-white fw-bold ms-2">
                    <i class="fa fa-user me-1"></i> {{ Auth::user()->name }}
                    <span class="badge bg-primary ms-1">{{ Auth::user()->role }}</span>
                </span>
                @if(Auth::user()->role === 'Admin')
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm ms-2 px-3 rounded-pill">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="d-inline ms-3">
                    @csrf
                    <button type="submit" class="btn btn-danger px-3 rounded-pill">
                        <i class="fa fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('auth.index') }}" class="nav-item nav-link {{ request()->routeIs('auth.index') ? 'active' : '' }}">
                    <i class="fa fa-sign-in-alt me-1"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary ms-3 px-3 rounded-pill">
                    <i class="fa fa-user-plus me-1"></i> Register
                </a>
            @endif
        </div>
    </div>
</nav>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            @if($vendorWebsite?->logo_image)
                <img src="{{ asset('storage/' . $vendorWebsite->logo_image) }}" alt="Logo" height="40">
            @else
                <span class="h4 fw-bold text-primary">{{ $vendorWebsite?->hotel?->name ?? 'Hotel' }}</span>
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                
                {{-- Dynamic Pages --}}
                @if($vendorWebsite?->pages && $vendorWebsite->pages->count() > 0)
                    @foreach($vendorWebsite->pages as $page)
                        @if($page->is_active && $page->show_in_header)
                            <li class="nav-item"><a class="nav-link" href="#">{{ $page->title }}</a></li>
                        @endif
                    @endforeach
                @endif
                
                @auth('guest')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::guard('guest')->user()->firstname }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ url('guest/dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ url('guest/bookings') }}">My Bookings</a></li>
                            <li><a class="dropdown-item" href="{{ url('guest/profile') }}">Profile</a></li>
                            <li><a class="dropdown-item" href="{{ url('guest/wishlist') }}">Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ url('guest/logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item ms-lg-2">
                        <a href="{{ url('guest/login') }}" class="btn btn-outline-primary btn-sm me-2">Login</a>
                        <a href="{{ url('guest/register') }}" class="btn btn-primary btn-sm">Sign Up</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

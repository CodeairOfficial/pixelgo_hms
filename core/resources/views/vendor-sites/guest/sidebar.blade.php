<div class="list-group shadow-sm">
    <a href="{{ url('guest/dashboard') }}" class="list-group-item list-group-item-action {{ request()->is('guest/dashboard*') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
    </a>
    <a href="{{ url('guest/bookings') }}" class="list-group-item list-group-item-action {{ request()->is('guest/bookings*') || request()->is('guest/booking/*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check me-2"></i> My Bookings
    </a>
    <a href="{{ url('guest/wishlist') }}" class="list-group-item list-group-item-action {{ request()->is('guest/wishlist*') ? 'active' : '' }}">
        <i class="fas fa-heart me-2"></i> Wishlist
    </a>
    <a href="{{ url('guest/profile') }}" class="list-group-item list-group-item-action {{ request()->is('guest/profile*') ? 'active' : '' }}">
        <i class="fas fa-user me-2"></i> Profile
    </a>
    <a href="{{ url('guest/reviews') }}" class="list-group-item list-group-item-action {{ request()->is('guest/reviews*') ? 'active' : '' }}">
        <i class="fas fa-star me-2"></i> My Reviews
    </a>
    <form action="{{ url('guest/logout') }}" method="POST" class="d-inline">
        @csrf
        <button class="list-group-item list-group-item-action text-danger border-top-0 rounded-0 rounded-bottom">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </button>
    </form>
</div>

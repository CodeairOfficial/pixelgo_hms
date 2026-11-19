@php
    if (!isset($sidenav)) {
        $sidenav = file_get_contents(resource_path('views/admin/partials/sidenav.json'));
    }
    $sidenav = is_string($sidenav) ? json_decode($sidenav) : $sidenav;

    $settings = file_get_contents(resource_path('views/admin/setting/settings.json'));
    $settings = json_decode($settings);

    $routesData = [];
    foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
        $name = $route->getName();
        if (strpos($name, 'admin') !== false) {
            $routeData = [
                $name => url($route->uri()),
            ];

            $routesData[] = $routeData;
        }
    }
@endphp

<style>
    .navbar-wrapper.app-launcher-header {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
    }
    .navbar-wrapper.app-launcher-header .res-sidebar-open-btn {
        color: #1e293b !important;
    }
    .navbar__action-list li .btn-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(115, 103, 240, 0.08);
        color: #7367f0;
        border: 1px solid rgba(115, 103, 240, 0.15);
        transition: all 0.3s ease;
        text-decoration: none;
        padding: 0;
    }
    .navbar__action-list li .btn-header-icon:hover {
        background: #7367f0;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(115, 103, 240, 0.3);
    }
    .navbar__action-list li .btn-header-icon:hover i,
    .navbar__action-list li button.btn-header-icon:hover i,
    .navbar__action-list li .notification-bell:hover i {
        color: #ffffff !important;
    }
    .navbar__action-list li .btn-header-icon i {
        font-size: 1.3rem;
        margin: 0;
    }
    /* Light mode app launcher header buttons & text */
    .navbar-wrapper.app-launcher-header .navbar__action-list li .btn-header-icon,
    .navbar-wrapper.app-launcher-header .navbar__action-list li button.btn-header-icon {
        background: rgba(115, 103, 240, 0.08) !important;
        color: #7367f0 !important;
        border: 1px solid rgba(115, 103, 240, 0.18) !important;
    }
    .navbar-wrapper.app-launcher-header .navbar__action-list li .btn-header-icon:hover,
    .navbar-wrapper.app-launcher-header .navbar__action-list li button.btn-header-icon:hover {
        background: #7367f0 !important;
        color: #ffffff !important;
        border-color: #7367f0 !important;
        box-shadow: 0 4px 12px rgba(115, 103, 240, 0.3);
    }
    .navbar-wrapper.app-launcher-header .navbar-user__name {
        color: #0f172a !important;
    }
    .navbar-wrapper.app-launcher-header .navbar-user .icon,
    .navbar-wrapper.app-launcher-header .navbar-user .icon i,
    .navbar-wrapper.app-launcher-header .notification-bell,
    .navbar-wrapper.app-launcher-header .notification-bell span,
    .navbar-wrapper.app-launcher-header .notification-bell i {
        color: #475569 !important;
    }
    .navbar-wrapper.app-launcher-header .navbar__action-list li .btn-header-icon i {
        color: #7367f0 !important;
    }
    .navbar-wrapper.app-launcher-header .navbar__action-list li .btn-header-icon:hover i {
        color: #ffffff !important;
    }

    /* Mobile-only responsive header overrides */
    @media (max-width: 575px) {
        /* 1. App Launcher Screen mobile layout (strict single row) */
        .navbar-wrapper.app-launcher-header {
            padding: 8px 12px !important;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 60px !important;
            width: 100vw !important;
            max-width: 100vw !important;
            left: 0 !important;
            right: 0 !important;
            margin: 0 !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__left {
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 0 !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__left img {
            max-height: 28px !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__right {
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__action-list {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__action-list li {
            margin: 0 !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__action-list li .btn-header-icon,
        .navbar-wrapper.app-launcher-header .navbar__action-list li button.btn-header-icon {
            width: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__action-list li .btn-header-icon i,
        .navbar-wrapper.app-launcher-header .navbar__action-list li button.btn-header-icon i {
            font-size: 1.1rem !important;
        }
        .navbar-wrapper.app-launcher-header .profile-dropdown,
        .navbar-wrapper.system-header .profile-dropdown {
            flex: none !important;
            width: auto !important;
            max-width: none !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .navbar-wrapper.app-launcher-header .navbar__right,
        .navbar-wrapper.system-header .navbar__right {
            width: auto !important;
            flex: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .navbar-wrapper.app-launcher-header .profile-dropdown button img {
            width: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
        }

        /* 2. Other Admin Pages mobile layout (strict single row layout) */
        .navbar-wrapper.system-header {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 8px 12px !important;
            height: 60px !important;
        }
        .navbar-wrapper.system-header .navbar__left {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 8px !important;
            margin: 0 !important;
            padding: 0 !important;
            flex-grow: 0 !important;
        }
        .navbar-wrapper.system-header .navbar-search-overlay {
            position: fixed !important;
            top: -100px !important;
            left: 0 !important;
            width: 100% !important;
            height: 60px !important;
            background: #ffffff !important;
            z-index: 1100 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 0 15px !important;
            margin: 0 !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1) !important;
            transition: all 0.3s ease !important;
            opacity: 0 !important;
            visibility: hidden !important;
        }
        .navbar-wrapper.system-header .navbar-search-overlay.active {
            top: 0 !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        .navbar-wrapper.system-header .navbar-search-field {
            width: 100% !important;
            height: 40px !important;
            padding-left: 12px !important;
            padding-right: 45px !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
        }
        .navbar-wrapper.system-header .navbar-search-overlay .search-mobile-close-btn {
            position: absolute !important;
            right: 25px !important;
            left: auto !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            z-index: 1105 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            border: none !important;
        }
        .navbar-wrapper.system-header .navbar-search-overlay .search-mobile-close-btn i {
            position: static !important;
            left: auto !important;
            top: auto !important;
            transform: none !important;
            color: #2c3e50 !important;
            font-size: 1.3rem !important;
        }
        .navbar-wrapper.system-header .navbar__right {
            display: flex !important;
            align-items: center !important;
            margin: 0 !important;
            padding: 0 !important;
            flex-grow: 0 !important;
        }
        .navbar-wrapper.system-header .navbar__action-list {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .navbar-wrapper.system-header .navbar__action-list li {
            margin: 0 !important;
        }
        .navbar-wrapper.system-header .navbar__action-list li .btn-header-icon,
        .navbar-wrapper.system-header .navbar__action-list li button.btn-header-icon {
            width: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
        }
        .navbar-wrapper.system-header .navbar__action-list li .btn-header-icon i,
        .navbar-wrapper.system-header .navbar__action-list li button.btn-header-icon i {
            font-size: 1.1rem !important;
        }
        .navbar-wrapper.system-header .profile-dropdown button img {
            width: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
        }
    }
</style>
<!-- navbar-wrapper start -->
<nav class="navbar-wrapper d-flex flex-nowrap align-items-center justify-content-between px-3 py-2 {{ ((request()->routeIs('admin.dashboard') && !request()->has('app')) || (isset($is_launcher) && $is_launcher)) ? 'app-launcher-header' : 'system-header' }}">
    <div class="navbar__left d-flex align-items-center gap-3">
        @if(!((request()->routeIs('admin.dashboard') && !request()->has('app')) || (isset($is_launcher) && $is_launcher)))
        <button type="button" class="res-sidebar-open-btn me-2"><i class="las la-bars"></i></button>
        <!-- Mobile Search Toggle Button -->
        <button type="button" class="btn-header-icon d-lg-none border-0 search-mobile-toggle-btn me-2" style="background: rgba(115, 103, 240, 0.08); color: #7367f0; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
            <i class="las la-search" style="font-size: 1.1rem;"></i>
        </button>
        <div class="navbar-search-overlay" style="display: none;">
            <form class="navbar-search ms-2">
                <input type="search" name="#0" class="navbar-search-field" id="searchInput" autocomplete="off"
                    placeholder="@lang('Search here...')">
                <!-- Mobile Search Close Button -->
                <button type="button" class="btn border-0 search-mobile-close-btn p-0 ms-2 d-lg-none" style="color: #2c3e50; font-size: 1.3rem;">
                    <i class="las la-times"></i>
                </button>
                <ul class="search-list"></ul>
            </form>
        </div>
        @endif
        @if((request()->routeIs('admin.dashboard') && !request()->has('app')) || (isset($is_launcher) && $is_launcher))
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none me-2">
            <img src="{{ siteLogo() }}" alt="Logo" style="max-height: 38px;">
        </a>
        @endif
    </div>
    <div class="navbar__right">
        <ul class="navbar__action-list d-flex flex-nowrap align-items-center gap-2 mb-0 list-unstyled" style="flex-wrap: nowrap !important;">
            <li class="d-none d-lg-block">
                <a href="{{ route('admin.dashboard') }}" class="btn-header-icon" data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('Dashboard')">
                    <i class="las la-home"></i>
                </a>
            </li>
            @if(version_compare(gs('available_version'),systemDetails()['version'],'>'))
            <li>
                <a href="{{ route('admin.system.update') }}" class="btn-header-icon" style="background: rgba(255, 159, 67, 0.1); color: #ff9f43; border-color: rgba(255, 159, 67, 0.2);" data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('Update Available')">
                    <i class="las la-download"></i>
                </a>
            </li>
            @endif
            <li>
                <a href="{{ route('home') }}" target="_blank" class="btn-header-icon" data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('Visit Website')">
                    <i class="las la-globe"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.setting.system') }}" class="btn-header-icon" data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('System Setting')">
                    <i class="las la-wrench"></i>
                </a>
            </li>
            <li class="dropdown">
                <button type="button" class="btn-header-icon border-0 notification-bell" data-bs-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false">
                    <span data-bs-toggle="tooltip" data-bs-placement="bottom" title="@lang('Unread Notifications')">
                        <i class="las la-bell @if($adminNotificationCount > 0) icon-left-right @endif"></i>
                    </span>
                    @if($adminNotificationCount > 0)
                    <span class="notification-count">{{ $adminNotificationCount <= 9 ? $adminNotificationCount : '9+'}}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu--md p-0 border-0 box--shadow1 dropdown-menu-right">
                    <div class="dropdown-menu__header">
                        <span class="caption">@lang('Notification')</span>
                        @if($adminNotificationCount > 0)
                            <p>@lang('You have') {{ $adminNotificationCount }} @lang('unread notification')</p>
                        @endif
                    </div>
                    <div class="dropdown-menu__body @if(blank($adminNotifications)) d-flex justify-content-center align-items-center @endif">
                        @forelse($adminNotifications as $notification)
                            <a href="{{ route('admin.notification.read',$notification->id) }}"
                                class="dropdown-menu__item">
                                <div class="navbar-notifi">
                                    <div class="navbar-notifi__right">
                                        <h6 class="notifi__title">{{ __($notification->title) }}</h6>
                                        <span class="time"><i class="far fa-clock"></i>
                                            {{ diffForHumans($notification->created_at) }}</span>
                                    </div>
                                </div>
                            </a>
                        @empty
                        <div class="empty-notification text-center">
                            <img src="{{ getImage('assets/images/empty_list.png') }}" alt="empty">
                            <p class="mt-3">@lang('No unread notification found')</p>
                        </div>
                        @endforelse
                    </div>
                    <div class="dropdown-menu__footer">
                        <a href="{{ route('admin.notifications') }}"
                            class="view-all-message">@lang('View all notifications')</a>
                    </div>
                </div>
            </li>
            <li class="dropdown profile-dropdown">
                <button type="button" class="p-0 border-0 bg-transparent" data-bs-toggle="dropdown" data-display="static" aria-haspopup="true"
                    aria-expanded="false">
                    <img src="{{ getImage(getFilePath('adminProfile').'/'. auth()->guard('admin')->user()->image,getFileSize('adminProfile'))}}" alt="image" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover; border: 2px solid rgba(115,103,240,0.2);">
                </button>
                <div class="dropdown-menu dropdown-menu--sm p-0 border-0 box--shadow1 dropdown-menu-right">
                    <a href="{{ route('admin.profile') }}"
                        class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-user-circle"></i>
                        <span class="dropdown-menu__caption">@lang('Profile')</span>
                    </a>

                    <a href="{{ route('admin.password') }}"
                        class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-key"></i>
                        <span class="dropdown-menu__caption">@lang('Password')</span>
                    </a>

                    <a href="{{ route('admin.logout') }}" class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-sign-out-alt"></i>
                        <span class="dropdown-menu__caption">@lang('Logout')</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- navbar-wrapper end -->

@push('style')
<style>
    /* Hide desktop search form globally on system header, search list styling */
    .system-header .navbar-search {
        display: none !important;
    }
    @media (max-width: 575px) {
        /* Keep mobile overlay search container styled when active */
        .system-header .navbar-search-overlay .navbar-search {
            display: flex !important;
        }
    }

    /* System Header Styling for non-launcher pages */
    .system-header {
        background-color: #ffffff !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03) !important;
        border-bottom: none !important;
        position: relative;
    }

    .system-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #3498db, #e67e22, #9b59b6, #1abc9c, #f1c40f, #3498db);
        background-size: 200% 100%;
        animation: gradientMove 5s linear infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    .system-header .navbar-user__name,
    .system-header .icon i,
    .system-header .notification-bell i,
    .system-header .navbar-search i,
    .system-header .navbar-search-field::placeholder,
    .system-header .navbar-search-field,
    .system-header .las.la-ellipsis-v,
    .system-header .res-sidebar-open-btn i {
        color: #2c3e50 !important;
    }

    /* Make search box field align correctly inside mobile overlay */
    @media (max-width: 575px) {
        .navbar-wrapper.system-header .navbar-search-overlay form {
            display: flex !important;
            align-items: center !important;
            width: 100% !important;
        }
        .navbar-wrapper.system-header .navbar-search-overlay {
            justify-content: flex-start !important;
            gap: 10px !important;
        }
        .navbar-wrapper.system-header .navbar-search-overlay .search-list {
            position: absolute !important;
            top: 60px !important;
            left: 0 !important;
            width: 100% !important;
            background: #ffffff !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1) !important;
            border-top: 1px solid #e2e8f0 !important;
            max-height: 250px !important;
            overflow-y: auto !important;
            z-index: 1200 !important;
        }
    }

    .system-header .navbar-search-field {
        background-color: rgba(0, 0, 0, 0.03) !important;
        border: 1px solid rgba(0, 0, 0, 0.05) !important;
        border-radius: 20px;
    }

    .system-header .btn-outline-light {
        color: #2c3e50 !important;
        border-color: #2c3e50 !important;
    }
    .system-header .btn-outline-light:hover {
        background-color: #2c3e50 !important;
        color: #fff !important;
    }
    .system-header .primary--layer i {
        color: #2c3e50 !important;
    }
</style>
@endpush

@push('script')
<script>
    "use strict";
    // Toggle search overlay on mobile
    $(document).on('click', '.search-mobile-toggle-btn', function() {
        $('.navbar-search-overlay').addClass('active');
        setTimeout(function() {
            $('#searchInput').focus();
        }, 100);
    });
    $(document).on('click', '.search-mobile-close-btn', function() {
        $('.navbar-search-overlay').removeClass('active');
    });

    var routes = @json($routesData);
    var settingsData = Object.assign({}, @json($settings), @json($sidenav));

    $('.navbar__action-list .dropdown-menu').on('click', function(event){
        event.stopPropagation();
    });
</script>
<script src="{{ asset('assets/admin/js/search.js') }}"></script>
<script>
    "use strict";
    function getEmptyMessage(){
        return `<li class="text-muted">
                <div class="empty-search text-center">
                    <img src="{{ getImage('assets/images/empty_list.png') }}" alt="empty">
                    <p class="text-muted">No search result found</p>
                </div>
            </li>`
    }
</script>
@endpush

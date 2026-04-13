<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a class="sidebar__main-logo" href="{{ route('guest.dashboard') }}"><img alt="@lang('image')" src="{{ siteLogo() }}"></a>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item {{ menuActive('guest.dashboard') }}">
                    <a class="nav-link" href="{{ route('guest.dashboard') }}">
                        <i class="menu-icon las la-home"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive(['guest.bookings', 'guest.payments'], 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-calendar-check"></i>
                        <span class="menu-title">@lang('Bookings')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['guest.bookings', 'guest.payments'], 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('guest.bookings') }}">
                                <a class="nav-link" href="{{ route('guest.bookings') }}">
                                    <i class="menu-icon las la-list"></i>
                                    <span class="menu-title">@lang('Booking History')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('guest.payments') }}">
                                <a class="nav-link" href="{{ route('guest.payments') }}">
                                    <i class="menu-icon las la-money-bill-wave"></i>
                                    <span class="menu-title">@lang('Payment History')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a class="{{ menuActive(['guest.profile', 'guest.companions', 'guest.kyc', 'guest.password'], 3) }}" href="javascript:void(0)">
                        <i class="menu-icon las la-user-cog"></i>
                        <span class="menu-title">@lang('Settings')</span>
                    </a>
                    <div class="sidebar-submenu {{ menuActive(['guest.profile', 'guest.companions', 'guest.kyc', 'guest.password'], 2) }}">
                        <ul>
                            <li class="sidebar-menu-item {{ menuActive('guest.profile') }}">
                                <a class="nav-link" href="{{ route('guest.profile') }}">
                                    <i class="menu-icon las la-user"></i>
                                    <span class="menu-title">@lang('Profile Setting')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('guest.companions') }}">
                                <a class="nav-link" href="{{ route('guest.companions') }}">
                                    <i class="menu-icon las la-users"></i>
                                    <span class="menu-title">@lang('Manage Companions')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('guest.kyc') }}">
                                <a class="nav-link" href="{{ route('guest.kyc') }}">
                                    <i class="menu-icon las la-user-check"></i>
                                    <span class="menu-title">@lang('KYC Verification')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{ menuActive('guest.password') }}">
                                <a class="nav-link" href="{{ route('guest.password') }}">
                                    <i class="menu-icon las la-lock"></i>
                                    <span class="menu-title">@lang('Change Password')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item">
                    <a class="nav-link" href="javascript:void(0)" onclick="document.getElementById('logout-form').submit()">
                        <i class="menu-icon las la-sign-out-alt"></i>
                        <span class="menu-title">@lang('Logout')</span>
                    </a>
                    <form id="logout-form" action="{{ route('guest.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
        <div class="sidebar__footer text-uppercase text-center" style="position: absolute; bottom: 0; width: 100%; padding: 15px 0; background: inherit; border-top: 1px solid rgba(255,255,255,0.05); z-index: 10;">
            <span class="text--primary fw-bold">{{ __(systemDetails()['name']) }}</span>
            <span class="text--success fw-bold">@lang('V'){{ systemDetails()['version'] }} </span>
        </div>
    </div>
</div>

@push('style')
<style>
    .sidebar__menu-wrapper {
        padding-bottom: 50px;
    }
</style>
@endpush

<!-- navbar-wrapper start -->
<nav class="navbar-wrapper d-flex align-items-center justify-content-between px-3 py-2 bg--dark system-header">
    <div class="navbar__left d-flex align-items-center">
        <button type="button" class="res-sidebar-open-btn me-2 border-0 bg-transparent text-white fs-3"><i class="las la-bars"></i></button>
    </div>
    <div class="navbar__right ms-auto d-flex align-items-center">
        <ul class="navbar__action-list m-0 p-0 list-unstyled d-flex align-items-center">
            <li class="dropdown">
                <button type="button" class="border-0 bg-transparent p-0 d-flex align-items-center" data-bs-toggle="dropdown" data-display="static" aria-haspopup="true" aria-expanded="false" title="{{ auth()->guard('reseller')->user()->username }}">
                    <span class="navbar-user">
                        <span class="navbar-user__thumb"><img src="{{ auth()->guard('reseller')->user()->image ? asset(getFilePath('resellerProfile') . '/' . auth()->guard('reseller')->user()->image) : asset('assets/images/default.png') }}" alt="image" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;"></span>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu--sm dropdown-menu-end dropdown-menu-anim-up border-0 shadow-lg" style="border-radius: 12px; min-width: 180px;">
                    <a href="{{route('reseller.profile')}}" class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-user-circle fs-5 me-2 text--primary"></i>
                        <span class="dropdown-menu__caption">@lang('Profile')</span>
                    </a>
                    <a href="{{route('reseller.change.password')}}" class="dropdown-menu__item d-flex align-items-center px-3 py-2">
                        <i class="dropdown-menu__icon las la-key fs-5 me-2 text--warning"></i>
                        <span class="dropdown-menu__caption">@lang('Password')</span>
                    </a>
                    <a href="{{route('reseller.logout')}}" class="dropdown-menu__item d-flex align-items-center px-3 py-2 text-danger">
                        <i class="dropdown-menu__icon las la-sign-out-alt fs-5 me-2 text-danger"></i>
                        <span class="dropdown-menu__caption">@lang('Logout')</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- navbar-wrapper end -->

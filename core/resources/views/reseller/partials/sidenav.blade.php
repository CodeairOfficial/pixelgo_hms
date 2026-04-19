<div class="sidebar bg--dark">
    <button class="resizer-btn"></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{route('reseller.dashboard')}}" class="sidebar__main-logo"><img src="{{siteLogo()}}" alt="image"></a>
            <button type="button" class="navbar__expand"></button>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item {{menuActive('reseller.dashboard')}}">
                    <a href="{{route('reseller.dashboard')}}" class="nav-link">
                        <i class="menu-icon las la-home"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('reseller.referrals*')}}">
                    <a href="{{route('reseller.referrals')}}" class="nav-link">
                        <i class="menu-icon las la-users"></i>
                        <span class="menu-title">@lang('My Referrals')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('reseller.commissions')}}">
                    <a href="{{route('reseller.commissions')}}" class="nav-link">
                        <i class="menu-icon las la-wallet"></i>
                        <span class="menu-title">@lang('Commissions')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('reseller.withdraw*', 3)}}">
                        <i class="menu-icon las la-hand-holding-usd"></i>
                        <span class="menu-title">@lang('Withdrawals')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive('reseller.withdraw*', 2)}}">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('reseller.withdraw')}}">
                                <a href="{{route('reseller.withdraw')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Withdraw Now')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('reseller.withdraw.history')}}">
                                <a href="{{route('reseller.withdraw.history')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('History')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item {{menuActive('reseller.profile')}}">
                    <a href="{{route('reseller.profile')}}" class="nav-link">
                        <i class="menu-icon las la-user"></i>
                        <span class="menu-title">@lang('Profile')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item {{menuActive('reseller.changelog*')}}">
                    <a href="{{route('reseller.changelog.index')}}" class="nav-link">
                        <i class="menu-icon las la-bullhorn"></i>
                        <span class="menu-title">@lang('Changelogs')</span>
                    </a>
                </li>


                <li class="sidebar-menu-item {{menuActive('reseller.change.password')}}">
                    <a href="{{route('reseller.change.password')}}" class="nav-link">
                        <i class="menu-icon las la-lock"></i>
                        <span class="menu-title">@lang('Change Password')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{route('reseller.logout')}}" class="nav-link">
                        <i class="menu-icon las la-sign-out-alt"></i>
                        <span class="menu-title">@lang('Logout')</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- sidebar end -->

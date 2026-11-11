@php
    $sideBarLinks = json_decode($sidenav, true);
    
    $activeApp = session('active_admin_app', 'dashboard');
    $appMap = [
        'dashboard' => ['dashboard', 'demo_requests', 'contact_submissions', 'gst_reports'],
        'users' => ['manage_users', 'manage_hotels', 'vendor_requests', 'manage_resellers'],
        'finance' => ['deposits', 'withdrawals', 'plans_group'],
        'settings' => ['system_setting', 'cloudflare_settings', 'hotel_attributes', 'manage_locations', 'custom_domains', 'ads'],
        'support' => ['support_ticket', 'contact_submissions', 'demo_requests', 'reports', 'report_and_request', 'extra']
    ];

    // Auto-detect active app if current route matches an app section
    foreach ($appMap as $appName => $keys) {
        foreach ($keys as $k) {
            if (isset($sideBarLinks[$k]['menu_active']) && request()->routeIs($sideBarLinks[$k]['menu_active'])) {
                $activeApp = $appName;
                break 2;
            }
        }
    }

    $allowedKeys = $appMap[$activeApp] ?? $appMap['dashboard'];
    
    // Filter the sidebar links to only include the allowed keys
    $filteredLinks = [];
    foreach ($allowedKeys as $key) {
        if (isset($sideBarLinks[$key])) {
            $filteredLinks[$key] = (object) $sideBarLinks[$key];
            if(isset($filteredLinks[$key]->submenu)){
                $filteredLinks[$key]->submenu = array_map(function($item) {
                    return (object) $item;
                }, $filteredLinks[$key]->submenu);
            }
            if(isset($filteredLinks[$key]->params)){
                $filteredLinks[$key]->params = (object) $filteredLinks[$key]->params;
            }
        }
    }
@endphp

<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{route('admin.dashboard')}}" class="sidebar__main-logo"><img src="{{siteLogo()}}" alt="image"></a>
        </div>
        <div class="sidebar__menu-wrapper">
            <ul class="sidebar__menu">
                @foreach($filteredLinks as $key => $data)
                    @if (@$data->header)
                        <li class="sidebar__menu-header">{{ __($data->header) }}</li>
                    @endif
                    @if(@$data->submenu)
                        <li class="sidebar-menu-item sidebar-dropdown">
                            <a href="javascript:void(0)" class="{{ menuActive(@$data->menu_active, 3) }}">
                                <i class="menu-icon {{ @$data->icon }}"></i>
                                <span class="menu-title">{{ __(@$data->title) }}</span>
                                @foreach(@$data->counters ?? [] as $counter)
                                    @if($$counter > 0)
                                        <span class="menu-badge menu-badge-level-one bg--warning ms-auto">
                                            <i class="fas fa-exclamation"></i>
                                        </span>
                                        @break
                                    @endif
                                @endforeach
                            </a>
                            <div class="sidebar-submenu {{ menuActive(@$data->menu_active, 2) }} ">
                                <ul>
                                    @foreach($data->submenu as $menu)
                                    @php
                                        $submenuParams = null;
                                        if (@$menu->params) {
                                            foreach ($menu->params as $submenuParamVal) {
                                                $submenuParams[] = array_values((array)$submenuParamVal)[0];
                                            }
                                        }
                                    @endphp
                                        <li class="sidebar-menu-item {{ menuActive(@$menu->menu_active) }} ">
                                            <a href="{{ route(@$menu->route_name,$submenuParams) }}" class="nav-link">
                                                <i class="menu-icon las la-dot-circle"></i>
                                                <span class="menu-title">{{ __($menu->title) }}</span>
                                                @php $counter = @$menu->counter; @endphp
                                                @if(@$$counter)
                                                    <span class="menu-badge bg--info ms-auto">{{ @$$counter }}</span>
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        @php
                            $mainParams = null;
                            if (@$data->params) {
                                foreach ($data->params as $paramVal) {
                                    $mainParams[] = array_values((array)$paramVal)[0];
                                }
                            }
                        @endphp
                        <li class="sidebar-menu-item {{ menuActive(@$data->menu_active) }}">
                            <a href="{{ route(@$data->route_name,$mainParams) }}" class="nav-link ">
                                <i class="menu-icon {{ $data->icon }}"></i>
                                <span class="menu-title">{{ __(@$data->title) }}</span>
                                @php $counter = @$data->counter; @endphp
                                @if (@$$counter)
                                    <span class="menu-badge bg--info ms-auto">{{ @$$counter }}</span>
                                @endif
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
        <div class="version-info text-center text-uppercase" style="position: absolute; bottom: 0; width: 100%; padding: 15px 0; background: inherit; border-top: 1px solid rgba(255,255,255,0.05); z-index: 10;">
            <span class="text--primary fw-bold">PixelGo HMS</span>
            <span class="text--success fw-bold">@lang('V'){{systemDetails()['version']}} </span>
        </div>
    </div>
</div>
<!-- sidebar end -->

@push('style')
<style>
    .sidebar__menu-wrapper {
        padding-bottom: 50px;
    }
</style>
@endpush

@push('script')
    <script>
        if($('li').hasClass('active')){
            $('.sidebar__menu-wrapper').animate({
                scrollTop: eval($(".active").offset().top - 320)
            },500);
        }
    </script>
@endpush

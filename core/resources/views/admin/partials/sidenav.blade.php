@php
    $sideBarLinks = json_decode($sidenav, true);
    
    $activeApp = session('active_admin_app', 'all');
    $appMap = [
        'dashboard' => ['dashboard', 'gst_reports'],
        'users' => ['manage_users', 'manage_hotels', 'vendor_requests', 'manage_resellers'],
        'finance' => ['deposits', 'withdrawals', 'plans_group'],
        'settings' => ['system_setting', 'cloudflare_settings', 'hotel_attributes', 'manage_locations', 'custom_domains', 'ads', 'blog_posts'],
        'support' => ['support_ticket', 'contact_submissions', 'demo_requests', 'newsletter_subscribers', 'reports', 'report_and_request', 'extra'],
        'all' => array_keys($sideBarLinks),
    ];
    $allowedKeys = $appMap[$activeApp] ?? array_keys($sideBarLinks);
    
    // Always auto-include the currently active route's menu section so the admin is never blind
    foreach ($sideBarLinks as $k => $item) {
        $menuActive = @$item['menu_active'];
        if ($menuActive && menuActive($menuActive)) {
            if (!in_array($k, $allowedKeys)) {
                $allowedKeys[] = $k;
            }
        }
    }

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
        {{-- Quick Module Switcher inside Sidebar --}}
        <div class="sidebar__module-bar px-3 py-2 mb-2" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <small class="text-uppercase tracking-wider fw-bold" style="font-size: 10px; color: rgba(255,255,255,0.45); letter-spacing: 0.5px;">Module</small>
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none" style="font-size: 11px; color: #7367f0; display: inline-flex; align-items: center; gap: 3px;" title="Open Super Admin Workspace">
                    <i class="las la-th-large"></i> Workspace
                </a>
            </div>
            <div class="d-flex gap-1 justify-content-between">
                <a href="{{ route('admin.switch.mode', ['app' => 'dashboard']) }}" class="btn btn-sm p-1 {{ $activeApp == 'dashboard' ? 'btn--primary' : 'btn--dark' }}" style="flex: 1; font-size: 12px; border-radius: 6px; display: flex; align-items: center; justify-content: center; height: 30px;" title="Analytics Hub" data-bs-toggle="tooltip">
                    <i class="las la-chart-bar"></i>
                </a>
                <a href="{{ route('admin.switch.mode', ['app' => 'users']) }}" class="btn btn-sm p-1 {{ $activeApp == 'users' ? 'btn--primary' : 'btn--dark' }}" style="flex: 1; font-size: 12px; border-radius: 6px; display: flex; align-items: center; justify-content: center; height: 30px;" title="User & Vendor Hub" data-bs-toggle="tooltip">
                    <i class="las la-users-cog"></i>
                </a>
                <a href="{{ route('admin.switch.mode', ['app' => 'finance']) }}" class="btn btn-sm p-1 {{ $activeApp == 'finance' ? 'btn--primary' : 'btn--dark' }}" style="flex: 1; font-size: 12px; border-radius: 6px; display: flex; align-items: center; justify-content: center; height: 30px;" title="Finance & Billing" data-bs-toggle="tooltip">
                    <i class="las la-file-invoice-dollar"></i>
                </a>
                <a href="{{ route('admin.switch.mode', ['app' => 'settings']) }}" class="btn btn-sm p-1 {{ $activeApp == 'settings' ? 'btn--primary' : 'btn--dark' }}" style="flex: 1; font-size: 12px; border-radius: 6px; display: flex; align-items: center; justify-content: center; height: 30px;" title="System Configurator" data-bs-toggle="tooltip">
                    <i class="las la-cogs"></i>
                </a>
                <a href="{{ route('admin.switch.mode', ['app' => 'support']) }}" class="btn btn-sm p-1 {{ $activeApp == 'support' ? 'btn--primary' : 'btn--dark' }}" style="flex: 1; font-size: 12px; border-radius: 6px; display: flex; align-items: center; justify-content: center; height: 30px;" title="Support & Reports" data-bs-toggle="tooltip">
                    <i class="las la-life-ring"></i>
                </a>
                <a href="{{ route('admin.switch.mode', ['app' => 'all']) }}" class="btn btn-sm p-1 {{ $activeApp == 'all' ? 'btn--primary' : 'btn--dark' }}" style="flex: 1; font-size: 12px; border-radius: 6px; display: flex; align-items: center; justify-content: center; height: 30px;" title="All Modules" data-bs-toggle="tooltip">
                    <i class="las la-bars"></i>
                </a>
            </div>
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
        <div class="sidebar__version-footer text-center text-uppercase" style="position: absolute; bottom: 0; left: 0; width: 100%; height: 48px; background: #071251; border-top: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; gap: 8px; z-index: 1000; box-shadow: 0 -4px 12px rgba(0,0,0,0.35);">
            <span style="font-weight: 700; font-size: 11px; letter-spacing: 0.8px; color: #7367f0;">PixelGo HMS</span>
            <span style="background: rgba(40, 199, 111, 0.15); color: #28c76f; font-weight: 700; font-size: 10px; padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(40, 199, 111, 0.3);">V{{systemDetails()['version']}}</span>
        </div>
    </div>
</div>
<!-- sidebar end -->

@push('style')
<style>
    .sidebar {
        height: 100vh !important;
        overflow: hidden !important;
    }
    .sidebar__inner {
        height: 100vh !important;
        position: relative !important;
    }
    .sidebar__menu-wrapper {
        height: calc(100vh - 130px) !important;
        max-height: calc(100vh - 130px) !important;
        overflow-y: auto !important;
        padding-bottom: 60px !important;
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

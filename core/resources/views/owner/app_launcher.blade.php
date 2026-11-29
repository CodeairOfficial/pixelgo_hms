@extends('owner.layouts.master')

@section('content')
<div class="page-wrapper default-version">
    @include('owner.partials.topnav', ['is_launcher' => true])
    
    <div class="body-wrapper" style="padding-left: 0; background: radial-gradient(circle at 50% 0%, #f1f5f9 0%, #f8fafc 50%, #ffffff 100%); min-height: 100vh; overflow-x: hidden;">
        <div class="bodywrapper__inner" style="padding-top: 80px; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: calc(100vh - 80px);">
            
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h1 class="fw-bold tracking-tight mb-2" style="font-size: 2.75rem; color: #0f172a; letter-spacing: -0.03em;">Welcome to Your Business OS</h1>
                    <p class="fs-5" style="color: #64748b; font-weight: 400;">Select an application to start working</p>
                    
                    <div class="mx-auto mt-4 px-3" style="max-width: 500px; position: relative;">
                        <input type="text" id="appSearchInput" class="form-control form-control-lg rounded-pill search-input" placeholder="Search applications..." style="padding-left: 50px; background: #ffffff; border: 1.5px solid #e2e8f0; color: #0f172a; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04); font-size: 0.95rem;">
                        <i class="las la-search" style="position: absolute; left: 35px; top: 16px; font-size: 1.3rem; color: #94a3b8;"></i>
                    </div>
                </div>

                @php
                    $owner = authOwner();
                    $rawModes = $owner ? $owner->business_modes : null;
                    $modes = is_array($rawModes) ? $rawModes : (json_decode($rawModes, true) ?: []);
                    if (empty($modes)) {
                        $modes = ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];
                    }
                    
                    $appIcons = [
                        'hotel' => ['icon' => 'la-hotel', 'color' => '#3b82f6', 'title' => 'Hotel PMS', 'desc' => 'Manage rooms, bookings, and housekeeping'],
                        'restaurant' => ['icon' => 'la-utensils', 'color' => '#f97316', 'title' => 'Restaurant POS', 'desc' => 'Tables, KOT, and billing'],
                        'bar' => ['icon' => 'la-glass-martini', 'color' => '#8b5cf6', 'title' => 'Bar & Inventory', 'desc' => 'Liquor stock and orders'],
                        'banquet' => ['icon' => 'la-glass-cheers', 'color' => '#10b981', 'title' => 'Banquet & Events', 'desc' => 'Events, halls and catering'],
                        'resort' => ['icon' => 'la-umbrella-beach', 'color' => '#eab308', 'title' => 'Resort', 'desc' => 'Packages and activities'],
                    ];
                @endphp

                <!-- Business Models Section -->
                <div class="mb-5">
                    <h5 class="text-center mb-4 fw-bold uppercase text-xs" style="color: #94a3b8; letter-spacing: 0.1em; font-size: 0.75rem;">Business Models</h5>
                    <div class="dock-outer">
                        <div class="dock-panel">
                            @foreach($modes as $mode)
                                @if(isset($appIcons[strtolower($mode)]))
                                    @php $app = $appIcons[strtolower($mode)]; @endphp
                                    <a href="{{ route('owner.switch.mode', ['mode' => $mode]) }}" class="dock-item" data-label="{{ $app['title'] }}" data-desc="{{ $app['desc'] }}">
                                        <div class="dock-icon" style="color: {{ $app['color'] }}; background: #ffffff; border: 1.5px solid rgba(226, 232, 240, 0.9);">
                                            <div class="dock-icon-inner" style="background: {{ $app['color'] }}14; border-radius: 20px; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                                <i class="las {{ $app['icon'] }}"></i>
                                            </div>
                                        </div>
                                        <div class="dock-label d-none d-md-block">{{ $app['title'] }}</div>
                                        <div class="dock-mobile-label d-md-none">{{ $app['title'] }}</div>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Management & Settings Section -->
                <div>
                    <h5 class="text-center mb-4 fw-bold uppercase text-xs" style="color: #94a3b8; letter-spacing: 0.1em; font-size: 0.75rem;">Management & Settings</h5>
                    <div class="dock-outer">
                        <div class="dock-panel">
                             <a href="{{ route('owner.staff.hub') }}" class="dock-item" data-label="HR & Staff" data-desc="Employees & Roles">
                                 <div class="dock-icon" style="color: #ef4444; background: #ffffff; border: 1.5px solid rgba(226, 232, 240, 0.9);">
                                     <div class="dock-icon-inner" style="background: #ef444414; border-radius: 20px; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                         <i class="las la-users"></i>
                                     </div>
                                 </div>
                                 <div class="dock-label d-none d-md-block">HR & Staff</div>
                                 <div class="dock-mobile-label d-md-none">HR & Staff</div>
                             </a>

                             <a href="{{ route('owner.accounting.hub') }}" class="dock-item" data-label="Accounting" data-desc="Reports & GST">
                                 <div class="dock-icon" style="color: #10b981; background: #ffffff; border: 1.5px solid rgba(226, 232, 240, 0.9);">
                                     <div class="dock-icon-inner" style="background: #10b98114; border-radius: 20px; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                         <i class="las la-chart-bar"></i>
                                     </div>
                                 </div>
                                 <div class="dock-label d-none d-md-block">Accounting</div>
                                 <div class="dock-mobile-label d-md-none">Accounting</div>
                             </a>

                             <a href="{{ route('owner.business.settings.index') }}" class="dock-item" data-label="Settings" data-desc="System config">
                                 <div class="dock-icon" style="color: #6366f1; background: #ffffff; border: 1.5px solid rgba(226, 232, 240, 0.9);">
                                     <div class="dock-icon-inner" style="background: #6366f114; border-radius: 20px; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                         <i class="las la-cog"></i>
                                     </div>
                                 </div>
                                 <div class="dock-label d-none d-md-block">Settings</div>
                                 <div class="dock-mobile-label d-md-none">Settings</div>
                             </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('style')
<style>
    /* Topnav integration styling in Light Mode */
    .app-launcher-header {
        background-color: rgba(255, 255, 255, 0.92) !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        border-bottom: 1px solid #e2e8f0 !important;
        backdrop-filter: blur(12px) !important;
        position: fixed;
        width: 100% !important;
        left: 0 !important;
        margin-left: 0 !important;
        padding: 15px 30px !important;
        z-index: 1000;
    }
    
    .app-launcher-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        height: 2px;
        width: 100%;
        background: linear-gradient(90deg, #3b82f6, #f97316, #8b5cf6, #10b981, #eab308, #3b82f6);
        background-size: 200% 100%;
        animation: gradientMove 5s linear infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    .app-launcher-header .navbar-user__name,
    .app-launcher-header .icon i,
    .app-launcher-header .notification-bell i,
    .app-launcher-header .navbar-search i,
    .app-launcher-header .navbar-search-field::placeholder,
    .app-launcher-header .navbar-search-field,
    .app-launcher-header .las.la-ellipsis-v {
        color: #334155 !important;
    }

    .app-launcher-header .navbar-search-field {
        background-color: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        color: #0f172a !important;
    }

    .app-launcher-header .btn-outline-dark {
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }
    .app-launcher-header .btn-outline-dark:hover {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
    }

    .sidebar {
        display: none !important;
    }
    .res-sidebar-open-btn {
        display: none !important;
    }
    .body-wrapper {
        margin-left: 0 !important;
    }

    /* Search Input styling */
    .search-input:focus {
        background: #ffffff !important;
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12) !important;
        color: #0f172a !important;
    }

    /* Dock styling - Desktop in Light Mode */
    .dock-outer {
        margin: 0 auto;
        display: flex;
        max-width: 100%;
        align-items: center;
        justify-content: center;
        padding: 0.5rem;
    }

    .dock-panel {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        width: fit-content;
        gap: 2.2rem;
        border-radius: 36px;
        background: rgba(255, 255, 255, 0.95);
        border: 1.5px solid rgba(226, 232, 240, 0.9);
        padding: 1.25rem 2.8rem;
        box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.08), 0 0 0 1px rgba(255, 255, 255, 0.9) inset;
        backdrop-filter: blur(20px);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .dock-item {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 26px;
        cursor: pointer;
        outline: none;
        width: 100px;
        height: 100px;
        text-decoration: none !important;
        transition: width 0.15s cubic-bezier(0.25, 1, 0.5, 1), height 0.15s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .dock-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        border-radius: 26px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        transition: transform 0.2s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.2s cubic-bezier(0.2, 0.8, 0.2, 1), border-color 0.2s;
        padding: 6px;
    }

    .dock-item:hover .dock-icon {
        border-color: rgba(99, 102, 241, 0.35) !important;
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12);
    }

    .dock-icon i {
        font-size: 3.2rem;
        transition: transform 0.2s;
    }

    .dock-item:hover .dock-icon i {
        transform: scale(1.08);
    }

    .dock-label {
        position: absolute;
        bottom: -2.8rem;
        left: 50%;
        transform: translateX(-50%) translateY(-5px);
        width: max-content;
        white-space: nowrap;
        border-radius: 8px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background-color: #0f172a;
        padding: 0.35rem 0.85rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #ffffff;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.18);
        z-index: 100;
    }

    .dock-item:hover .dock-label {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    /* Tablet Responsiveness */
    @media (min-width: 769px) and (max-width: 1024px) {
        .dock-panel {
            gap: 1.6rem;
            padding: 1rem 2.2rem;
            border-radius: 30px;
        }
        .dock-item {
            width: 85px;
            height: 85px;
            border-radius: 20px;
        }
        .dock-icon {
            border-radius: 20px;
        }
        .dock-icon i {
            font-size: 2.8rem;
        }
        .dock-label {
            bottom: -2.5rem;
        }
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .dock-panel {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            border-radius: 24px;
            padding: 1.5rem 1rem !important;
            gap: 1.5rem 0.8rem !important;
            width: 100%;
            max-width: 420px;
            justify-content: center;
            justify-items: center;
            align-items: start !important;
            background: #ffffff !important;
            border: 1.5px solid #e2e8f0 !important;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06) !important;
        }
        .dock-item {
            width: 100% !important;
            max-width: 90px !important;
            height: auto !important;
            flex-direction: column !important;
            justify-content: flex-start !important;
            align-items: center !important;
            padding-bottom: 5px !important;
        }
        .dock-icon {
            width: 62px !important;
            height: 62px !important;
            border-radius: 18px !important;
            margin-bottom: 8px !important;
            padding: 4px !important;
        }
        .dock-icon-inner {
            border-radius: 14px !important;
        }
        .dock-icon i {
            font-size: 2rem !important;
        }
        .dock-mobile-label {
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
            color: #1e293b !important;
            text-align: center !important;
            width: 100% !important;
            margin-top: 0px !important;
            white-space: normal !important;
            word-break: break-word !important;
            display: block !important;
            background: transparent !important;
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
    }
</style>
@endpush

@push('script')
<script>
    $(document).ready(function() {
        const searchInput = $('#appSearchInput');
        const dockItems = $('.dock-item');

        // Ctrl+K command palette
        $(document).keydown(function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });

        // Search Filter logic
        searchInput.on('input', function() {
            const searchTerm = $(this).val().toLowerCase();

            dockItems.each(function() {
                const item = $(this);
                const label = (item.data('label') || '').toLowerCase();
                const desc = (item.data('desc') || '').toLowerCase();

                if (label.includes(searchTerm) || desc.includes(searchTerm)) {
                    item.css('display', 'inline-flex').fadeIn(200);
                } else {
                    item.fadeOut(200);
                }
            });
        });

        // Dock Hover Proximity Effect for Desktop
        if (!window.matchMedia('(max-width: 768px)').matches) {
            $('.dock-panel').each(function() {
                const panel = $(this);
                const items = panel.find('.dock-item');

                panel.on('mousemove', function(e) {
                    const mouseX = e.clientX;
                    
                    // Determine parameters based on screen size
                    let baseItemSize = 100;
                    let magnification = 140;
                    let distance = 160;

                    if (window.matchMedia('(max-width: 1024px)').matches) {
                        baseItemSize = 85;
                        magnification = 118;
                        distance = 135;
                    }

                    items.each(function() {
                        const item = $(this);
                        const rect = this.getBoundingClientRect();
                        const itemCenterX = rect.left + rect.width / 2;
                        const dist = Math.abs(mouseX - itemCenterX);

                        let size = baseItemSize;
                        if (dist < distance) {
                            const factor = 1 - (dist / distance);
                            size = baseItemSize + (magnification - baseItemSize) * Math.sin(factor * Math.PI / 2);
                        }

                        item.css({
                            width: `${size}px`,
                            height: `${size}px`
                        });
                    });
                });

                panel.on('mouseleave', function() {
                    let baseItemSize = 100;
                    if (window.matchMedia('(max-width: 1024px)').matches) {
                        baseItemSize = 85;
                    }
                    items.css({
                        width: `${baseItemSize}px`,
                        height: `${baseItemSize}px`
                    });
                });
            });
        }
    });
</script>
@endpush
@endsection

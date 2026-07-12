@extends('owner.layouts.master')

@section('content')
<div class="page-wrapper default-version">
    @include('owner.partials.topnav', ['is_launcher' => true])
    
    <div class="body-wrapper" style="padding-left: 0; background: linear-gradient(135deg, #0f0c20 0%, #15102a 50%, #060210 100%); min-height: 100vh; overflow-x: hidden;">
        <div class="bodywrapper__inner" style="padding-top: 80px; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: calc(100vh - 80px);">
            
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h1 class="fw-bold tracking-tight text-white mb-2" style="font-size: 2.8rem; text-shadow: 0 10px 30px rgba(0,0,0,0.5);">Welcome to Your Business OS</h1>
                    <p class="text-white-50 fs-5">Select an application to start working</p>
                    
                    <div class="mx-auto mt-4 px-3" style="max-width: 500px; position: relative;">
                        <input type="text" id="appSearchInput" class="form-control form-control-lg rounded-pill search-input" placeholder="Search" style="padding-left: 50px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); color: #fff;">
                        <i class="las la-search" style="position: absolute; left: 35px; top: 16px; font-size: 1.3rem; color: rgba(255,255,255,0.4);"></i>
                    </div>
                </div>

                @php
                    $owner = authOwner();
                    $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
                    
                    $appIcons = [
                        'hotel' => ['icon' => 'la-hotel', 'color' => '#3498db', 'title' => 'Hotel PMS', 'desc' => 'Manage rooms, bookings, and housekeeping'],
                        'restaurant' => ['icon' => 'la-utensils', 'color' => '#e67e22', 'title' => 'Restaurant POS', 'desc' => 'Tables, KOT, and billing'],
                        'bar' => ['icon' => 'la-glass-martini', 'color' => '#9b59b6', 'title' => 'Bar & Inventory', 'desc' => 'Liquor stock and orders'],
                        'banquet' => ['icon' => 'la-glass-cheers', 'color' => '#1abc9c', 'title' => 'Banquet', 'desc' => 'Events and catering'],
                        'resort' => ['icon' => 'la-umbrella-beach', 'color' => '#f1c40f', 'title' => 'Resort', 'desc' => 'Packages and activities'],
                    ];
                @endphp

                <!-- Business Models Section -->
                <div class="mb-5">
                    <h5 class="text-center mb-4 text-white-50 fw-bold uppercase tracking-wider text-xs">Business Models</h5>
                    <div class="dock-outer">
                        <div class="dock-panel">
                            @foreach($modes as $mode)
                                @if(isset($appIcons[strtolower($mode)]))
                                    @php $app = $appIcons[strtolower($mode)]; @endphp
                                    <a href="{{ route('owner.switch.mode', ['mode' => $mode]) }}" class="dock-item" data-label="{{ $app['title'] }}" data-desc="{{ $app['desc'] }}">
                                        <div class="dock-icon" style="color: {{ $app['color'] }}; background: {{ $app['color'] }}15;">
                                            <i class="las {{ $app['icon'] }}"></i>
                                        </div>
                                        <div class="dock-label">{{ $app['title'] }}</div>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Management & Settings Section -->
                <div>
                    <h5 class="text-center mb-4 text-white-50 fw-bold uppercase tracking-wider text-xs">Management & Settings</h5>
                    <div class="dock-outer">
                        <div class="dock-panel">
                            <a href="{{ route('owner.staff.hub') }}" class="dock-item" data-label="HR & Staff" data-desc="Employees & Roles">
                                <div class="dock-icon" style="color: #e74c3c; background: #e74c3c15;">
                                    <i class="las la-users"></i>
                                </div>
                                <div class="dock-label">HR & Staff</div>
                            </a>

                            <a href="{{ route('owner.accounting.hub') }}" class="dock-item" data-label="Accounting" data-desc="Reports & GST">
                                <div class="dock-icon" style="color: #2ecc71; background: #2ecc7115;">
                                    <i class="las la-chart-bar"></i>
                                </div>
                                <div class="dock-label">Accounting</div>
                            </a>

                            <a href="{{ route('owner.business.settings.index') }}" class="dock-item" data-label="Settings" data-desc="System config">
                                <div class="dock-icon" style="color: #a29bfe; background: #a29bfe15;">
                                    <i class="las la-cog"></i>
                                </div>
                                <div class="dock-label">Settings</div>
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
    /* Topnav integration styling */
    .app-launcher-header {
        background-color: rgba(15, 12, 32, 0.8) !important;
        box-shadow: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px) !important;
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
        background: linear-gradient(90deg, #3498db, #e67e22, #9b59b6, #1abc9c, #f1c40f, #3498db);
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
        color: rgba(255, 255, 255, 0.85) !important;
    }

    .app-launcher-header .navbar-search-field {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    .app-launcher-header .btn-outline-dark {
        color: rgba(255, 255, 255, 0.8) !important;
        border-color: rgba(255, 255, 255, 0.2) !important;
    }
    .app-launcher-header .btn-outline-dark:hover {
        background-color: #fff !important;
        color: #0f0c20 !important;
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
        background: rgba(255,255,255,0.06) !important;
        border-color: #6c5ce7 !important;
        box-shadow: 0 0 25px rgba(108, 92, 231, 0.3) !important;
    }

    /* Dock styling - Desktop (default) */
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
        background: rgba(18, 15, 23, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 1.2rem 2.8rem;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(25px);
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
        transition: width 0.15s cubic-bezier(0.25, 1, 0.5, 1), height 0.15s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .dock-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        border-radius: 26px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        transition: transform 0.2s ease, border-color 0.2s;
    }

    .dock-item:hover .dock-icon {
        border-color: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }

    .dock-icon i {
        font-size: 3.4rem;
    }

    .dock-label {
        position: absolute;
        bottom: -2.8rem;
        left: 50%;
        transform: translateX(-50%) translateY(-5px);
        width: max-content;
        white-space: nowrap;
        border-radius: 0.375rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background-color: rgba(18, 15, 23, 0.95);
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #fff;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease, transform 0.2s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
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
            gap: 2rem 0.8rem !important;
            width: 100%;
            max-width: 420px;
            justify-content: center;
            justify-items: center;
            align-items: start !important;
            background: rgba(18, 15, 23, 0.4);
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
            width: 60px !important;
            height: 60px !important;
            border-radius: 16px !important;
            margin-bottom: 8px !important;
        }
        .dock-icon i {
            font-size: 2rem !important;
        }
        .dock-label {
            position: static !important;
            transform: none !important;
            opacity: 1 !important;
            background: transparent !important;
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin-top: 0px !important;
            font-size: 0.72rem !important;
            font-weight: 500 !important;
            line-height: 1.2 !important;
            color: rgba(255, 255, 255, 0.85) !important;
            text-align: center !important;
            width: 100% !important;
            white-space: normal !important;
            word-break: break-word !important;
            display: block !important;
            pointer-events: none !important;
        }
        .dock-item:hover .dock-label,
        .dock-item:active .dock-label,
        .dock-item:focus .dock-label {
            opacity: 1 !important;
            transform: none !important;
            background: transparent !important;
            background-color: transparent !important;
            box-shadow: none !important;
            border: none !important;
            display: block !important;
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
                const label = item.data('label').toLowerCase();
                const desc = item.data('desc').toLowerCase();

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
                    let magnification = 145;
                    let distance = 160;

                    if (window.matchMedia('(max-width: 1024px)').matches) {
                        baseItemSize = 85;
                        magnification = 120;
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
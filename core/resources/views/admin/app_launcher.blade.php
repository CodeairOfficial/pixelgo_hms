@extends('admin.layouts.master')

@section('content')
<div class="page-wrapper default-version">
    @include('admin.partials.topnav', ['is_launcher' => true])
    
    <div class="body-wrapper" style="padding-left: 0; background-color: #f8f9fa; min-height: 100vh;">
        <div class="bodywrapper__inner" style="padding-top: 80px; display: flex; flex-direction: column; align-items: center;">
            
            <div class="container mt-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold" style="color: #2c3e50;">Super Admin Workspace</h2>
                    <p class="text-muted">Select an administrative module to manage the system</p>
                    
                    <div class="mx-auto mt-4" style="max-width: 500px; position: relative;">
                        <input type="text" id="appSearchInput" class="form-control form-control-lg rounded-pill shadow-sm" placeholder="Search modules or settings... (Ctrl+K)" style="padding-left: 45px; border: 1px solid #e0e0e0;">
                        <i class="las la-search" style="position: absolute; left: 20px; top: 15px; font-size: 1.2rem; color: #a0a0a0;"></i>
                    </div>
                </div>

                @php
                    $appIcons = [
                        'dashboard' => ['icon' => 'la-chart-bar', 'color' => '#3498db', 'title' => 'Analytics Hub', 'desc' => 'System overview and reports'],
                        'users' => ['icon' => 'la-users-cog', 'color' => '#e67e22', 'title' => 'User & Vendor Hub', 'desc' => 'Manage accounts and roles'],
                        'finance' => ['icon' => 'la-file-invoice-dollar', 'color' => '#27ae60', 'title' => 'Finance & Billing', 'desc' => 'Payments, plans and taxes'],
                        'settings' => ['icon' => 'la-cogs', 'color' => '#8e44ad', 'title' => 'System Configurator', 'desc' => 'Global settings and tools'],
                        'support' => ['icon' => 'la-life-ring', 'color' => '#e74c3c', 'title' => 'Support & Reports', 'desc' => 'Tickets and system logs'],
                    ];
                @endphp

                <h5 class="text-center mb-4 text-muted fw-bold">Main Modules</h5>
                <div class="row justify-content-center g-3 g-md-4 mb-5">
                    @foreach($appIcons as $mode => $app)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ route('admin.switch.mode', ['app' => $mode]) }}" class="app-card-link text-decoration-none">
                                <div class="app-card text-center p-3 p-md-4 transition-all h-100" style="border-radius: 20px; background: #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s;">
                                    <div class="app-icon-wrapper mx-auto mb-2 mb-md-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 25%; background: {{ $app['color'] }}15; color: {{ $app['color'] }};">
                                        <i class="las {{ $app['icon'] }}" style="font-size: 2.5rem;"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">{{ $app['title'] }}</h6>
                                    <span class="text-muted small d-none d-md-block" style="font-size: 0.75rem;">{{ $app['desc'] }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</div>

@push('style')
<style>
    /* App Launcher specific header styling to blend seamlessly */
    .app-launcher-header {
        background-color: #f8f9fa !important; /* Match the body wrapper */
        box-shadow: none !important;
        border-bottom: none !important;
        position: fixed;
        width: 100vw !important;
        max-width: 100vw !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        padding: 8px 12px !important;
        z-index: 1000;
    }
    @media (min-width: 576px) {
        .app-launcher-header {
            padding: 15px 30px !important;
        }
    }
    
    /* Animated divider below the header */
    .app-launcher-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #3498db, #e67e22, #27ae60, #8e44ad, #e74c3c, #3498db);
        background-size: 200% 100%;
        animation: gradientMove 5s linear infinite;
    }

    @keyframes gradientMove {
        0% { background-position: 100% 0; }
        100% { background-position: -100% 0; }
    }

    /* Adjust text and icon colors for the light header */
    .app-launcher-header .navbar-user__name,
    .app-launcher-header .icon i,
    .app-launcher-header .notification-bell i,
    .app-launcher-header .navbar-search i,
    .app-launcher-header .navbar-search-field::placeholder,
    .app-launcher-header .navbar-search-field,
    .app-launcher-header .las.la-ellipsis-v {
        color: #2c3e50 !important;
    }

    .app-launcher-header .navbar-search-field {
        background-color: rgba(0, 0, 0, 0.05) !important;
        border: 1px solid rgba(0, 0, 0, 0.1) !important;
    }

    .app-launcher-header .btn-outline-dark {
        color: #2c3e50 !important;
        border-color: #2c3e50 !important;
    }
    .app-launcher-header .btn-outline-dark:hover {
        background-color: #2c3e50 !important;
        color: #fff !important;
    }

    .app-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    /* Hide sidebar and toggle button on launcher page for a clean view */
    .sidebar {
        display: none !important;
    }
    .res-sidebar-open-btn {
        display: none !important;
    }
    .body-wrapper {
        margin-left: 0 !important;
    }
</style>
@endpush

@push('script')
<script>
    function switchAdminModeLauncher(mode) {
        $.post("{{ route('admin.switch.mode') }}", {
            _token: "{{ csrf_token() }}",
            app: mode
        }, function(response) {
            if (response.status === 'success') {
                window.location.href = "{{ route('admin.dashboard') }}?app=1";
            }
        });
    }

    // Global command palette (Ctrl+K) and Search filtering
    $(document).ready(function() {
        const searchInput = $('#appSearchInput');
        const appCards = $('.app-card-link');

        // Ctrl+K to focus search
        $(document).keydown(function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });

        // Filter apps based on input
        searchInput.on('input', function() {
            const searchTerm = $(this).val().toLowerCase();

            appCards.each(function() {
                const card = $(this);
                const title = card.find('h6').text().toLowerCase();
                const desc = card.find('span').text().toLowerCase();

                if (title.includes(searchTerm) || desc.includes(searchTerm)) {
                    card.parent().fadeIn(200); // .col element
                } else {
                    card.parent().fadeOut(200);
                }
            });
        });
    });
</script>
@endpush
@endsection
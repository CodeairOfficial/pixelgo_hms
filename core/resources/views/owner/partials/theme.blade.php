@php
    $activeMode = activeBusinessMode();
    $themes = [
        'hotel' => [
            'primary' => '#4634ff',
            'primary_hover' => '#301fe6',
            'primary_rgba' => 'rgba(70, 52, 255, 0.1)',
            'gradient' => 'linear-gradient(135deg, #4634ff, #301fe6)',
            'font' => "'Poppins', sans-serif",
            'bg_color' => '#f4f7f6',
            'card_bg' => '#ffffff',
            'card_radius' => '10px',
            'card_shadow' => '0 4px 15px rgba(0,0,0,0.03)',
            'border_style' => '1px solid rgba(52,152,219,0.1)',
            'heading_color' => '#2c3e50',
            'sidebar_bg' => '#1e293b',
            'sidebar_color' => '#f8fafc',
            'table_header_bg' => '#f8fafc',
            'modal_radius' => '10px'
        ],
        'restaurant' => [
            'primary' => '#ea580c',
            'primary_hover' => '#c2410c',
            'primary_rgba' => 'rgba(234, 88, 12, 0.1)',
            'gradient' => 'linear-gradient(135deg, #ea580c, #c2410c)',
            'font' => "'Nunito', sans-serif",
            'bg_color' => '#fff8f2',
            'card_bg' => '#ffffff',
            'card_radius' => '16px',
            'card_shadow' => '0 6px 20px rgba(230, 126, 34, 0.06)',
            'border_style' => '1px dashed rgba(230,126,34,0.3)',
            'heading_color' => '#5e3a1f',
            'sidebar_bg' => '#2b1b10',
            'sidebar_color' => '#fdf6f0',
            'table_header_bg' => '#fff1e6',
            'modal_radius' => '16px'
        ],
        'bar' => [
            'primary' => '#8b5cf6',
            'primary_hover' => '#7c3aed',
            'primary_rgba' => 'rgba(139, 92, 246, 0.1)',
            'gradient' => 'linear-gradient(135deg, #8b5cf6, #7c3aed)',
            'font' => "'Montserrat', sans-serif",
            'bg_color' => '#f9f6fa',
            'card_bg' => '#ffffff',
            'card_radius' => '8px',
            'card_shadow' => '0 8px 25px rgba(155, 89, 182, 0.12)',
            'border_style' => 'none',
            'heading_color' => '#3b2046',
            'sidebar_bg' => '#1a1025',
            'sidebar_color' => '#e8dcf0',
            'table_header_bg' => '#f3eef5',
            'modal_radius' => '8px'
        ],
        'banquet' => [
            'primary' => '#db2777',
            'primary_hover' => '#be185d',
            'primary_rgba' => 'rgba(219, 39, 119, 0.1)',
            'gradient' => 'linear-gradient(135deg, #db2777, #be185d)',
            'font' => "'Playfair Display', serif",
            'bg_color' => '#f2fbf9',
            'card_bg' => '#ffffff',
            'card_radius' => '0px',
            'card_shadow' => '0 2px 10px rgba(0,0,0,0.05)',
            'border_style' => '1px solid rgba(26,188,156,0.3)',
            'heading_color' => '#0c3b31',
            'sidebar_bg' => '#0b2922',
            'sidebar_color' => '#e0f5f0',
            'table_header_bg' => '#e8f8f5',
            'modal_radius' => '0px'
        ],
        'resort' => [
            'primary' => '#0d9488',
            'primary_hover' => '#0f766e',
            'primary_rgba' => 'rgba(13, 148, 136, 0.1)',
            'gradient' => 'linear-gradient(135deg, #0d9488, #0f766e)',
            'font' => "'Lato', sans-serif",
            'bg_color' => '#f0fdf4',
            'card_bg' => '#ffffff',
            'card_radius' => '24px',
            'card_shadow' => '0 10px 30px rgba(39,174,96,0.08)',
            'border_style' => 'none',
            'heading_color' => '#144026',
            'sidebar_bg' => '#0f331d',
            'sidebar_color' => '#e6f7ec',
            'table_header_bg' => '#e6f7ec',
            'modal_radius' => '24px'
        ]
    ];
    $currentTheme = $themes[$activeMode] ?? $themes['hotel'];
@endphp

@if($activeMode === 'restaurant')
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
@elseif($activeMode === 'bar')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@elseif($activeMode === 'banquet')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
@elseif($activeMode === 'resort')
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
@endif

<style>
    :root {
        --base-color: {{ $currentTheme['primary'] }};
        --base-color-hover: {{ $currentTheme['primary_hover'] }};
        --base-color-rgba: {{ $currentTheme['primary_rgba'] }};
        --base-gradient: {{ $currentTheme['gradient'] }};
        --theme-font: {!! $currentTheme['font'] !!};
        
        /* New Comprehensive Theme Variables */
        --bg-color: {{ $currentTheme['bg_color'] }};
        --card-bg: {{ $currentTheme['card_bg'] }};
        --card-radius: {{ $currentTheme['card_radius'] }};
        --card-shadow: {{ $currentTheme['card_shadow'] }};
        --border-style: {{ $currentTheme['border_style'] }};
        --heading-color: {{ $currentTheme['heading_color'] }};
        --sidebar-bg: {{ $currentTheme['sidebar_bg'] }};
        --sidebar-color: {{ $currentTheme['sidebar_color'] }};
        --table-header-bg: {{ $currentTheme['table_header_bg'] }};

        --modal-radius: {{ $currentTheme['modal_radius'] }};

        /* Responsive Sidebar Architecture - Generous Width for Counters & Labels */
        --sidebar-w: 350px;
    }

    @media (min-width: 1200px) {
        :root { --sidebar-w: 360px; }
    }
    @media (min-width: 1400px) {
        :root { --sidebar-w: 380px; }
    }
    @media (min-width: 1680px) {
        :root { --sidebar-w: 400px; }
    }
    @media (min-width: 2000px) {
        :root { --sidebar-w: 430px; }
    }

    .sidebar {
        width: var(--sidebar-w) !important;
        transition: width 0.3s ease, left 0.3s ease !important;
    }
    .navbar-wrapper {
        margin-left: var(--sidebar-w) !important;
        transition: margin-left 0.3s ease !important;
    }
    .body-wrapper {
        margin-left: var(--sidebar-w) !important;
        transition: margin-left 0.3s ease !important;
    }

    @media (max-width: 991px) {
        :root { --sidebar-w: 320px; }
        .sidebar {
            left: calc(-1 * var(--sidebar-w) - 20px) !important;
        }
        .sidebar.open {
            left: 0 !important;
        }
        .navbar-wrapper,
        .body-wrapper {
            margin-left: 0 !important;
        }
    }

    .sidebar.active {
        width: 80px !important;
    }
    .navbar-wrapper.active,
    .body-wrapper.active {
        margin-left: 80px !important;
    }

    /* All Sidebar Items (Top-level + Submenu): Flex, Never Wrap, Keep Counters Prominent */
    .sidebar__menu .sidebar-menu-item > a,
    .sidebar__menu .sidebar-submenu .sidebar-menu-item > a,
    .sidebar__menu a.nav-link {
        display: flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
        white-space: nowrap !important;
        padding: 10px 24px 10px 16px !important;
        min-height: 42px !important;
        box-sizing: border-box !important;
        width: 100% !important;
        text-decoration: none !important;
    }

    .sidebar__menu .sidebar-submenu .sidebar-menu-item > a {
        padding: 8px 24px 8px 34px !important;
        min-height: 38px !important;
    }

    .sidebar__menu .menu-icon {
        flex-shrink: 0 !important;
        width: 22px !important;
        min-width: 22px !important;
        margin-right: 12px !important;
        font-size: 1.15rem !important;
        text-align: center !important;
    }

    .sidebar__menu .sidebar-submenu .menu-icon {
        flex-shrink: 0 !important;
        width: 16px !important;
        min-width: 16px !important;
        margin-right: 10px !important;
        font-size: 0.85rem !important;
    }

    .sidebar__menu .menu-title,
    .sidebar__menu .sidebar-submenu .menu-title {
        flex: 1 1 auto !important;
        min-width: 0 !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        line-height: 1.25 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        margin-right: 12px !important;
    }

    .sidebar__menu .sidebar-submenu .menu-title {
        font-size: 0.825rem !important;
    }

    /* Counter Badges - Fixed width pill, never wraps or drops below */
    .sidebar__menu .menu-badge,
    .sidebar__menu .badge,
    .sidebar__menu .sidebar-submenu .menu-badge,
    .sidebar__menu .pill {
        flex-shrink: 0 !important;
        margin-left: auto !important;
        margin-right: 0 !important;
        white-space: nowrap !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 2px 9px !important;
        min-width: 26px !important;
        height: 22px !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        border-radius: 999px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3) !important;
    }

    /* Dropdown Parents: Space for Arrow & Badge */
    .sidebar__menu .sidebar-dropdown > a {
        padding-right: 52px !important;
        position: relative !important;
    }

    .sidebar__menu .sidebar-dropdown > a .menu-badge,
    .sidebar__menu .sidebar-dropdown > a .badge {
        margin-left: auto !important;
        margin-right: 14px !important;
    }

    .sidebar__menu .sidebar-dropdown > a::before {
        position: absolute !important;
        right: 18px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        pointer-events: none !important;
    }

    .sidebar__menu .sidebar-dropdown > a.side-menu--open::before {
        transform: translateY(-50%) rotate(180deg) !important;
    }

    .sidebar__logo {
        padding: 15px 18px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .sidebar__main-logo img {
        max-width: 100% !important;
        max-height: 52px !important;
        object-fit: contain !important;
    }

    .sidebar__version-footer,
    .sidebar__footer {
        position: absolute !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 48px !important;
        background: #0c1022 !important;
        border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        z-index: 1000 !important;
        box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.35) !important;
        box-sizing: border-box !important;
        letter-spacing: 0.5px !important;
        font-size: 0.75rem !important;
    }

    body {
        font-family: var(--theme-font) !important;
        background-color: var(--bg-color) !important;
        color: #4a5568;
    }

    h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
        color: var(--heading-color) !important;
        font-family: var(--theme-font) !important;
    }

    /* Global Overrides */
    .bg--primary, .bg-primary { background-color: var(--base-color) !important; }
    .text--primary, .text-primary { color: var(--base-color) !important; }
    .border--primary, .border-primary { border-color: var(--base-color) !important; }
    
    .badge--primary, .badge-primary {
        background-color: var(--base-color-rgba) !important;
        color: var(--base-color) !important;
        border: 1px solid var(--base-color) !important;
        border-radius: var(--card-radius) !important;
    }

    /* Buttons */
    .btn {
        border-radius: calc(var(--card-radius) / 2) !important;
        font-family: var(--theme-font) !important;
    }
    
    .btn--primary, .btn-primary {
        background-color: var(--base-color) !important;
        border-color: var(--base-color) !important;
        color: #fff !important;
        transition: all 0.3s ease;
    }
    
    .btn--primary i, .btn-primary i, .btn--dark i, .btn-dark i, .btn--success i, .btn-success i, .btn--info i, .btn-info i, .btn--warning i, .btn-warning i, .btn--danger i, .btn-danger i {
        color: #ffffff !important;
    }
    
    .btn--primary:hover, .btn-primary:hover {
        background-color: var(--base-color-hover) !important;
        border-color: var(--base-color-hover) !important;
        box-shadow: 0 5px 15px var(--base-color-rgba) !important;
        transform: translateY(-2px);
    }
    
    .btn-outline--primary, .btn-outline-primary {
        color: var(--base-color) !important;
        border-color: var(--base-color) !important;
        transition: all 0.3s ease;
    }
    
    .btn-outline--primary:hover, .btn-outline-primary:hover {
        background-color: var(--base-color) !important;
        color: #fff !important;
        box-shadow: 0 5px 15px var(--base-color-rgba) !important;
        transform: translateY(-2px);
    }

    /* System Header Design (from App Launcher) */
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

    /* Cards Structure */
    /* S14 fix: the theme card background used to beat every bg--*
       utility (same specificity, later in source order, both
       !important), so shortcut cards with bg--primary/info/success/
       warning rendered white-on-white - white bg from here, white
       text from app.css `*[class*="bg"]`. A card that explicitly
       carries a bg--* utility keeps its utility colour; every other
       card still gets the theme card background. */
    .card:not([class*="bg--"]), .custom--card:not([class*="bg--"]), .widget-two:not([class*="bg--"]), .dashboard-widget:not([class*="bg--"]) {
        background-color: var(--card-bg) !important;
        border-radius: var(--card-radius) !important;
        box-shadow: var(--card-shadow) !important;
        border: var(--border-style) !important;
        transition: all 0.3s ease;
    }

    .card-header, .custom--card .card-header {
        background-color: transparent !important;
        border-bottom: var(--border-style) !important;
        border-radius: var(--card-radius) var(--card-radius) 0 0 !important;
    }

    /* Modals */
    .modal-content {
        border-radius: var(--modal-radius) !important;
        border: var(--border-style) !important;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15) !important;
    }
    
    .modal-header {
        background-color: var(--bg-color) !important;
        border-radius: var(--modal-radius) var(--modal-radius) 0 0 !important;
        border-bottom: var(--border-style) !important;
    }

    /* Tables */
    .table-responsive .table {
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table-responsive .table thead th {
        background-color: var(--table-header-bg) !important;
        color: var(--heading-color) !important;
        border-bottom: 2px solid var(--base-color) !important;
        font-family: var(--theme-font) !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .table-responsive .table tbody tr td {
        border-bottom: 1px solid rgba(0,0,0,0.05);
        vertical-align: middle;
    }

    /* Sidebar Overrides - Completely Responsive & Flawless Spacing */
    .sidebar {
        background-color: var(--sidebar-bg) !important;
        box-shadow: 2px 0 15px rgba(0,0,0,0.05);
    }
    
    .sidebar__menu {
        padding: 0 14px !important;
    }

    .sidebar__menu .sidebar-menu-item {
        margin-bottom: 6px !important;
    }

    .sidebar__menu .sidebar-menu-item > a {
        color: var(--sidebar-color) !important;
        border-radius: 10px !important;
        padding: 12px 16px !important;
        margin: 0 !important;
        opacity: 0.85;
        display: flex !important;
        align-items: center !important;
        border-left: none !important;
        transition: all 0.25s ease !important;
    }
    
    .sidebar__menu .sidebar-menu-item > a .menu-icon {
        margin-right: 12px !important;
        font-size: 1.3rem !important;
        flex-shrink: 0;
    }

    .sidebar__menu .sidebar-menu-item > a:hover {
        background-color: rgba(255,255,255,0.08) !important;
        padding-left: 20px !important;
        opacity: 1;
    }

    .sidebar__menu .sidebar-menu-item.active > a {
        background-color: var(--base-color) !important;
        color: #ffffff !important;
        border: none !important;
        opacity: 1;
        box-shadow: 0 4px 12px var(--base-color-rgba) !important;
    }
    
    .sidebar__menu .sidebar-menu-item.active > a i,
    .sidebar__menu .sidebar-menu-item.active > a .menu-icon {
        color: #ffffff !important;
    }

    .sidebar__menu .sidebar-submenu {
        background-color: rgba(0,0,0,0.15) !important;
        margin: 4px 0 8px 0 !important;
        padding: 6px 0 !important;
        border-radius: 10px !important;
        border: 1px solid rgba(255,255,255,0.05);
    }

    .sidebar__menu .sidebar-submenu .sidebar-menu-item > a {
        padding: 10px 16px 10px 42px !important;
        font-size: 0.9rem !important;
    }

    .sidebar__menu .sidebar-submenu .sidebar-menu-item > a:hover {
        padding-left: 46px !important;
    }

    .sidebar__menu-header {
        color: rgba(255,255,255,0.4) !important;
        font-family: var(--theme-font) !important;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* App Card Hover Animation */
    .app-card:hover {
        border-color: var(--base-color) !important;
        box-shadow: 0 15px 30px var(--base-color-rgba) !important;
    }
    
    /* Links and Typography */
    a { color: var(--base-color); text-decoration: none; }
    a:hover { color: var(--base-color-hover); }

    /* Form controls */
    .form-control, .select2-container--default .select2-selection--single {
        border-radius: calc(var(--card-radius) / 2) !important;
        border: 1px solid rgba(0,0,0,0.1) !important;
        background-color: #fff !important;
    }
    
    .form-control:focus {
        border-color: var(--base-color) !important;
        box-shadow: 0 0 0 0.25rem var(--base-color-rgba) !important;
    }
    
    .form-check-input:checked {
        background-color: var(--base-color) !important;
        border-color: var(--base-color) !important;
    }

    /* Pagination */
    .pagination .page-item .page-link {
        border-radius: calc(var(--card-radius) / 3);
        margin: 0 3px;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .pagination .page-item.active .page-link {
        background-color: var(--base-color) !important;
        border-color: var(--base-color) !important;
        box-shadow: 0 3px 10px var(--base-color-rgba);
    }

    /* Tabs */
    .nav-tabs {
        border-bottom: 2px solid rgba(0,0,0,0.05);
    }
    
    .nav-tabs .nav-link {
        border: none !important;
        color: #718096;
        font-weight: 500;
        padding: 10px 20px;
        border-radius: calc(var(--card-radius) / 2) calc(var(--card-radius) / 2) 0 0 !important;
    }
    
    .nav-tabs .nav-link:hover {
        background-color: rgba(0,0,0,0.02);
        color: var(--base-color);
    }
    
    .nav-tabs .nav-link.active {
        color: var(--base-color) !important;
        background-color: transparent !important;
        border-bottom: 3px solid var(--base-color) !important;
    }

    /* Dashboard Widgets specific */
    .dashboard-w1 {
        background: var(--base-gradient) !important;
        color: #fff !important;
        border: none !important;
    }
    .dashboard-w1 .details .amount, .dashboard-w1 .details .desciption {
        color: #fff !important;
    }

    /* Selection */
    ::selection {
        background: var(--base-color-rgba);
        color: var(--base-color);
    }

    /* Premium overrides for parent menu and floating elements */
    .sidebar__menu .sidebar-menu-item .side-menu--open,
    .sidebar__menu .sidebar-menu-item.active > a {
        background-color: var(--base-color) !important;
        color: #ffffff !important;
        border: none !important;
        opacity: 1;
        box-shadow: 0 4px 12px var(--base-color-rgba) !important;
    }
    
    .sidebar__menu .sidebar-menu-item .side-menu--open i,
    .sidebar__menu .sidebar-menu-item.active > a i,
    .sidebar__menu .sidebar-menu-item .side-menu--open .menu-icon,
    .sidebar__menu .sidebar-menu-item.active > a .menu-icon {
        color: #ffffff !important;
    }
    
    .custom-floating-nav-orb {
        background: var(--base-color) !important;
    }
    
    .custom-floating-nav-orb:hover {
        background: var(--base-color-hover) !important;
        box-shadow: 0 8px 25px var(--base-color-rgba) !important;
    }
    
    .flyout-card .icon-wrapper {
        background: var(--base-color-rgba) !important;
        color: var(--base-color) !important;
    }

    /* Modal border focus */
    .flyout-card:hover {
        border-color: var(--base-color) !important;
        box-shadow: 0 10px 25px var(--base-color-rgba) !important;
    }
</style>

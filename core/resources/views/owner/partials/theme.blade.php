@php
    $activeMode = activeBusinessMode();
    $themes = [
        'hotel' => [
            'primary' => '#3498db',
            'primary_hover' => '#2980b9',
            'primary_rgba' => 'rgba(52, 152, 219, 0.1)',
            'gradient' => 'linear-gradient(135deg, #3498db, #2980b9)',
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
            'primary' => '#e67e22',
            'primary_hover' => '#d35400',
            'primary_rgba' => 'rgba(230, 126, 34, 0.1)',
            'gradient' => 'linear-gradient(135deg, #e67e22, #d35400)',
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
            'primary' => '#9b59b6',
            'primary_hover' => '#8e44ad',
            'primary_rgba' => 'rgba(155, 89, 182, 0.1)',
            'gradient' => 'linear-gradient(135deg, #9b59b6, #8e44ad)',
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
            'primary' => '#1abc9c',
            'primary_hover' => '#16a085',
            'primary_rgba' => 'rgba(26, 188, 156, 0.1)',
            'gradient' => 'linear-gradient(135deg, #1abc9c, #16a085)',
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
            'primary' => '#27ae60',
            'primary_hover' => '#2ecc71',
            'primary_rgba' => 'rgba(39, 174, 96, 0.1)',
            'gradient' => 'linear-gradient(135deg, #27ae60, #2ecc71)',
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
    .card, .custom--card, .widget-two, .dashboard-widget {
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

    /* Sidebar Overrides */
    .sidebar {
        background-color: var(--sidebar-bg) !important;
    }
    
    .sidebar__menu .sidebar-menu-item > a {
        color: var(--sidebar-color) !important;
        border-radius: calc(var(--card-radius) / 2);
        margin: 0 10px;
        opacity: 0.8;
    }
    
    .sidebar__menu .sidebar-menu-item > a:hover {
        background-color: rgba(255,255,255,0.05) !important;
        opacity: 1;
    }

    .sidebar__menu .sidebar-menu-item.active > a {
        background-color: var(--base-color-rgba) !important;
        color: var(--base-color) !important;
        border-right: 3px solid var(--base-color) !important;
        background: var(--card-bg) !important; /* Stand out more */
        opacity: 1;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .sidebar__menu .sidebar-menu-item.active > a i {
        color: var(--base-color) !important;
    }

    .sidebar__menu .sidebar-submenu {
        background-color: rgba(0,0,0,0.1) !important;
        margin: 0 10px;
        border-radius: calc(var(--card-radius) / 2);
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
</style>

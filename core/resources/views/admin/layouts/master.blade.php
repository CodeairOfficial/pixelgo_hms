<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ gs()->siteName($pageTitle ?? '') }}</title>

    <link rel="shortcut icon" type="image/png" href="{{siteFavicon()}}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{asset('assets/admin/css/vendor/bootstrap-toggle.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/global/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/global/css/line-awesome.min.css')}}">

    @stack('style-lib')

    <link rel="stylesheet" href="{{asset('assets/global/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/admin/css/app.css')}}">

    <style>
        /* Responsive Sidebar Architecture for Super Admin - Generous Width for Counters & Labels */
        :root {
            --sidebar-w: 300px;
        }
        @media (min-width: 1200px) {
            :root { --sidebar-w: 320px; }
        }
        @media (min-width: 1400px) {
            :root { --sidebar-w: 340px; }
        }
        @media (min-width: 1680px) {
            :root { --sidebar-w: 370px; }
        }
        @media (min-width: 2000px) {
            :root { --sidebar-w: 400px; }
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
            :root { --sidebar-w: 300px; }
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

        /* Sidebar Item & Typography Optimizations: Flex, No Wrap, Prominent Badges */
        .sidebar__menu {
            padding: 10px 10px 30px 10px !important;
        }
        .sidebar__menu .sidebar-menu-item {
            margin-top: 3px !important;
        }
        .sidebar__menu .sidebar-menu-item > a,
        .sidebar__menu .sidebar-submenu .sidebar-menu-item > a,
        .sidebar__menu a.nav-link {
            display: flex !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            white-space: nowrap !important;
            padding: 10px 14px !important;
            min-height: 42px !important;
            border-radius: 8px !important;
            box-sizing: border-box !important;
            width: 100% !important;
            text-decoration: none !important;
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
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            margin-right: 8px !important;
        }
        .sidebar__menu .sidebar-submenu .menu-title {
            font-size: 0.825rem !important;
        }
        .sidebar__menu .menu-badge,
        .sidebar__menu .badge,
        .sidebar__menu .sidebar-submenu .menu-badge,
        .sidebar__menu .pill {
            flex-shrink: 0 !important;
            margin-left: auto !important;
            white-space: nowrap !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 2px 8px !important;
            min-width: 24px !important;
            height: 20px !important;
            font-size: 0.72rem !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            border-radius: 10px !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.25) !important;
        }
        .sidebar__menu .sidebar-dropdown > a {
            padding-right: 40px !important;
            position: relative !important;
        }
        .sidebar__menu .sidebar-dropdown > a .menu-badge,
        .sidebar__menu .sidebar-dropdown > a .badge {
            margin-left: auto !important;
            margin-right: 8px !important;
        }
        .sidebar__menu .sidebar-dropdown > a::before {
            position: absolute !important;
            right: 14px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            pointer-events: none !important;
        }
        .sidebar__menu .sidebar-dropdown > a.side-menu--open::before {
            transform: translateY(-50%) rotate(180deg) !important;
        }
        .sidebar__menu .sidebar-submenu {
            padding: 4px 6px !important;
            margin: 3px 0 6px 0 !important;
        }
        .sidebar__menu .sidebar-submenu .sidebar-menu-item > a {
            padding: 8px 14px 8px 34px !important;
            min-height: 38px !important;
            font-size: 0.82rem !important;
            border-radius: 6px !important;
        }
        .sidebar__menu .sidebar-submenu .sidebar-menu-item > a .menu-title {
            font-size: 0.82rem !important;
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
            background: #071251 !important;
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
    </style>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @stack('style')
</head>
<body>
@yield('content')




<script src="{{asset('assets/global/js/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('assets/global/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/admin/js/vendor/bootstrap-toggle.min.js')}}"></script>
<script src="{{ asset('assets/global/js/cu-modal.js') }}"></script>


@include('partials.notify')
@stack('script-lib')

<script src="{{ asset('assets/global/js/nicEdit.js') }}"></script>

<script src="{{asset('assets/global/js/select2.min.js')}}"></script>
<script src="{{asset('assets/global/js/google-maps.js')}}"></script>
<script src="{{asset('assets/admin/js/app.js')}}"></script>

{{-- LOAD NIC EDIT --}}
<script>
    "use strict";
    bkLib.onDomLoaded(function() {
        $( ".nicEdit" ).each(function( index ) {
            $(this).attr("id","nicEditor"+index);
            new nicEditor({fullPanel : true}).panelInstance('nicEditor'+index,{hasPanel : true});
        });
    });

    (function($){
        $( document ).on('mouseover ', '.nicEdit-main,.nicEdit-panelContain',function(){
            $('.nicEdit-main').focus();
        });

        $('.breadcrumb-nav-open').on('click', function() {
            $(this).toggleClass('active');
            $('.breadcrumb-nav').toggleClass('active');
        });

        $('.breadcrumb-nav-close').on('click', function() {
            $('.breadcrumb-nav').removeClass('active');
        });

        if($('.topTap').length){
            $('.breadcrumb-nav-open').removeClass('d-none');
        }
    })(jQuery);

    function switchAdminMode(app) {
        fetch("{{ route('admin.switch.mode') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ app: app })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                window.location.href = "{{ route('admin.dashboard') }}?app=1";
            } else {
                notify('error', data.message || 'Error switching mode');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
</script>

@stack('script')


</body>
</html>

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
        /* Responsive Sidebar Architecture for Super Admin */
        :root {
            --sidebar-w: 265px;
        }
        @media (min-width: 1200px) {
            :root { --sidebar-w: 285px; }
        }
        @media (min-width: 1400px) {
            :root { --sidebar-w: 305px; }
        }
        @media (min-width: 1680px) {
            :root { --sidebar-w: 330px; }
        }
        @media (min-width: 2000px) {
            :root { --sidebar-w: 360px; }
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
            :root { --sidebar-w: 285px; }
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

        /* Sidebar Item & Typography Optimizations */
        .sidebar__menu {
            padding: 10px 10px 30px 10px !important;
        }
        .sidebar__menu .sidebar-menu-item {
            margin-top: 3px !important;
        }
        .sidebar__menu .sidebar-menu-item > a {
            display: flex !important;
            align-items: center !important;
            padding: 10px 14px !important;
            min-height: 42px;
            border-radius: 8px !important;
            box-sizing: border-box !important;
            width: 100% !important;
            text-decoration: none !important;
        }
        .sidebar__menu .menu-icon {
            flex-shrink: 0 !important;
            width: 22px !important;
            margin-right: 12px !important;
            font-size: 1.15rem !important;
            text-align: center !important;
        }
        .sidebar__menu .menu-title {
            flex: 1 1 auto !important;
            font-size: 0.85rem !important;
            font-weight: 500 !important;
            line-height: 1.35 !important;
            white-space: normal !important;
            word-break: normal !important;
            overflow-wrap: break-word !important;
            letter-spacing: 0.2px !important;
        }
        .sidebar__menu .menu-badge {
            flex-shrink: 0 !important;
            margin-left: 8px !important;
            padding: 2px 7px !important;
            font-size: 0.65rem !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
        }
        .sidebar__menu .sidebar-dropdown > a {
            padding-right: 32px !important;
            position: relative !important;
        }
        .sidebar__menu .sidebar-dropdown > a::before {
            position: absolute !important;
            right: 14px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
        }
        .sidebar__menu .sidebar-submenu {
            padding: 4px 6px !important;
            margin: 3px 0 6px 0 !important;
        }
        .sidebar__menu .sidebar-submenu .sidebar-menu-item > a {
            padding: 7px 12px 7px 32px !important;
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
        .sidebar__version-footer {
            width: 100% !important;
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

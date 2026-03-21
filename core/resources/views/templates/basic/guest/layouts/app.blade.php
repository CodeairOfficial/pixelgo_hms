<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ gs()->siteName($pageTitle ?? '') }}</title>
    @include('partials.seo')
    
    <link href="{{ siteFavicon() }}" rel="shortcut icon" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/global/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/owner/css/vendor/bootstrap-toggle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">

    @stack('style-lib')

    <link href="{{ asset('assets/owner/css/vendor/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/owner/css/vendor/jquery-jvectormap-2.0.5.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/owner/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/owner/css/custom.css') }}" rel="stylesheet">
    
    @stack('style')
</head>

<body>
    @yield('content')

    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/vendor/bootstrap-toggle.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/vendor/jquery.slimscroll.min.js') }}"></script>

    @include('partials.notify')

    @stack('script-lib')

    <script src="{{ asset('assets/owner/js/vendor/select2.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/app.js') }}"></script>
    <script src="{{ asset('assets/owner/js/cu-modal.js') }}"></script>

    <script>
        "use strict";
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('script')
</body>

</html>

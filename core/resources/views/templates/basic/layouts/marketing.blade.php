<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? gs('site_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/templates/basic/new_landing/style.css') }}?v={{ time() }}">
    @stack('style-lib')
    @stack('style')
</head>
<body class="subpage-body" style="background: #f8f6f0; color: #0f172a; font-family: 'Onest', sans-serif; overflow-x: hidden;">
    @include('templates.basic.landing_header')

    <main class="main-wrapper">
        @yield('content')
    </main>

    @include('templates.basic.landing_footer')

    @stack('script-lib')
    @stack('script')
</body>
</html>

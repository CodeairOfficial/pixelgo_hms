@php
    if(!isset($vendorWebsite)) {
        $vendorWebsite = null;
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vendorWebsite?->seo_title ?? ($vendorWebsite?->hotel?->name ?? 'Hotel Website') }}</title>
    <meta name="description" content="{{ $vendorWebsite?->seo_description ?? '' }}">
    <meta name="keywords" content="{{ $vendorWebsite?->seo_keywords ?? '' }}">
    
    @if($vendorWebsite?->favicon)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $vendorWebsite->favicon) }}">
    @endif

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Dynamic Colors -->
    <style>
        :root {
            --primary-color: {{ $vendorWebsite?->primary_color ?? '#007bff' }};
            --secondary-color: {{ $vendorWebsite?->secondary_color ?? '#6c757d' }};
            --accent-color: {{ $vendorWebsite?->accent_color ?? '#28a745' }};
            --text-color: {{ $vendorWebsite?->text_color ?? '#333333' }};
            --bg-color: {{ $vendorWebsite?->background_color ?? '#ffffff' }};
        }
        body {
            color: var(--text-color);
            background-color: var(--bg-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .text-primary { color: var(--primary-color) !important; }
        .bg-primary { background-color: var(--primary-color) !important; }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: color-mix(in srgb, var(--primary-color), black 10%);
            border-color: color-mix(in srgb, var(--primary-color), black 10%);
        }
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: #fff;
        }
        
        {!! $vendorWebsite?->custom_css !!}
    </style>
    
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    @include('vendor-sites.partials.header')

    <main class="flex-grow-1">
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('vendor-sites.partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        {!! $vendorWebsite?->custom_js !!}
    </script>
    
    @stack('scripts')
</body>
</html>

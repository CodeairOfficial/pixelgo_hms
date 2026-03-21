<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vendorWebsite->seo_title ?? $currentHotel->name }}</title>
    <meta name="description" content="{{ $vendorWebsite->seo_description ?? '' }}">
    <meta name="keywords" content="{{ $vendorWebsite->seo_keywords ?? '' }}">
    
    @if($vendorWebsite->favicon)
    <link rel="icon" href="{{ getImage(imagePath()['gateway']['path'].'/'.$vendorWebsite->favicon) }}" type="image/x-icon">
    @endif

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: {{ $vendorWebsite->primary_color ?? '#0d6efd' }};
            --secondary-color: {{ $vendorWebsite->secondary_color ?? '#6c757d' }};
            --accent-color: {{ $vendorWebsite->accent_color ?? '#ffc107' }};
            --text-color: {{ $vendorWebsite->text_color ?? '#212529' }};
            --bg-color: {{ $vendorWebsite->background_color ?? '#ffffff' }};
        }
        body {
            color: var(--text-color);
            background-color: var(--bg-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: var(--primary-color);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .text-primary {
            color: var(--primary-color) !important;
        }
        {!! $vendorWebsite->custom_css ?? '' !!}
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('vendor.home') }}">
                @if($vendorWebsite->logo_image)
                    <img src="{{ getImage(imagePath()['gateway']['path'].'/'.$vendorWebsite->logo_image) }}" alt="{{ $currentHotel->name }}" height="40">
                @else
                    {{ $currentHotel->name }}
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.rooms') }}">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.contact') }}">Contact</a></li>
                    @if($vendorWebsite->allow_guest_booking)
                    <li class="nav-item ms-2">
                        <a class="btn btn-light text-primary" href="{{ route('vendor.book') }}">Book Now</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>{{ $currentHotel->name }}</h5>
                    <p>{{ $currentHotel->address }}</p>
                    <p>Email: {{ $currentHotel->email }}</p>
                    <p>Phone: {{ $currentHotel->mobile }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('vendor.home') }}" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="{{ route('vendor.rooms') }}" class="text-white text-decoration-none">Rooms</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Follow Us</h5>
                    <!-- Social Icons here -->
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} {{ $currentHotel->name }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {!! $vendorWebsite->custom_js ?? '' !!}
</body>
</html>

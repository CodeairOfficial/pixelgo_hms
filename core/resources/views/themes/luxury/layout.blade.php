<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vendorWebsite->seo_title ?? $currentHotel->name }} | Luxury Stay</title>
    <meta name="description" content="{{ $vendorWebsite->seo_description ?? '' }}">
    <meta name="keywords" content="{{ $vendorWebsite->seo_keywords ?? '' }}">
    
    @if($vendorWebsite->favicon)
    <link rel="icon" href="{{ getImage(imagePath()['gateway']['path'].'/'.$vendorWebsite->favicon) }}" type="image/x-icon">
    @endif

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: {{ $vendorWebsite->primary_color ?? '#c5a47e' }}; /* Gold/Beige */
            --secondary-color: {{ $vendorWebsite->secondary_color ?? '#1a1a1a' }}; /* Dark */
            --accent-color: {{ $vendorWebsite->accent_color ?? '#d4af37' }};
            --text-color: {{ $vendorWebsite->text_color ?? '#333333' }};
            --bg-color: {{ $vendorWebsite->background_color ?? '#f9f9f9' }};
        }
        body {
            color: var(--text-color);
            background-color: var(--bg-color);
            font-family: 'Lato', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }
        .navbar {
            background-color: transparent;
            transition: background-color 0.3s;
            padding: 20px 0;
        }
        .navbar.scrolled {
            background-color: var(--secondary-color);
            padding: 10px 0;
        }
        .nav-link {
            color: #fff !important;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            margin: 0 10px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 0;
            padding: 10px 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        .section-padding {
            padding: 100px 0;
        }
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        .section-title h2 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .section-title span {
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 10px;
        }
        footer {
            background-color: #111;
            color: #888;
        }
        footer h5 {
            color: #fff;
            margin-bottom: 20px;
        }
        {!! $vendorWebsite->custom_css ?? '' !!}
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('vendor.home') }}">
                @if($vendorWebsite->logo_image)
                    <img src="{{ getImage(imagePath()['gateway']['path'].'/'.$vendorWebsite->logo_image) }}" alt="{{ $currentHotel->name }}" height="50">
                @else
                    {{ $currentHotel->name }}
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.rooms') }}">Suites</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.about') }}">Our Story</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('vendor.contact') }}">Contact</a></li>
                    @if($vendorWebsite->allow_guest_booking)
                    <li class="nav-item ms-3">
                        <a class="btn btn-primary" href="{{ route('vendor.book') }}">Reserve Now</a>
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
    <footer class="py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <h5>{{ $currentHotel->name }}</h5>
                    <p>{{ $currentHotel->address }}</p>
                    <p class="mb-1"><i class="fas fa-envelope me-2 text-warning"></i> {{ $currentHotel->email }}</p>
                    <p><i class="fas fa-phone me-2 text-warning"></i> {{ $currentHotel->mobile }}</p>
                </div>
                <div class="col-lg-4">
                    <h5>Explore</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('vendor.home') }}" class="text-decoration-none text-muted mb-2 d-block">Home</a></li>
                        <li><a href="{{ route('vendor.rooms') }}" class="text-decoration-none text-muted mb-2 d-block">Suites</a></li>
                        <li><a href="{{ route('vendor.about') }}" class="text-decoration-none text-muted mb-2 d-block">About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Newsletter</h5>
                    <p>Subscribe for exclusive offers and updates.</p>
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Email Address">
                        <button class="btn btn-primary" type="submit">Join</button>
                    </form>
                </div>
            </div>
            <div class="border-top border-secondary mt-5 pt-4 text-center">
                <p class="mb-0">&copy; {{ date('Y') }} {{ $currentHotel->name }}. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').classList.add('scrolled');
            } else {
                document.querySelector('.navbar').classList.remove('scrolled');
            }
        });
        {!! $vendorWebsite->custom_js ?? '' !!}
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', gs('site_name'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Font: Host Grotesk via Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Host Grotesk', 'sans-serif'] },
                    colors: {
                        'chalk': '#FBFBF6',
                        'coffee': '#261C0A',
                    }
                }
            }
        }
    </script>
    
    @yield('meta')
    @stack('head')
    
    <style>
        body { font-family: 'Host Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-[#FBFBF6] text-[#261C0A] antialiased min-h-screen flex flex-col">
    
    @include('partials.cloudbeds_header')
    
    <main class="flex-1">
        @yield('cloudbeds_content')
    </main>
    
    @include('partials.cloudbeds_footer')
    
    @stack('scripts')
</body>
</html>

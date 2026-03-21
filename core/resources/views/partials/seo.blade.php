@php
    // Initialize SEO service
    $seoService = new \App\Services\SeoService();
    
    // Extract content for automatic SEO generation
    $pageContent = '';
    if (isset($sections) && $sections) {
        $pageContent = $seoService->extractContentFromData($sections);
    } elseif (isset($policy) && $policy) {
        $pageContent = $seoService->extractContentFromData($policy);
    } elseif (isset($blog) && $blog) {
        $pageContent = $seoService->extractContentFromData($blog);
    }
    
    // Generate SEO data
    $seoData = $seoService->generateSeoData(
        $pageTitle ?? 'Home',
        $pageContent,
        $seoContents ?? null,
        $seoImage ?? null
    );
    
    // Get structured data
    $structuredData = $seoService->getStructuredData(
        $seoData['title'],
        $seoData['description'],
        $seoData['image']
    );
@endphp

{{-- Basic Meta Tags --}}
<meta name="title" content="{{ $seoData['title'] }}">
<meta name="description" content="{{ $seoData['description'] }}">
<meta name="keywords" content="{{ implode(',', $seoData['keywords']) }}">
<meta name="author" content="{{ $seoData['site_name'] }}">
<meta name="robots" content="index, follow">
<meta name="language" content="{{ config('app.locale') }}">
<meta name="revisit-after" content="7 days">

{{-- Favicon --}}
<link rel="shortcut icon" href="{{ siteFavicon() }}" type="image/x-icon">
<link rel="icon" href="{{ siteFavicon() }}" type="image/x-icon">

{{-- Apple Touch Icon --}}
<link rel="apple-touch-icon" href="{{ siteLogo() }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="{{ $seoData['title'] }}">

{{-- Google / Search Engine Tags --}}
<meta itemprop="name" content="{{ $seoData['title'] }}">
<meta itemprop="description" content="{{ $seoData['description'] }}">
<meta itemprop="image" content="{{ $seoData['image'] }}">

{{-- Open Graph / Facebook Meta Tags --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $seoData['site_name'] }}">
<meta property="og:title" content="{{ $seoData['social_title'] }}">
<meta property="og:description" content="{{ $seoData['social_description'] }}">
<meta property="og:image" content="{{ $seoData['image'] }}">
<meta property="og:image:secure_url" content="{{ $seoData['image'] }}">
<meta property="og:image:type" content="image/png">
@php $socialImageSize = explode('x', getFileSize('seo')) @endphp
<meta property="og:image:width" content="{{ $socialImageSize[0] }}">
<meta property="og:image:height" content="{{ $socialImageSize[1] }}">
<meta property="og:url" content="{{ $seoData['url'] }}">
<meta property="og:locale" content="{{ str_replace('-', '_', config('app.locale')) }}">

{{-- Twitter Meta Tags --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="{{ '@' . str_replace(' ', '', $seoData['site_name']) }}">
<meta name="twitter:title" content="{{ $seoData['social_title'] }}">
<meta name="twitter:description" content="{{ $seoData['social_description'] }}">
<meta name="twitter:image" content="{{ $seoData['image'] }}">
<meta name="twitter:image:alt" content="{{ $seoData['title'] }}">

{{-- Additional Social Media Meta Tags --}}
<meta property="article:publisher" content="{{ $seoData['site_name'] }}">
<meta property="article:author" content="{{ $seoData['site_name'] }}">

{{-- Canonical URL --}}
<link rel="canonical" href="{{ $seoData['url'] }}">

{{-- JSON-LD Structured Data --}}
<script type="application/ld+json">
{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

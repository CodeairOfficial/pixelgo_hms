@extends('templates.basic.layouts.cloudbeds')

@section('title', gs('site_name') . ' - Award-Winning Hospitality Management System')

@push('meta')
<meta name="description" content="PixelGo HMS powers the world's most ambitious hotels. Multi-vendor SaaS platform for hotels, restaurants, bars, banquets, and resorts.">
<meta property="og:title" content="{{ gs('site_name') }} - Award-Winning Hospitality Management System">
<meta property="og:description" content="Multi-vendor SaaS platform for hotels, restaurants, bars, banquets, and resorts.">
<meta property="og:image" content="{{ siteLogo() }}">
@endpush

@section('cloudbeds_content')

{{-- Hero Section --}}
<section class="relative overflow-hidden bg-[#FBFBF6] pt-20 pb-24 md:pt-28 md:pb-32">
  <div class="absolute inset-0 pointer-events-none overflow-hidden">
    <div class="absolute -top-40 -right-40 w-[600px] h-[600px] rounded-full bg-[#DFEEFF] opacity-50"></div>
    <div class="absolute -bottom-20 -left-20 w-[400px] h-[400px] rounded-full bg-[#FFFCBB] opacity-40"></div>
  </div>
  
  <div class="max-w-[1376px] mx-auto px-4 relative z-10">
    <div class="max-w-[700px] mx-auto text-center">
      <div class="inline-flex items-center gap-2 bg-[#DFEEFF] text-[#18317A] px-4 py-1.5 rounded-full text-sm font-medium mb-6">
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 256 256"><path d="M232,64V176a8,8,0,0,1-8,8H32a8,8,0,0,1-8-8V64a8,8,0,0,1,8-8H224A8,8,0,0,1,232,64ZM96,152a48,48,0,1,0-48-48A48.05,48.05,0,0,0,96,152Zm0-80a32,32,0,1,1-32,32A32,32,0,0,1,96,72Z"></path></svg>
        2021-2026 Best Hospitality Management Software
      </div>
      
      <h1 class="text-4xl md:text-5xl lg:text-[56px] leading-[1.1] font-normal text-[#261C0A] mb-6 tracking-tight">
        The growth engine<br class="hidden sm:block"> built for your <span class="bg-[#FFF878] px-2">ambition</span>
      </h1>
      
      <p class="text-lg md:text-xl text-gray-600 mb-10 max-w-[560px] mx-auto leading-relaxed">
        One unified platform to manage your entire hospitality business — hotels, restaurants, bars, banquet halls, and resorts. All in one place.
      </p>
      
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ route('vendor.request') }}" class="inline-flex items-center gap-2 bg-[#261C0A] text-white px-8 py-3.5 rounded-lg text-base font-medium hover:bg-[#4DA4FF] hover:text-[#261C0A] transition-all duration-300 no-underline">
          Get Started Free
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 256 256"><path d="M198,64V168a6,6,0,0,1-12,0V78.48L68.24,196.24a6,6,0,0,1-8.48-8.48L177.52,70H88a6,6,0,0,1,0-12H192A6,6,0,0,1,198,64Z"></path></svg>
        </a>
        <a href="{{ route('solutions.hotels') }}" class="inline-flex items-center gap-2 text-[#261C0A] px-8 py-3.5 rounded-lg text-base font-medium hover:underline no-underline">
          Explore Solutions
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 256 256"><path d="M221.66,181.66l-48,48a8,8,0,0,1-11.32-11.32L196.69,184H72a8,8,0,0,1-8-8V32a8,8,0,0,1,16,0V168H196.69l-34.35-34.34a8,8,0,0,1,11.32-11.32l48,48A8,8,0,0,1,221.66,181.66Z"></path></svg>
        </a>
      </div>
    </div>
  </div>
</section>

{{-- Stats Bar --}}
<section class="bg-white border-y border-gray-100 py-6">
  <div class="max-w-[1376px] mx-auto px-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
      <div><div class="text-2xl md:text-3xl font-bold text-[#261C0A]">10,000+</div><div class="text-sm text-gray-500 mt-1">Active Properties</div></div>
      <div><div class="text-2xl md:text-3xl font-bold text-[#261C0A]">50+</div><div class="text-sm text-gray-500 mt-1">Countries</div></div>
      <div><div class="text-2xl md:text-3xl font-bold text-[#261C0A]">99.9%</div><div class="text-sm text-gray-500 mt-1">Uptime</div></div>
      <div><div class="text-2xl md:text-3xl font-bold text-[#261C0A]">24/7</div><div class="text-sm text-gray-500 mt-1">Support</div></div>
    </div>
  </div>
</section>

{{-- Solutions Grid --}}
<section class="bg-[#FBFBF6] py-20 md:py-24">
  <div class="max-w-[1376px] mx-auto px-4">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-normal text-[#261C0A] mb-4">Everything you need to run your<br class="hidden md:block"> hospitality business</h2>
      <p class="text-gray-600 text-lg max-w-[600px] mx-auto">One platform. Five business models. Infinite possibilities.</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @php
        $solutions = [
          ['title' => 'Hotel Management', 'desc' => 'Complete PMS with room management, bookings, check-in/out, and housekeeping.', 'icon' => 'M216,72H56a8,8,0,0,1,0-16H216a8,8,0,0,1,0,16ZM216,128H56a8,8,0,0,1,0-16H216a8,8,0,0,1,0,16ZM216,184H56a8,8,0,0,1,0-16H216a8,8,0,0,1,0,16Z', 'url' => route('solutions.hotels')],
          ['title' => 'Restaurant POS', 'desc' => 'Menu management, table reservations, kitchen display, and online ordering.', 'icon' => 'M208,32H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32Zm0,176H48V48H208V208Z', 'url' => route('solutions.restaurant')],
          ['title' => 'Bar System', 'desc' => 'Inventory tracking, pour management, excise compliance, and bar POS.', 'icon' => 'M144,136a8,8,0,0,1-8,8,32,32,0,0,1-32-32V88a8,8,0,0,1,16,0v24a16,16,0,0,0,16,16A8,8,0,0,1,144,136Z', 'url' => route('solutions.bar')],
          ['title' => 'Banquet & Events', 'desc' => 'Venue booking, event packages, catering management, and invoicing.', 'icon' => 'M216,72H40a8,8,0,0,0-8,8V200a8,8,0,0,0,8,8H216a8,8,0,0,0,8-8V80A8,8,0,0,0,216,72Z', 'url' => route('solutions.banquet')],
          ['title' => 'Resort Management', 'desc' => 'Package creation, activity booking, day-outing and overnight management.', 'icon' => 'M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Z', 'url' => route('solutions.resort')],
          ['title' => 'Website Builder', 'desc' => 'Create your branded website with custom domain, templates, and SEO tools.', 'icon' => 'M224,48H32a8,8,0,0,0-8,8V192a8,8,0,0,0,8,8H224a8,8,0,0,0,8-8V56A8,8,0,0,0,224,48Z', 'url' => route('owner.website.dashboard')],
        ];
      @endphp
      
      @foreach($solutions as $sol)
        <a href="{{ $sol['url'] }}" class="group block bg-white rounded-xl p-6 border border-gray-100 hover:border-[#4DA4FF] hover:shadow-lg transition-all duration-300 no-underline">
          <div class="w-12 h-12 bg-[#DFEEFF] rounded-lg flex items-center justify-center mb-4 group-hover:bg-[#4DA4FF] transition-colors">
            <svg width="24" height="24" fill="#18317A" viewBox="0 0 256 256" class="group-hover:fill-white transition-colors"><path d="{{ $sol['icon'] }}"></path></svg>
          </div>
          <h3 class="text-lg font-medium text-[#261C0A] mb-2">{{ $sol['title'] }}</h3>
          <p class="text-gray-500 text-sm leading-relaxed">{{ $sol['desc'] }}</p>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- CTA Section --}}
<section class="bg-[#18317A] py-20">
  <div class="max-w-[1376px] mx-auto px-4 text-center">
    <h2 class="text-3xl md:text-4xl font-normal text-white mb-4">Ready to transform your<br class="hidden sm:block"> hospitality business?</h2>
    <p class="text-blue-200 text-lg mb-8 max-w-[500px] mx-auto">Join thousands of hoteliers who trust PixelGo HMS to power their operations.</p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
      <a href="{{ route('vendor.request') }}" class="inline-flex items-center gap-2 bg-[#FFF878] text-[#261C0A] px-8 py-3.5 rounded-lg text-base font-medium hover:bg-white transition-all duration-300 no-underline">
        Get Started Free
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 256 256"><path d="M198,64V168a6,6,0,0,1-12,0V78.48L68.24,196.24a6,6,0,0,1-8.48-8.48L177.52,70H88a6,6,0,0,1,0-12H192A6,6,0,0,1,198,64Z"></path></svg>
      </a>
      <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-white px-8 py-3.5 rounded-lg text-base font-medium hover:underline no-underline">
        Talk to Sales
      </a>
    </div>
  </div>
</section>

{{-- Trusted By / Logos --}}
<section class="bg-white py-12">
  <div class="max-w-[1376px] mx-auto px-4 text-center">
    <p class="text-sm text-gray-400 uppercase tracking-wider mb-6">Trusted by hospitality businesses worldwide</p>
    <div class="flex flex-wrap items-center justify-center gap-8 opacity-50 grayscale">
      <div class="text-gray-400 font-bold text-lg">TAJ</div>
      <div class="text-gray-400 font-bold text-lg">MARRIOTT</div>
      <div class="text-gray-400 font-bold text-lg">HYATT</div>
      <div class="text-gray-400 font-bold text-lg">ITC</div>
      <div class="text-gray-400 font-bold text-lg">OYO</div>
    </div>
  </div>
</section>

@endsection

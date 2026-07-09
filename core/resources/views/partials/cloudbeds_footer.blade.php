@php
$policyPages = getContent('policy_pages.element', false, null, true) ?? [];
@endphp

<footer class="bg-[#261C0A] text-white pt-16 pb-8">
  <div class="max-w-[1376px] mx-auto px-4">
    
    {{-- Logo + Description --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
      <div class="md:col-span-1">
        <a href="{{ route('home') }}" class="inline-block mb-4">
          <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="h-7 brightness-0 invert">
        </a>
        <p class="text-gray-400 text-sm leading-relaxed">
          PixelGo HMS powers the world's most ambitious hotels. Award-winning hospitality management software — unified platform for hotels, restaurants, bars, banquets, and resorts.
        </p>
      </div>

      {{-- Solutions --}}
      <div>
        <h5 class="text-white font-medium mb-4 text-sm uppercase tracking-wider">Solutions</h5>
        <ul class="space-y-2.5">
          <li><a href="{{ route('solutions.hotels') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Hotel Management</a></li>
          <li><a href="{{ route('solutions.restaurant') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Restaurant POS</a></li>
          <li><a href="{{ route('solutions.bar') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Bar System</a></li>
          <li><a href="{{ route('solutions.banquet') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Banquet & Events</a></li>
          <li><a href="{{ route('solutions.resort') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Resort Management</a></li>
        </ul>
      </div>

      {{-- Company --}}
      <div>
        <h5 class="text-white font-medium mb-4 text-sm uppercase tracking-wider">Company</h5>
        <ul class="space-y-2.5">
          <li><a href="{{ route('marketing.show', 'about') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">About Us</a></li>
          <li><a href="{{ route('marketing.show', 'careers') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Careers</a></li>
          <li><a href="{{ route('marketing.show', 'partner-program') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Partner Program</a></li>
          <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Contact Us</a></li>
          <li><a href="{{ route('marketing.show', 'support-center') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Support Center</a></li>
        </ul>
      </div>

      {{-- Quick Links --}}
      <div>
        <h5 class="text-white font-medium mb-4 text-sm uppercase tracking-wider">Quick Links</h5>
        <ul class="space-y-2.5">
          <li><a href="{{ route('owner.login') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Vendor Login</a></li>
          <li><a href="{{ route('reseller.login') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Reseller Login</a></li>
          <li><a href="{{ route('vendor.request') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Register Your Business</a></li>
          <li><a href="{{ route('reseller.register') }}" class="text-gray-400 hover:text-white text-sm no-underline transition">Become a Reseller</a></li>
        </ul>
      </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-gray-700 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
      <div class="text-gray-500 text-xs">
        &copy; {{ date('Y') }} {{ gs('site_name') }}. All rights reserved.
      </div>
      <div class="flex gap-6">
        @foreach($policyPages as $policy)
          <a href="{{ route('policy.pages', $policy->slug) }}" class="text-gray-500 hover:text-gray-300 text-xs no-underline">{{ __($policy->data_values->title) }}</a>
        @endforeach
        <a href="{{ route('cookie.policy') }}" class="text-gray-500 hover:text-gray-300 text-xs no-underline">Cookie Policy</a>
      </div>
    </div>
  </div>
</footer>

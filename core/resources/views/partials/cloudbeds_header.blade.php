@php
$navItems = [
    ['label' => 'Solutions', 'dropdown' => [
        ['label' => 'Hotels', 'desc' => 'Complete hotel management system', 'url' => route('solutions.hotels')],
        ['label' => 'Restaurant POS', 'desc' => 'Restaurant management & ordering', 'url' => route('solutions.restaurant')],
        ['label' => 'Bar System', 'desc' => 'Bar inventory & sales tracking', 'url' => route('solutions.bar')],
        ['label' => 'Banquet & Events', 'desc' => 'Event booking & management', 'url' => route('solutions.banquet')],
        ['label' => 'Resort Management', 'desc' => 'Resort packages & activities', 'url' => route('solutions.resort')],
    ]],
    ['label' => 'Pricing', 'url' => 'javascript:void(0)'],
    ['label' => 'Features', 'dropdown' => [
        ['label' => 'Website Builder', 'desc' => 'Build your branded website', 'url' => route('solutions.hotels')],
        ['label' => 'Channel Manager', 'desc' => 'Connect with OTAs', 'url' => route('solutions.hotels')],
        ['label' => 'Mobile Apps', 'desc' => 'iOS & Android vendor/guest apps', 'url' => route('solutions.hotels')],
        ['label' => 'Analytics Dashboard', 'desc' => 'Data-driven insights', 'url' => route('solutions.hotels')],
    ]],
    ['label' => 'About', 'url' => route('marketing.show', 'about')],
]
@endphp

<header class="sticky top-0 bg-[#FBFBF6] border-b border-gray-200/60 font-sans z-[101]">
  <div class="max-w-[1376px] mx-auto flex items-center justify-between h-16 px-4">
    
    {{-- Logo --}}
    <div class="flex items-center gap-8 h-full">
      <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
        <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="h-7">
      </a>
      
      {{-- Desktop Nav --}}
      <nav class="hidden xl:flex items-center gap-1 h-full">
        @foreach($navItems as $item)
          @if(isset($item['dropdown']))
            <div class="relative group h-full flex items-center">
              <button class="inline-flex items-center gap-1 text-[13px] px-3 py-2 text-[#261C0A] hover:bg-gradient-to-b hover:from-[#BFDEFF] hover:to-[#F2F2E9] rounded h-full transition">
                {{ $item['label'] }}
                <svg class="transition-transform group-hover:rotate-180" width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M212.24,100.24l-80,80a6,6,0,0,1-8.48,0l-80-80a6,6,0,0,1,8.48-8.48L128,167.51l75.76-75.75a6,6,0,0,1,8.48,8.48Z"></path></svg>
              </button>
              <div class="absolute top-full left-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-30 min-w-[420px]">
                <div class="bg-[#FBFBF6] border border-gray-200 rounded-xl shadow-xl p-5">
                  <div class="grid grid-cols-1 gap-2">
                    @foreach($item['dropdown'] as $sub)
                      <a href="{{ $sub['url'] }}" class="block px-4 py-3 rounded-lg hover:bg-[#F2F2E9] transition">
                        <div class="font-medium text-[#261C0A] text-sm">{{ $sub['label'] }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ $sub['desc'] }}</div>
                      </a>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          @else
            <a href="{{ $item['url'] }}" class="inline-flex items-center text-[13px] px-3 py-2 text-[#261C0A] hover:bg-gradient-to-b hover:from-[#BFDEFF] hover:to-[#F2F2E9] rounded no-underline h-full transition">
              {{ $item['label'] }}
            </a>
          @endif
        @endforeach
      </nav>
    </div>

    {{-- Right CTA --}}
    <div class="hidden xl:flex items-center gap-3">
      <a href="{{ route('owner.login') }}" class="text-[13px] inline-flex items-center gap-1 text-[#261C0A] no-underline hover:underline">
        Login <svg width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M140.24,132.24l-40,40a6,6,0,0,1-8.48-8.48L121.51,134H24a6,6,0,0,1,0-12h97.51L91.76,92.24a6,6,0,0,1,8.48-8.48l40,40A6,6,0,0,1,140.24,132.24ZM200,34H136a6,6,0,0,0,0,12h58V210H136a6,6,0,0,0,0,12h64a6,6,0,0,0,6-6V40A6,6,0,0,0,200,34Z"></path></svg>
      </a>
      <a href="{{ route('vendor.request') }}" class="text-[13px] no-underline inline-flex items-center gap-2 bg-[#261C0A] text-[#FBFBF6] px-3 py-2 rounded-lg hover:bg-[#4DA4FF] hover:text-[#261C0A] transition-colors duration-300 font-medium">
        Register Your Business <svg width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M198,64V168a6,6,0,0,1-12,0V78.48L68.24,196.24a6,6,0,0,1-8.48-8.48L177.52,70H88a6,6,0,0,1,0-12H192A6,6,0,0,1,198,64Z"></path></svg>
      </a>
    </div>

    {{-- Mobile Menu Button --}}
    <button id="mobileMenubtn" class="xl:hidden p-2 text-[#261C0A]" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
      <svg width="20" height="20" fill="currentColor" viewBox="0 0 256 256"><path d="M222,128a6,6,0,0,1-6,6H40a6,6,0,0,1,0-12H216A6,6,0,0,1,222,128ZM40,70H216a6,6,0,0,0,0-12H40a6,6,0,0,0,0,12ZM216,186H40a6,6,0,0,0,0,12H216a6,6,0,0,0,0-12Z"></path></svg>
    </button>
  </div>
</header>

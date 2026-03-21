<footer class="bg-dark text-white pt-5 pb-3 mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-white mb-3">{{ $vendorWebsite->hotel->name ?? 'About Us' }}</h5>
                <p class="text-white-50">
                    {{ Str::limit($vendorWebsite->seo_description, 150) }}
                </p>
                <div class="d-flex gap-3">
                    @if($vendorWebsite->facebook_pixel_id) <!-- Using this as placeholder for social links if not in DB -->
                        <!-- Add social icons logic later -->
                    @endif
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <h5 class="text-white mb-3">Quick Links</h5>
                <ul class="list-unstyled text-white-50">
                    <li><a href="{{ route('vendor.home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    @if($vendorWebsite->pages->count() > 0)
                        @foreach($vendorWebsite->pages as $page)
                            @if($page->is_active && $page->show_in_footer)
                                <li><a href="#" class="text-white-50 text-decoration-none">{{ $page->title }}</a></li>
                            @endif
                        @endforeach
                    @endif
                    @if($vendorWebsite->require_guest_login)
                        <li><a href="{{ route('vendor.login') }}" class="text-white-50 text-decoration-none">Login</a></li>
                    @endif
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="text-white mb-3">Contact Us</h5>
                <ul class="list-unstyled text-white-50">
                    <li><i class="fas fa-map-marker-alt me-2"></i> {{ $vendorWebsite->hotel->address ?? 'Address' }}</li>
                    <li><i class="fas fa-phone me-2"></i> {{ $vendorWebsite->hotel->mobile ?? 'Phone' }}</li>
                    <li><i class="fas fa-envelope me-2"></i> {{ $vendorWebsite->hotel->email ?? 'Email' }}</li>
                </ul>
            </div>
        </div>
        
        <hr class="border-secondary">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-white-50">&copy; {{ date('Y') }} {{ $vendorWebsite->hotel->name }}. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-white-50 small">Powered by PixelGohms</p>
            </div>
        </div>
    </div>
</footer>

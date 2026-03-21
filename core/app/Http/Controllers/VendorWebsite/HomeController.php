<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use App\Models\VendorWebsite;
use App\Services\VendorContext;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(protected VendorContext $vendorContext)
    {}

    public function index(): View
    {
        $vendorWebsite = $this->vendorContext->getVendor();
        
        if (! $vendorWebsite) {
            abort(404, 'Website not found');
        }

        // Get all homepage content
        $sliders = $vendorWebsite->sliders()
            ->where('slider_type', 'homepage')
            ->where('is_active', true)
            ->with('images')
            ->orderBy('position')
            ->get();

        $features = $vendorWebsite->features()
            ->where('is_active', true)
            ->orderBy('position')
            ->limit(6)
            ->get();

        $testimonials = $vendorWebsite->testimonials()
            ->where('featured', true)
            ->orderBy('featured_position')
            ->limit(5)
            ->get();

        // Check if hotel exists on the website relationship
        $rooms = collect([]);
        if ($vendorWebsite->hotel) {
            $rooms = $vendorWebsite->hotel->roomTypes()
                ->where('status', 1)
                ->limit(3)
                ->get();
        }

        return view('vendor-sites.home', compact(
            'vendorWebsite',
            'sliders',
            'features',
            'testimonials',
            'rooms'
        ));
    }
}

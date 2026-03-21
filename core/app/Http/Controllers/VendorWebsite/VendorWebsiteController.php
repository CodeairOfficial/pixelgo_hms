<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\WebsitePage;

class VendorWebsiteController extends Controller
{
    public function index()
    {
        // Data shared via middleware: 'currentHotel', 'vendorWebsite', 'currentTheme'
        $hotel = request()->get('current_hotel');
        $website = request()->get('vendor_website');

        // Fetch sliders, features, testimonials if enabled
        $sliders = $website->sliders()->where('is_active', true)->orderBy('order')->get();
        $features = $website->features()->where('is_active', true)->orderBy('order')->get();
        $testimonials = $website->enable_testimonials 
            ? $website->testimonials()->where('is_approved', true)->latest()->take(6)->get() 
            : collect([]);
        
        // Fetch featured rooms
        $rooms = RoomType::where('hotel_id', $hotel->id)
            ->where('status', 1)
            ->where('is_featured', 1)
            ->take(6)
            ->get();

        return view('theme::index', compact('hotel', 'website', 'sliders', 'features', 'testimonials', 'rooms'));
    }

    public function rooms()
    {
        $hotel = request()->get('current_hotel');
        $website = request()->get('vendor_website');

        $rooms = RoomType::where('hotel_id', $hotel->id)
            ->where('status', 1)
            ->paginate(12);

        return view('theme::rooms', compact('hotel', 'website', 'rooms'));
    }

    public function roomDetail($slug)
    {
        $hotel = request()->get('current_hotel');
        $website = request()->get('vendor_website');

        $room = RoomType::where('hotel_id', $hotel->id)
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('theme::room_detail', compact('hotel', 'website', 'room'));
    }

    public function about()
    {
        $hotel = request()->get('current_hotel');
        $website = request()->get('vendor_website');
        $features = $website->features()->where('is_active', true)->orderBy('order')->get();
        return view('theme::about', compact('hotel', 'website', 'features'));
    }

    public function contact()
    {
        $hotel = request()->get('current_hotel');
        $website = request()->get('vendor_website');
        return view('theme::vendor_contact', compact('hotel', 'website'));
    }
    
    public function book($room_id = null)
    {
         $hotel = request()->get('current_hotel');
         // Redirect to booking engine or show booking page
         // For now, simple view
         return view('theme::book', compact('hotel', 'room_id'));
    }
}

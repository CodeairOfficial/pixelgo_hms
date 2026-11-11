<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SolutionController extends Controller
{
    // No-cache headers — same reason as SiteController@index (2026-11-10):
    // single self-contained responses (CSS+JS inlined) over a flaky tunnel.
    public function hotel()
    {
        $pageTitle = "Hotel Management Solution";
        return response()->view('Template::solutions.hotel', compact('pageTitle'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function restaurant()
    {
        $pageTitle = "Restaurant & POS Solution";
        return response()->view('Template::solutions.restaurant', compact('pageTitle'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function bar()
    {
        $pageTitle = "Bar & Lounge Management";
        return response()->view('Template::solutions.bar', compact('pageTitle'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function banquet()
    {
        $pageTitle = "Banquet Hall & Lawn Management";
        return response()->view('Template::solutions.banquet', compact('pageTitle'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function resort()
    {
        $pageTitle = "Resort & Club Management";
        return response()->view('Template::solutions.resort', compact('pageTitle'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}

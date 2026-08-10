<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function hotel()
    {
        $pageTitle = "Hotel Management Solution";
        return view('Template::solutions.hotel', compact('pageTitle'));
    }

    public function restaurant()
    {
        $pageTitle = "Restaurant & POS Solution";
        return view('Template::solutions.restaurant', compact('pageTitle'));
    }

    public function bar()
    {
        $pageTitle = "Bar & Lounge Management";
        return view('Template::solutions.bar', compact('pageTitle'));
    }

    public function banquet()
    {
        $pageTitle = "Banquet Hall & Lawn Management";
        return view('Template::solutions.banquet', compact('pageTitle'));
    }

    public function resort()
    {
        $pageTitle = "Resort & Club Management";
        return view('Template::solutions.resort', compact('pageTitle'));
    }
}

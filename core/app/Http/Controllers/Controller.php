<?php

namespace App\Http\Controllers;

// Removed Onumoti import - no longer needed

abstract class Controller
{
    public function __construct()
    {
        // Purchase code validation removed - no longer required
    }

    public static function middleware()
    {
        return [];
    }

}

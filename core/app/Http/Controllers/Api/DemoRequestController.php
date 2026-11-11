<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminNotification;
use App\Models\DemoRequest;
use Illuminate\Http\Request;

/**
 * Public demo-request endpoint for the mobile apps.
 *
 * Mirrors SiteController::demoRequestSubmit (POST /demo-request, web):
 * same validation rules, same DemoRequest row (status 0 = Unread),
 * same AdminNotification + notify() to the admin, so the request lands
 * in the same admin inbox (Admin > Support app > Demo Requests).
 *
 * Public on purpose: a property owner asking for a demo may not have
 * an account yet. No auth, no token.
 */
class DemoRequestController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'property_name' => 'nullable|string|max:255',
            'property_type' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'biggest_pain' => 'nullable|string|max:255',
        ]);

        $demo = new DemoRequest();
        $demo->name = $validated['name'];
        $demo->phone = $validated['phone'];
        $demo->property_name = $validated['property_name'] ?? null;
        $demo->property_type = $validated['property_type'] ?? null;
        $demo->city = $validated['city'] ?? null;
        $demo->biggest_pain = $validated['biggest_pain'] ?? null;
        $demo->ip_address = getRealIP();
        $demo->status = 0; // Unread
        $demo->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'New Demo Request: ' . ($validated['property_name'] ?? $validated['name']);
        $adminNotification->click_url = urlPath('admin.demo.requests.detail', $demo->id);
        $adminNotification->save();

        $admin = Admin::first();
        notify($admin, 'DEMO_REQUEST_SUBMITTED', [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'property_name' => $validated['property_name'] ?? '',
            'property_type' => $validated['property_type'] ?? '',
            'city' => $validated['city'] ?? '',
            'biggest_pain' => $validated['biggest_pain'] ?? '',
        ], ['email'], false);

        return responseSuccess('demo_request_submitted', [
            'Thank you! Your demo request has been received. Our team will call you on ' . $validated['phone'] . ' shortly.',
        ], ['demo_request_id' => $demo->id]);
    }
}

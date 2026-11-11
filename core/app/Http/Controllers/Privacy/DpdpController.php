<?php

namespace App\Http\Controllers\Privacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DpdpConsentLog;
use App\Models\DpdpErasureRequest;
use Illuminate\Support\Facades\Auth;

class DpdpController extends Controller
{
    /**
     * Store explicit DPDP consent log in MySQL database and set HTTP cookie.
     */
    public function saveConsent(Request $request)
    {
        $validated = $request->validate([
            'essential' => 'required|boolean',
            'analytics' => 'required|boolean',
            'marketing' => 'required|boolean',
        ]);

        $userId = Auth::id();
        $userType = Auth::check() ? 'user' : (Auth::guard('owner')->check() ? 'owner' : 'guest');
        if (!$userId && Auth::guard('owner')->check()) {
            $userId = Auth::guard('owner')->id();
        }

        $consent = DpdpConsentLog::create([
            'user_type' => $userType,
            'user_id' => $userId,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'essential' => true,
            'analytics' => $request->boolean('analytics'),
            'marketing' => $request->boolean('marketing'),
            'dpdp_version' => '1.0'
        ]);

        $cookieValue = json_encode([
            'essential' => true,
            'analytics' => $request->boolean('analytics'),
            'marketing' => $request->boolean('marketing'),
            'timestamp' => now()->toIso8601String()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'DPDP Act 2023 Consent recorded successfully',
            'data' => $consent
        ])->cookie('dpdp_consent', $cookieValue, 60 * 24 * 365);
    }

    /**
     * Transparency Portal: Show Data Captured & DPDP Rights.
     */
    public function myDataDashboard(Request $request)
    {
        $user = Auth::user() ?? Auth::guard('owner')->user();
        
        $capturedData = [
            'identity' => [
                'name' => $user ? $user->name ?? $user->firstname . ' ' . $user->lastname : 'Guest Session',
                'email' => $user ? $user->email : 'Not logged in',
                'mobile' => $user ? $user->mobile ?? $user->phone : 'N/A',
            ],
            'device_security' => [
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 80) . '...',
                'location_context' => 'India (DPDP Compliant Data Jurisdiction)'
            ],
            'purposes' => [
                'Hospitality Check-In Operations (Digital KYC)',
                'POS Invoice Synchronization & Table Orders',
                'Security Auditing & Fraud Prevention',
                'SMS & WhatsApp Stay Notifications'
            ]
        ];

        return view('privacy.my_data', compact('capturedData', 'user'));
    }

    /**
     * Right to Access: Export Personal Data as JSON.
     */
    public function exportData(Request $request)
    {
        $user = Auth::user() ?? Auth::guard('owner')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $export = [
            'dpdp_notice' => 'Digital Personal Data Protection Act 2023 Data Export',
            'export_timestamp' => now()->toIso8601String(),
            'data_fiduciary' => 'PixelGo HMS India',
            'user_profile' => $user->toArray(),
            'recent_dpdp_consents' => DpdpConsentLog::where('user_id', $user->id)->latest()->take(10)->get()
        ];

        return response()->streamDownload(function () use ($export) {
            echo json_encode($export, JSON_PRETTY_PRINT);
        }, 'pixelgo_my_data_dpdp.json', ['Content-Type' => 'application/json']);
    }

    /**
     * Right to Erasure / Right to be Forgotten Request.
     */
    public function requestErasure(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'reason' => 'nullable|string|max:500'
        ]);

        $user = Auth::user() ?? Auth::guard('owner')->user();

        $erasure = DpdpErasureRequest::create([
            'user_id' => $user ? $user->id : null,
            'email' => $request->email,
            'phone' => $request->phone,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Your DPDP Right to Erasure request has been logged. Our Data Protection Officer (DPO) will fulfill it within 7 business days as per Government of India rules.',
            'request_id' => $erasure->id
        ]);
    }
}

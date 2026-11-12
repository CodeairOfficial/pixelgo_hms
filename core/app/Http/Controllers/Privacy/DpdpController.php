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
     *
     * Group 10 (W69): the old version built the "captured data" from
     * the auth user alone plus a hardcoded purposes list — a guest
     * with bookings, orders, payments and KYC on file saw none of it.
     * The dashboard now lists the real records held for the signed-in
     * subject (marketplace user, guest, or owner).
     */
    public function myDataDashboard(Request $request)
    {
        $subject = $this->resolveSubject();
        $user = $subject['model'] ?? null;

        $capturedData = [
            'identity' => [
                'name' => $user ? ($user->name ?? trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? '')) ?: 'Guest Session') : 'Guest Session',
                'email' => $user ? $user->email : 'Not logged in',
                'mobile' => $user ? ($user->mobile ?? $user->phone ?? 'N/A') : 'N/A',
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
            ],
            'records' => $subject['type'] ? $this->subjectCollections($subject['type'], $user) : null,
        ];

        return view('privacy.my_data', compact('capturedData', 'user'));
    }

    /**
     * Group 10 (W69): resolve the data principal across the three
     * guards — marketplace user, guest, owner — in that order.
     */
    private function resolveSubject(): array
    {
        if (Auth::check()) {
            return ['type' => 'user', 'model' => Auth::user()];
        }
        if (Auth::guard('guest')->check()) {
            return ['type' => 'guest', 'model' => Auth::guard('guest')->user()];
        }
        if (Auth::guard('owner')->check()) {
            return ['type' => 'owner', 'model' => Auth::guard('owner')->user()];
        }
        return ['type' => null, 'model' => null];
    }

    /**
     * Group 10 (W69): the real records held for a subject — bookings,
     * restaurant orders, payments and KYC references — as counts plus
     * a recent sample. Safe fields only: no credentials, no raw ID
     * numbers, no file paths.
     */
    private function subjectCollections(string $type, $subject): array
    {
        $bookingIds = [];
        $guest = null;

        if ($type === 'user') {
            $bookingIds = \App\Models\Booking::where('user_id', $subject->id)->pluck('id')->all();
            $guest = \App\Models\Guest::where('email', $subject->email)->first();
        } elseif ($type === 'guest') {
            $guest = $subject;
            $bookingIds = \App\Models\Booking::where('guest_id', $subject->id)->pluck('id')->all();
        }

        $ordersQuery = function () use ($guest, $bookingIds) {
            return \App\Models\RestaurantOrder::query()
                ->when($guest, fn ($q) => $q->where('guest_id', $guest->id))
                ->when($bookingIds, fn ($q) => $q->orWhereIn('booking_id', $bookingIds))
                ->when(!$guest && !$bookingIds, fn ($q) => $q->whereRaw('1 = 0'));
        };

        $bookings = $bookingIds
            ? \App\Models\Booking::whereIn('id', $bookingIds)->latest()->take(5)->get(['id', 'booking_number', 'hotel_id', 'check_in', 'check_out', 'status', 'base_total_amount', 'paid_amount'])
            : collect();

        $payments = $bookingIds
            ? \App\Models\PaymentLog::whereIn('booking_id', $bookingIds)->latest()->take(5)->get(['id', 'booking_id', 'amount', 'status', 'gateway_name', 'transaction_id', 'created_at'])
            : collect();

        $kyc = null;
        if ($guest) {
            $kyc = [
                'id_proof_type' => $guest->id_proof_type,
                'verification_status' => $guest->kyc_verification_status,
                'has_documents' => (bool) ($guest->id_proof_front_image || $guest->id_proof_back_image),
            ];
        }

        $userType = $type === 'owner' ? 'owner' : 'user';
        $consents = \App\Models\DpdpConsentLog::where('user_id', $subject->id)
            ->where('user_type', $userType)
            ->latest()->take(10)->get(['id', 'essential', 'analytics', 'marketing', 'dpdp_version', 'created_at']);

        return [
            'bookings_count' => count($bookingIds),
            'bookings' => $bookings,
            'restaurant_orders_count' => $ordersQuery()->count(),
            'restaurant_orders' => $ordersQuery()->latest()->take(5)->get(['id', 'booking_id', 'grand_total', 'paid_amount', 'status', 'created_at']),
            'payments_count' => $bookingIds ? \App\Models\PaymentLog::whereIn('booking_id', $bookingIds)->count() : 0,
            'payments' => $payments,
            'kyc' => $kyc,
            'consents' => $consents,
        ];
    }

    /**
     * Right to Access: Export Personal Data as JSON.
     *
     * Group 10 (W69): the old export carried only the profile and the
     * consent log. It now includes the same real collections as the
     * dashboard (bookings, restaurant orders, payments, KYC refs).
     */
    public function exportData(Request $request)
    {
        $subject = $this->resolveSubject();
        if (!$subject['model']) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        $user = $subject['model'];

        $export = [
            'dpdp_notice' => 'Digital Personal Data Protection Act 2023 Data Export',
            'export_timestamp' => now()->toIso8601String(),
            'data_fiduciary' => 'PixelGo HMS India',
            'user_profile' => $user->toArray(),
            'records' => $this->subjectCollections($subject['type'], $user),
            'recent_dpdp_consents' => DpdpConsentLog::where('user_id', $user->id)->latest()->take(10)->get()
        ];

        return response()->streamDownload(function () use ($export) {
            echo json_encode($export, JSON_PRETTY_PRINT);
        }, 'pixelgo_my_data_dpdp.json', ['Content-Type' => 'application/json']);
    }

    /**
     * Right to Erasure / Right to be Forgotten Request.
     *
     * Group 10 (W69): the old version created the row and promised
     * "fulfill it within 7 business days" — with NO notification to
     * anyone, so the request sat unread and the promise was empty.
     * An AdminNotification is now created for the platform admins,
     * and the reply promises acknowledgement, not a fixed fulfilment
     * window the code cannot honour.
     */
    public function requestErasure(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'reason' => 'nullable|string|max:500'
        ]);

        $subject = $this->resolveSubject();
        $user = $subject['model'];

        $erasure = DpdpErasureRequest::create([
            'user_id' => $user ? $user->id : null,
            'email' => $request->email,
            'phone' => $request->phone,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        $adminNotification = new \App\Models\AdminNotification();
        $adminNotification->user_id = $user ? $user->id : 0; // Group 10 (W69): AdminNotification.user_id is NOT NULL; anonymous erasure requests notify as 0, the codebase convention (cf. DemoRequestController).
        $adminNotification->title = 'DPDP erasure request #' . $erasure->id . ' from ' . $request->email;
        $adminNotification->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Your DPDP Right to Erasure request has been logged (request #' . $erasure->id . '). Our Data Protection Officer (DPO) will review it and contact you at the email you provided.',
            'request_id' => $erasure->id
        ]);
    }
}

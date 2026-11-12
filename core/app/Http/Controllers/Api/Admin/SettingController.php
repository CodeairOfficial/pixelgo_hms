<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    /**
     * Display all settings
     */
    public function index()
    {
        // This would typically fetch all settings from database
        // For now, return sample settings structure
        $settings = [
            'general' => $this->getGeneralSettings(),
            'payment' => $this->getPaymentSettings(),
            'notification' => $this->getNotificationSettings(),
            'security' => $this->getSecuritySettings(),
        ];
        
        return responseSuccess('success', 'Settings fetched successfully', [
            'settings' => $settings
        ]);
    }

    /**
     * Update settings.
     *
     * Group 6 (FA-022): the old code returned success without reading the
     * request body or writing anything. Persist the submitted general
     * fields that map to real general_settings columns, and return the
     * saved values. Unknown keys are ignored, not stored.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'nullable|string|max:100',
            'currency' => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:5',
            'maintenance_mode' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $general = gs();
        if ($request->filled('site_name')) $general->site_name = $request->site_name;
        if ($request->filled('currency')) $general->cur_text = $request->currency;
        if ($request->filled('currency_symbol')) $general->cur_sym = $request->currency_symbol;
        if ($request->has('maintenance_mode')) $general->maintenance_mode = (int) $request->boolean('maintenance_mode');
        $general->save();

        return responseSuccess('success', 'Settings updated successfully', [
            'settings' => $this->getGeneralSettings(),
        ]);
    }

    /**
     * Get general settings
     */
    public function general()
    {
        $settings = $this->getGeneralSettings();
        
        return responseSuccess('success', 'General settings fetched successfully', [
            'settings' => $settings
        ]);
    }

    /**
     * Update general settings
     */
    public function updateGeneral(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => 'required|string|max:100',
            'site_title' => 'required|string|max:200',
            'currency' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:5',
            'timezone' => 'required|string|max:50',
            'date_format' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        // This would typically update database
        // For now, return success
        
        return responseSuccess('success', 'General settings updated successfully');
    }

    /**
     * Get payment settings
     */
    public function payment()
    {
        $settings = $this->getPaymentSettings();
        
        return responseSuccess('success', 'Payment settings fetched successfully', [
            'settings' => $settings
        ]);
    }

    /**
     * Update payment settings
     */
    public function updatePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_methods' => 'required|array',
            'default_payment_method' => 'required|string',
            'currency_conversion_rate' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        return responseSuccess('success', 'Payment settings updated successfully');
    }

    /**
     * Get notification settings
     */
    public function notification()
    {
        $settings = $this->getNotificationSettings();
        
        return responseSuccess('success', 'Notification settings fetched successfully', [
            'settings' => $settings
        ]);
    }

    /**
     * Update notification settings.
     *
     * Group 6 (FA-023): the old code validated the three flags then
     * returned success without persisting them. Persist to
     * general_settings (pn/en/sn) and return the saved values.
     */
    public function updateNotification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email_notifications' => 'required|boolean',
            'sms_notifications' => 'required|boolean',
            'push_notifications' => 'required|boolean',
            'notification_templates' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $general = gs();
        $general->en = (int) $request->boolean('email_notifications');
        $general->sn = (int) $request->boolean('sms_notifications');
        $general->pn = (int) $request->boolean('push_notifications');
        $general->save();

        return responseSuccess('success', 'Notification settings updated successfully', [
            'settings' => $this->getNotificationSettings(),
        ]);
    }

    /**
     * Get security settings
     */
    public function security()
    {
        $settings = $this->getSecuritySettings();
        
        return responseSuccess('success', 'Security settings fetched successfully', [
            'settings' => $settings
        ]);
    }

    /**
     * Update security settings
     */
    public function updateSecurity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'two_factor_auth' => 'required|boolean',
            'password_policy' => 'required|array',
            'login_attempts' => 'required|integer|min:1|max:10',
            'session_timeout' => 'required|integer|min:5|max:480',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        return responseSuccess('success', 'Security settings updated successfully');
    }

    /**
     * Get general settings data. Group 6: reads the real general_settings
     * row (site_name / currency / maintenance_mode) so a save survives a
     * reload; timezone/date_format/time_format/language have no columns
     * and stay display defaults.
     */
    private function getGeneralSettings()
    {
        $general = gs();

        return [
            'site_name' => $general->site_name ?? 'Hotel Management System',
            'site_title' => ($general->site_name ?? 'Hotel Management System') . ' - Admin Panel',
            'currency' => $general->cur_text ?? 'INR',
            'currency_symbol' => $general->cur_sym ?? '₹',
            'timezone' => 'Asia/Kolkata',
            'date_format' => 'd-m-Y',
            'time_format' => '12h',
            'language' => 'en',
            'maintenance_mode' => (bool) ($general->maintenance_mode ?? false),
        ];
    }

    /**
     * Get payment settings data
     */
    private function getPaymentSettings()
    {
        return [
            'payment_methods' => ['stripe', 'razorpay', 'paypal', 'bank_transfer'],
            'default_payment_method' => 'stripe',
            'currency_conversion_rate' => 1.0,
            'payment_gateways' => [
                'stripe' => [
                    'enabled' => true,
                    'public_key' => 'pk_test_***',
                    'secret_key' => 'sk_test_***',
                ],
                'razorpay' => [
                    'enabled' => true,
                    'key_id' => 'rzp_test_***',
                    'key_secret' => '***',
                ],
            ],
        ];
    }

    /**
     * Get notification settings data. Group 6: reads the real persisted
     * flags (en/sn/pn) instead of hardcoded true, so a save survives a
     * reload. Templates/email_config stay static shapes (no columns).
     */
    private function getNotificationSettings()
    {
        $general = gs();

        return [
            'email_notifications' => (bool) ($general->en ?? true),
            'sms_notifications' => (bool) ($general->sn ?? true),
            'push_notifications' => (bool) ($general->pn ?? true),
            'notification_templates' => [
                'booking_confirmation' => [
                    'email' => true,
                    'sms' => true,
                    'push' => true,
                ],
                'payment_received' => [
                    'email' => true,
                    'sms' => false,
                    'push' => true,
                ],
            ],
            'email_config' => [
                'driver' => 'smtp',
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'encryption' => 'tls',
            ],
        ];
    }

    /**
     * Get security settings data
     */
    private function getSecuritySettings()
    {
        return [
            'two_factor_auth' => true,
            'password_policy' => [
                'min_length' => 8,
                'require_numbers' => true,
                'require_special_chars' => true,
                'require_uppercase' => true,
            ],
            'login_attempts' => 5,
            'session_timeout' => 30, // minutes
            'ip_whitelist' => [],
            'rate_limiting' => [
                'enabled' => true,
                'requests_per_minute' => 60,
            ],
        ];
    }
}
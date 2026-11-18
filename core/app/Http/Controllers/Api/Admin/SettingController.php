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
     * Update general settings. Persists the fields that map to real
     * general_settings columns. timezone / date_format / site_title
     * have no columns: timezone is read from config('app.timezone'),
     * the others stay display defaults (see getGeneralSettings).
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

        $general = gs();
        $general->site_name = $request->site_name;
        $general->cur_text = $request->currency;
        $general->cur_sym = $request->currency_symbol;
        $general->save();

        return responseSuccess('success', 'General settings updated successfully', [
            'settings' => $this->getGeneralSettings(),
        ]);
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
     * Update payment settings. The enabled methods are persisted to
     * the real gateways table (status per alias); the default method
     * and conversion rate live on general_settings.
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

        $aliasMap = [
            'stripe' => ['Stripe', 'StripeJs', 'StripeV3'],
            'razorpay' => ['Razorpay'],
            'paypal' => ['Paypal', 'PaypalSdk'],
            'bank_transfer' => ['bank_transfer'],
        ];
        $wanted = array_map('strtolower', $request->payment_methods);
        foreach ($aliasMap as $key => $aliases) {
            \App\Models\Gateway::whereIn('alias', $aliases)
                ->update(['status' => in_array($key, $wanted, true) ? 1 : 0]);
        }

        $general = gs();
        $general->default_payment_method = $request->default_payment_method;
        if ($request->filled('currency_conversion_rate')) {
            $general->currency_conversion_rate = $request->currency_conversion_rate;
        }
        $general->save();

        return responseSuccess('success', 'Payment settings updated successfully', [
            'settings' => $this->getPaymentSettings(),
        ]);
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
     * Update security settings. Persisted to general_settings; the
     * password minimum is honoured by the registration/reset rules
     * (Password::min(gs('security_password_min_length') ?? 6)).
     * shortcut: max login attempts is stored but no login throttle
     * enforces it yet; wire a throttle middleware to enforce it.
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

        $general = gs();
        $general->security_two_factor_required = (int) $request->boolean('two_factor_auth');
        $general->security_password_min_length = (int) ($request->password_policy['min_length'] ?? 6);
        $general->security_max_login_attempts = (int) $request->login_attempts;
        $general->security_session_timeout_minutes = (int) $request->session_timeout;
        $general->save();

        return responseSuccess('success', 'Security settings updated successfully', [
            'settings' => $this->getSecuritySettings(),
        ]);
    }

    /**
     * Get general settings data. Group 6: reads the real general_settings
     * row (site_name / currency / maintenance_mode) so a save survives a
     * reload; timezone comes from config('app.timezone'); date_format /
     * time_format / language have no columns and stay display defaults.
     */
    private function getGeneralSettings()
    {
        $general = gs();

        return [
            'site_name' => $general->site_name ?? 'Hotel Management System',
            'site_title' => ($general->site_name ?? 'Hotel Management System') . ' - Admin Panel',
            'currency' => $general->cur_text ?? 'INR',
            'currency_symbol' => $general->cur_sym ?? '₹',
            'timezone' => config('app.timezone', 'UTC'),
            'date_format' => 'd-m-Y',
            'time_format' => '12h',
            'language' => 'en',
            'maintenance_mode' => (bool) ($general->maintenance_mode ?? false),
        ];
    }

    /**
     * Get payment settings data from the real gateways table and
     * general_settings. Key values are never returned; only whether a
     * gateway is enabled and whether credentials are configured.
     */
    private function getPaymentSettings()
    {
        $general = gs();
        $gateways = \App\Models\Gateway::all()->map(function ($gw) {
            $params = $gw->gateway_parameters;
            $configured = false;
            if (is_object($params) || is_array($params)) {
                $configured = count((array) $params) > 0;
            } elseif (is_string($params)) {
                $configured = trim($params, '{} ') !== '';
            }
            return [
                'alias' => $gw->alias,
                'name' => $gw->name,
                'enabled' => (bool) $gw->status,
                'configured' => $configured,
            ];
        })->all();

        $aliasToKey = [
            'Stripe' => 'stripe', 'StripeJs' => 'stripe', 'StripeV3' => 'stripe',
            'Razorpay' => 'razorpay',
            'Paypal' => 'paypal', 'PaypalSdk' => 'paypal',
            'bank_transfer' => 'bank_transfer',
        ];
        $enabledMethods = [];
        foreach ($gateways as $gw) {
            if ($gw['enabled'] && isset($aliasToKey[$gw['alias']])) {
                $enabledMethods[] = $aliasToKey[$gw['alias']];
            }
        }

        return [
            'payment_methods' => array_values(array_unique($enabledMethods)),
            'default_payment_method' => $general->default_payment_method ?? null,
            'currency_conversion_rate' => $general->currency_conversion_rate !== null ? (float) $general->currency_conversion_rate : 1.0,
            'payment_gateways' => $gateways,
        ];
    }

    /**
     * Get notification settings data. Group 6: reads the real persisted
     * flags (en/sn/pn) instead of hardcoded true, so a save survives a
     * reload. The mail host/port come from the real mail config.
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
                'driver' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'encryption' => config('mail.mailers.smtp.encryption'),
            ],
        ];
    }

    /**
     * Get security settings data from the stored admin values.
     * Defaults match the real enforcement: passwords require at
     * least 6 characters (Password::min(6) in the auth rules, plus
     * mixed-case/numbers/symbols when secure_password is on), the
     * session lifetime comes from config, and there is no global
     * 2FA enforcement or login throttle unless one is stored here.
     */
    private function getSecuritySettings()
    {
        $general = gs();
        $strong = (bool) ($general->secure_password ?? false);

        return [
            'two_factor_auth' => (bool) ($general->security_two_factor_required ?? false),
            'password_policy' => [
                'min_length' => (int) ($general->security_password_min_length ?? 6),
                'require_numbers' => $strong,
                'require_special_chars' => $strong,
                'require_uppercase' => $strong,
            ],
            'login_attempts' => $general->security_max_login_attempts !== null ? (int) $general->security_max_login_attempts : null,
            'session_timeout' => (int) ($general->security_session_timeout_minutes ?? config('session.lifetime', 120)),
            'ip_whitelist' => [],
            'rate_limiting' => [
                'enabled' => $general->security_max_login_attempts !== null,
                'requests_per_minute' => 60,
            ],
        ];
    }
}
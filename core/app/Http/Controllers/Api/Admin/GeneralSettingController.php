<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Frontend;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    public function systemSetting()
    {
        
        $settings = json_decode(file_get_contents(resource_path('views/admin/setting/settings.json')));
        return responseSuccess('success', ['Data fetched successfully'], ['settings' => $settings]);
    }
    public function general()
    {
        
        $timezones = timezone_identifiers_list();
        $currentTimezone = array_search(config('app.timezone'), $timezones);
        return responseSuccess('success', ['Data fetched successfully'], [
            'timezones' => $timezones, 
            'currentTimezone' => $currentTimezone,
            'general_setting' => gs()
        ]);
    }

    public function generalUpdate(Request $request)
    {
        $maxNumber          = $request->payment_before ?? 0;
        $appVideoValidation = 'nullable';

        $general = gs();
        if ($general->app_video == null) {
            $appVideoValidation = ['required', new FileTypeValidate(['mp4', 'mov', 'ogg', 'gt'])];
        }

        $request->validate([
            'site_name' => 'required|string|max:40',
            'cur_text' => 'required|string|max:40',
            'cur_sym' => 'required|string|max:40',
            'base_color' => 'nullable|regex:/^[a-f0-9]{6}$/i',
            'timezone' => 'required|integer',
            'currency_format' => 'required|in:1,2,3',
            'paginate_number' => 'required|integer',
            'max_star_rating'       => 'required|integer|gte:3',
            'popularity_count_from' => 'required|integer|gte:1',
            'room_extension_hours_limit' => 'required|integer|gte:1',
            'bill_per_month'        => 'required|numeric|gte:0',
            'maximum_payment_month' => 'required|integer|gte:1',
            'payment_before'        => 'required|integer|gt:0|lt:29',
            'remind_before_days'    => 'required|array',
            'remind_before_days.*'  => 'integer|min:1|max:' . $maxNumber,
            'app_video'             => $appVideoValidation,
            'google_maps_api_key'   => 'nullable|string|max:255',
            'openweather_api_key'   => 'nullable|string|max:255',
            'default_printer'       => 'nullable|string|max:255',
            'auto_scan_printers'    => 'nullable|in:0,1'
        ]);

        $timezones = timezone_identifiers_list();
        $timezone = @$timezones[$request->timezone] ?? 'UTC';

        $general->site_name = $request->site_name;
        $general->cur_text = $request->cur_text;
        $general->cur_sym = $request->cur_sym;
        $general->paginate_number = $request->paginate_number;
        $general->base_color = str_replace('#', '', $request->base_color);
        $general->currency_format = $request->currency_format;
        $general->max_star_rating               = $request->max_star_rating;
        $general->popularity_count_from         = $request->popularity_count_from;
        $general->room_extension_hours_limit    = $request->room_extension_hours_limit;
        $general->bill_per_month                = $request->bill_per_month;
        $general->payment_before                = $request->payment_before;
        $general->remind_before_days            = $request->remind_before_days;
        $general->maximum_payment_month         = $request->maximum_payment_month;
        $general->google_maps_api_key           = $request->google_maps_api_key;
        $general->openweather_api_key           = $request->openweather_api_key;
        $general->default_printer               = $request->default_printer;
        $general->auto_scan_printers            = $request->auto_scan_printers ?? 0;

        if ($request->hasFile('app_video')) {
            try {
                $old = $general->app_video ? 'assets/video/' . $general->app_video : null;
                $general->app_video = fileUploader($request->app_video, 'assets/video', null, $old);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload the app video']);
            }
        }

        $general->save();

        $timezoneFile = config_path('timezone.php');
        $content = '<?php $timezone = "' . $timezone . '" ?>';
        file_put_contents($timezoneFile, $content);
        return responseSuccess('success', ['General setting updated successfully']);
    }

    public function newsletterSettings()
    {
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], [
            'newsletter' => [
                'newsletter_enabled' => (int) ($general->newsletter_enabled ?? 1),
                'newsletter_success_message' => (string) ($general->newsletter_success_message ?? 'Subscribed successfully'),
                'newsletter_already_message' => (string) ($general->newsletter_already_message ?? 'You are already subscribed'),
                'newsletter_disabled_message' => (string) ($general->newsletter_disabled_message ?? 'Newsletter is currently disabled'),
            ],
        ]);
    }

    public function newsletterSettingsUpdate(Request $request)
    {
        $request->validate([
            'newsletter_enabled' => 'required|in:0,1',
            'newsletter_success_message' => 'nullable|string|max:255',
            'newsletter_already_message' => 'nullable|string|max:255',
            'newsletter_disabled_message' => 'nullable|string|max:255',
        ]);

        $general = gs();
        $general->newsletter_enabled = (int) $request->newsletter_enabled;
        if ($request->has('newsletter_success_message')) {
            $general->newsletter_success_message = $request->newsletter_success_message;
        }
        if ($request->has('newsletter_already_message')) {
            $general->newsletter_already_message = $request->newsletter_already_message;
        }
        if ($request->has('newsletter_disabled_message')) {
            $general->newsletter_disabled_message = $request->newsletter_disabled_message;
        }
        $general->save();

        return responseSuccess('success', ['Newsletter settings updated successfully']);
    }

    public function systemConfiguration()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], [
            'general_setting' => gs()
        ]);
    }


    public function systemConfigurationSubmit(Request $request)
    {
        $general = gs();
        $general->kv = $request->kv ? Status::ENABLE : Status::DISABLE;
        $general->ev = $request->ev ? Status::ENABLE : Status::DISABLE;
        $general->en = $request->en ? Status::ENABLE : Status::DISABLE;
        $general->sv = $request->sv ? Status::ENABLE : Status::DISABLE;
        $general->sn = $request->sn ? Status::ENABLE : Status::DISABLE;
        $general->pn = $request->pn ? Status::ENABLE : Status::DISABLE;
        $general->force_ssl = $request->force_ssl ? Status::ENABLE : Status::DISABLE;
        $general->secure_password = $request->secure_password ? Status::ENABLE : Status::DISABLE;
        $general->registration = $request->registration ? Status::ENABLE : Status::DISABLE;
        $general->agree = $request->agree ? Status::ENABLE : Status::DISABLE;
        $general->multi_language = $request->multi_language ? Status::ENABLE : Status::DISABLE;
        $general->is_enable_owner_request  = $request->is_enable_owner_request ? Status::ENABLE : Status::DISABLE;
        $general->save();
        return responseSuccess('success', ['System configuration updated successfully']);
    }


    public function logoIcon()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], [
            'general_setting' => gs()
        ]);
    }

    public function logoIconUpdate(Request $request)
    {
        $request->validate([
            'logo' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'logo_dark' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'favicon' => ['image', new FileTypeValidate(['png'])],
        ]);
        $path = getFilePath('logoIcon');
        if ($request->hasFile('logo')) {
            try {
                fileUploader($request->logo, $path, filename: 'logo.png');
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload the logo']);
            }
        }

        if ($request->hasFile('logo_dark')) {
            try {
                fileUploader($request->logo_dark, $path, filename: 'logo_dark.png');
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload the dark logo']);
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                fileUploader($request->favicon, $path, filename: 'favicon.png');
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload the favicon']);
            }
        }
        return responseSuccess('success', ['Logo & favicon updated successfully']);
    }

    public function customCss()
    {
        
        $file = activeTemplate(true) . 'css/custom.css';
        $fileContent = @file_get_contents($file);
        return responseSuccess('success', ['Data fetched successfully'], ['fileContent' => $fileContent]);
    }

    public function sitemap()
    {
        
        $file = 'sitemap.xml';
        $fileContent = @file_get_contents($file);
        return responseSuccess('success', ['Data fetched successfully'], ['fileContent' => $fileContent]);
    }

    public function sitemapSubmit(Request $request)
    {
        $file = 'sitemap.xml';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->sitemap);
        return responseSuccess('success', ['Sitemap updated successfully']);
    }



    public function robot()
    {
        
        $file = 'robots.xml';
        $fileContent = @file_get_contents($file);
        return responseSuccess('success', ['Data fetched successfully'], ['fileContent' => $fileContent]);
    }

    public function robotSubmit(Request $request)
    {
        $file = 'robots.xml';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->robots);
        return responseSuccess('success', ['Robots txt updated successfully']);
    }


    public function customCssSubmit(Request $request)
    {
        $file = activeTemplate(true) . 'css/custom.css';
        if (!file_exists($file)) {
            fopen($file, "w");
        }
        file_put_contents($file, $request->css);
        return responseSuccess('success', ['CSS updated successfully']);
    }

    public function maintenanceMode()
    {
        
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->firstOrFail();
        return responseSuccess('success', ['Data fetched successfully'], [
            'maintenance' => $maintenance,
            'general_setting' => gs()
        ]);
    }

    public function maintenanceModeSubmit(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'image' => ['nullable', new FileTypeValidate(['jpg', 'jpeg', 'png'])]
        ]);
        $general = gs();
        $general->maintenance_mode = $request->status ? Status::ENABLE : Status::DISABLE;
        $general->save();

        $maintenance = Frontend::where('data_keys', 'maintenance.data')->firstOrFail();
        $image = @$maintenance->data_values->image;
        if ($request->hasFile('image')) {
            try {
                $old = $image;
                $image = fileUploader($request->image, getFilePath('maintenance'), getFileSize('maintenance'), $old);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload your image']);
            }
        }

        $maintenance->data_values = [
            'description' => $request->description,
            'image' => $image
        ];
        $maintenance->save();

        return responseSuccess('success', ['Maintenance mode updated successfully']);
    }

    public function cookie()
    {
        
        $cookie = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        return responseSuccess('success', ['Data fetched successfully'], ['cookie' => $cookie]);
    }

    public function cookieSubmit(Request $request)
    {
        $request->validate([
            'short_desc' => 'required|string|max:255',
            'description' => 'required',
        ]);
        $cookie = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        $cookie->data_values = [
            'short_desc' => $request->short_desc,
            'description' => $request->description,
            'status' => $request->status ? Status::ENABLE : Status::DISABLE,
        ];
        $cookie->save();
        return responseSuccess('success', ['Cookie policy updated successfully']);
    }


    public function socialiteCredentials()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], [
            'socialite_credentials' => gs('socialite_credentials')
        ]);
    }

    public function updateSocialiteCredentialStatus($key)
    {
        $general = gs();
        $credentials = $general->socialite_credentials;
        try {
            $credentials->$key->status = $credentials->$key->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        } catch (\Throwable $th) {
            abort(404);
        }

        $general->socialite_credentials = $credentials;
        $general->save();

        return responseSuccess('success', ['Status changed successfully']);
    }

    public function updateSocialiteCredential(Request $request, $key)
    {
        $general = gs();
        $credentials = $general->socialite_credentials;
        try {
            @$credentials->$key->client_id = $request->client_id;
            @$credentials->$key->client_secret = $request->client_secret;
        } catch (\Throwable $th) {
            abort(404);
        }
        $general->socialite_credentials = $credentials;
        $general->save();

        return responseSuccess('success', [ucfirst($key) . ' credential updated successfully']);
    }
}

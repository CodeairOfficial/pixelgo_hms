<?php

use App\Constants\Status;
use App\Lib\GoogleAuthenticator;
use App\Models\Extension;
use App\Models\Frontend;
use App\Models\GeneralSetting;
use Carbon\Carbon;
use App\Lib\Captcha;
use App\Lib\ClientInfo;
use App\Lib\CurlRequest;
use App\Lib\FileManager;
use App\Models\BookingActionHistory;
use App\Models\HotelSetting;
use App\Models\Language;
use App\Models\Owner;
use App\Models\Role;
use App\Notify\Notify;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

use App\Services\VendorContext;

function systemDetails()
{
    $system['name'] = 'PixelGo HMS';
    $system['version'] = '5.1.0';
    $system['build_version'] = '6.2.0';
    return $system;
}

function slug($string)
{
    return Str::slug($string);
}

function verificationCode($length)
{
    if ($length == 0)
        return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1) . '9';
    return random_int($min, $max);
}

function getNumber($length = 8)
{
    $characters = '1234567890';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}


function activeTemplate($asset = false)
{
    $template = activeTemplateName();
    if ($asset)
        return 'assets/templates/' . $template . '/';
    return 'templates.' . $template . '.';
}

function activeTemplateName()
{
    // 1. Check Vendor Context (Frontend Guest View)
    try {
        if (app()->bound(VendorContext::class)) {
            $context = app(VendorContext::class);
            if ($context->isVendorSite()) {
                $website = $context->getVendor();
                if ($website && $website->template) {
                    $slug = $website->template->slug;
                    // §20.5(a): the template row can point at a slug with
                    // no view directory (e.g. luxury). A missing dir 500d
                    // every Template:: view, so fall back to basic.
                    if ($slug && is_dir(resource_path('views/templates/'.$slug))) {
                        return $slug;
                    }
                    return 'basic';
                }
            }
        }
    } catch (\Exception $e) {
    }

    // 2. Check Session Override (Dev/Admin Preview)
    if (session('template')) {
        return session('template');
    }

    // 3. Check Authenticated Owner Settings
    if (authOwner()) {
        $themeId = hotelSetting('theme_template_id');
        if ($themeId) {
            $tpl = DB::table('templates')->where('id', $themeId)->first();
            if ($tpl && isset($tpl->slug) && $tpl->slug) {
                return $tpl->slug;
            }
        }
    }

    // 4. Fallback to System Default
    $default = gs('active_template');
    if ($default && is_dir(resource_path('views/templates/'.$default))) {
        return $default;
    }
    return 'basic';
}

function siteLogo($type = null)
{
    $name = $type ? "/logo_$type.png" : '/logo.png';
    return getImage(getFilePath('logoIcon') . $name);
}
function siteFavicon()
{
    return getImage(getFilePath('logoIcon') . '/favicon.png');
}

function loadReCaptcha()
{
    return Captcha::reCaptcha();
}

function loadCustomCaptcha($width = '100%', $height = 46, $bgColor = '#003')
{
    return Captcha::customCaptcha($width, $height, $bgColor);
}

function verifyCaptcha()
{
    return Captcha::verify();
}

function loadExtension($key)
{
    $extension = Extension::where('act', $key)->where('status', Status::ENABLE)->first();
    return $extension ? $extension->generateScript() : '';
}

function getTrx($length = 12)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function getAmount($amount, $length = 2)
{
    $amount = round($amount ?? 0, $length);
    return $amount + 0;
}

function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false, $currencyFormat = true)
{
    $separator = '';
    if ($separate) {
        $separator = ',';
    }
    $printAmount = number_format($amount, $decimal, '.', $separator);
    if ($exceptZeros) {
        $exp = explode('.', $printAmount);
        if ($exp[1] * 1 == 0) {
            $printAmount = $exp[0];
        } else {
            $printAmount = rtrim($printAmount, '0');
        }
    }
    if ($currencyFormat) {
        if (gs('currency_format') == Status::CUR_BOTH) {
            return gs('cur_sym') . $printAmount . ' ' . __(gs('cur_text'));
        } elseif (gs('currency_format') == Status::CUR_TEXT) {
            return $printAmount . ' ' . __(gs('cur_text'));
        } else {
            return gs('cur_sym') . $printAmount;
        }
    }
    return $printAmount;
}


function removeElement($array, $value)
{
    return array_diff($array, (is_array($value) ? $value : array($value)));
}

function cryptoQR($wallet)
{
    return "https://api.qrserver.com/v1/create-qr-code/?data=$wallet&size=300x300&ecc=m";
}

function keyToTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}


function titleToKey($text)
{
    return strtolower(str_replace(' ', '_', $text));
}


function strLimit($title = null, $length = 10)
{
    return Str::limit($title, $length);
}


function getIpInfo()
{
    $ipInfo = ClientInfo::ipInfo();
    return $ipInfo;
}


function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}


function getTemplates()
{
    // Purchase code validation and external API calls removed
    // Template fetching functionality disabled
    return null;
}

function authOwner()
{
    // 1. Check session-based owner guard (web requests)
    $owner = auth()->guard('owner')->user();
    if ($owner)
        return $owner;

    // 2. Fallback: Sanctum token auth (API requests)
    $user = auth()->user();
    if ($user && $user instanceof \App\Models\Owner) {
        return $user;
    }

    return null;
}

function authAdmin()
{
    return auth()->guard('admin')->user();
}

function authUser()
{
    return auth()->guard('web')->user();
}


function getPageSections($arr = false)
{
    $jsonUrl = resource_path('views/') . str_replace('.', '/', activeTemplate()) . 'sections.json';
    $sections = json_decode(file_get_contents($jsonUrl));
    if ($arr) {
        $sections = json_decode(file_get_contents($jsonUrl), true);
        ksort($sections);
    }
    return $sections;
}


function getImage($image, $size = null)
{
    if (empty($image)) {
        return $size ? route('placeholder.image', $size) : asset('assets/images/default.png');
    }

    // If already a full URL (e.g. AWS S3 / R2 Object Storage URL)
    if (filter_var($image, FILTER_VALIDATE_URL)) {
        return $image;
    }

    // If edge CDN is configured in environment
    if ($cdnUrl = env('ASSET_CDN_URL')) {
        return rtrim($cdnUrl, '/') . '/' . ltrim(str_replace('public/', '', $image), '/');
    }

    $clean = '';

    // Check if it's an absolute path
    if (file_exists($image) && is_file($image)) {
        return asset($image) . $clean;
    }

    // Check if it's a relative path from public directory
    $publicPath = public_path($image);
    if (file_exists($publicPath) && is_file($publicPath)) {
        return asset($image) . $clean;
    }

    if ($size) {
        return route('placeholder.image', $size);
    }
    return asset('assets/images/default.png');
}


function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true, $pushImage = null)
{
    $globalShortCodes = [
        'site_name' => gs('site_name'),
        'site_currency' => gs('cur_text'),
        'currency_symbol' => gs('cur_sym'),
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->pushImage = $pushImage;
    $notify->userColumn = isset($user->id) ? $user->getForeignKey() : 'user_id';
    $notify->send();
}

function getPaginate($paginate = null)
{
    if (!$paginate) {
        $paginate = gs('paginate_number');
    }
    return $paginate;
}

function paginateLinks($data, $view = null)
{
    return $data->appends(request()->all())->links($view);
}


function menuActive($routeName, $type = null, $param = null)
{
    if ($type == 3)
        $class = 'side-menu--open';
    elseif ($type == 2)
        $class = 'sidebar-submenu__open';
    else
        $class = 'active';

    if (is_array($routeName)) {
        foreach ($routeName as $key => $value) {
            if (request()->routeIs($value))
                return $class;
        }
    } elseif (request()->routeIs($routeName)) {
        if ($param) {
            $routeParam = array_values(@request()->route()->parameters ?? []);
            if (strtolower(@$routeParam[0]) == strtolower($param))
                return $class;
            else
                return;
        }
        return $class;
    }
}


function fileUploader($file, $location, $size = null, $old = null, $thumb = null, $filename = null)
{
    $fileManager = new FileManager($file);
    $fileManager->path = $location;
    $fileManager->size = $size;
    $fileManager->old = $old;
    $fileManager->thumb = $thumb;
    $fileManager->filename = $filename;
    $fileManager->upload();
    return $fileManager->filename;
}

function fileManager()
{
    return new FileManager();
}

function getFilePath($key)
{
    if (empty($key) || !is_string($key))
        return null;
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    if (empty($key) || !is_string($key))
        return null;
    return fileManager()->$key()->size;
}

function getFileExt($key)
{
    if (empty($key) || !is_string($key))
        return null;
    return fileManager()->$key()->extensions;
}

function diffForHumans($date)
{
    $lang = session()->get('lang');
    if (!$lang) {
        $lang = getDefaultLang();
    }

    Carbon::setlocale($lang);
    return Carbon::parse($date)->diffForHumans();
}


function showDateTime($date, $format = 'Y-m-d h:i A')
{
    if (!$date) {
        return '-';
    }
    $lang = session()->get('lang');
    if (!$lang) {
        $lang = getDefaultLang();
    }

    Carbon::setlocale($lang);
    return Carbon::parse($date)->translatedFormat($format);
}

function getDefaultLang()
{
    return Language::where('is_default', Status::YES)->first()->code ?? 'en';
}


function getContent($dataKeys, $singleQuery = false, $limit = null, $orderById = false)
{

    $templateName = activeTemplateName();
    if ($singleQuery) {
        $content = Frontend::where('tempname', $templateName)->where('data_keys', $dataKeys)->orderBy('id', 'desc')->first();
    } else {
        $article = Frontend::where('tempname', $templateName);
        $article->when($limit != null, function ($q) use ($limit) {
            return $q->limit($limit);
        });
        if ($orderById) {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id')->get();
        } else {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id', 'desc')->get();
        }
    }
    return $content;
}

function verifyG2fa($user, $code, $secret = null)
{
    $authenticator = new GoogleAuthenticator();
    if (!$secret) {
        $secret = $user->tsc;
    }
    $oneCode = $authenticator->getCode($secret);
    $userCode = $code;
    if ($oneCode == $userCode) {
        $user->tv = Status::YES;
        $user->save();
        return true;
    } else {
        return false;
    }
}


function urlPath($routeName, $routeParam = null)
{
    if ($routeParam == null) {
        $url = route($routeName);
    } else {
        $url = route($routeName, $routeParam);
    }
    $basePath = route('home');
    $path = str_replace($basePath, '', $url);
    return $path;
}


function showMobileNumber($number)
{
    $length = strlen($number);
    return substr_replace($number, '***', 2, $length - 4);
}

function showEmailAddress($email)
{
    $endPosition = strpos($email, '@') - 1;
    return substr_replace($email, '***', 1, $endPosition);
}


function getRealIP()
{
    $ip = $_SERVER["REMOTE_ADDR"] ?? '127.0.0.1';
    //Deep detect ip
    if (filter_var(@$_SERVER['HTTP_FORWARDED'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(@$_SERVER['HTTP_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ($ip == '::1') {
        $ip = '127.0.0.1';
    }

    return $ip;
}


function appendQuery($key, $value)
{
    return request()->fullUrlWithQuery([$key => $value]);
}

function dateSort($a, $b)
{
    return strtotime($a) - strtotime($b);
}

function dateSorting($arr)
{
    usort($arr, "dateSort");
    return $arr;
}

function gs($key = null)
{
    $general = Cache::get('GeneralSetting');
    if (!$general) {
        $general = GeneralSetting::first();
        Cache::put('GeneralSetting', $general);
    }
    if ($key)
        return @$general->$key;
    return $general;
}
function isImage($string)
{
    $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif');
    $fileExtension = pathinfo($string, PATHINFO_EXTENSION);
    if (in_array($fileExtension, $allowedExtensions)) {
        return true;
    } else {
        return false;
    }
}

function isHtml($string)
{
    if (preg_match('/<.*?>/', $string)) {
        return true;
    } else {
        return false;
    }
}


function convertToReadableSize($size)
{
    preg_match('/^(\d+)([KMG])$/', $size, $matches);
    $size = (int) $matches[1];
    $unit = $matches[2];

    if ($unit == 'G') {
        return $size . 'GB';
    }

    if ($unit == 'M') {
        return $size . 'MB';
    }

    if ($unit == 'K') {
        return $size . 'KB';
    }

    return $size . $unit;
}


function frontendImage($sectionName, $image, $size = null, $seo = false)
{
    if ($seo) {
        return getImage('assets/images/frontend/' . $sectionName . '/seo/' . $image, $size);
    }
    return getImage('assets/images/frontend/' . $sectionName . '/' . $image, $size);
}

function buildResponse($remark, $status, $notify, $data = null)
{
    $response = [
        'remark' => $remark,
        'status' => $status,
    ];
    $message = [];
    if ($notify instanceof \Illuminate\Support\MessageBag) {
        $message['error'] = collect($notify)->map(function ($item) {
            return $item[0];
        })->values()->toArray();
    } else {
        $message = [
            $status => collect($notify)->map(function ($item) {
                if (is_string($item)) {
                    return $item;
                }
                if (count($item) > 1) {
                    return $item[1];
                }
                return $item[0];
            })->toArray()
        ];
    }
    $response['message'] = $message;
    if ($data) {
        $response['data'] = $data;
    }
    return response()->json($response);
}

function responseSuccess($remark, $notify, $data = null)
{
    return buildResponse($remark, 'success', $notify, $data);
}
function responseError($remark, $notify, $data = null)
{
    return buildResponse($remark, 'error', $notify, $data);
}

function actionTakenBy($item)
{
    return @Owner::find($item->owner_id)->name;
}

function bookingActionRecord($bookingId, $owner, $remark)
{
    $action = new BookingActionHistory();
    $action->booking_id = $bookingId;
    $action->remark = $remark;
    $action->owner_id = $owner;
    $action->save();
}

function can($code)
{
    return Role::hasPermission($code);
}


function todaysDate()
{
    return Carbon::now()->toDateString();
}

function getOwnerParentId()
{
    try {
        if (app()->bound(VendorContext::class)) {
            $context = app(VendorContext::class);
            if ($context->isVendorSite()) {
                return $context->getOwnerId();
            }
        }
    } catch (\Exception $e) {
    }

    $owner = authOwner();
    if ($owner) {
        return $owner->parent_id ? $owner->parent_id : $owner->id;
    }
    $tenantId = session()->get('tenant_owner_id');
    if ($tenantId) {
        return (int) $tenantId;
    }
    return 0;
}

function getParentOwner()
{
    $owner = authOwner();
    if ($owner->parent_id) {
        $owner = Owner::where('id', $owner->parent_id)->first();
    }

    return $owner;
}

function generateStrongPassword($length = 6)
{
    $charset = '0123456789@%$abcdefghijklmnopqrstuvwxyz';
    $password = '';

    for ($i = 0; $i < $length; $i++) {
        $randomIndex = rand(0, strlen($charset) - 1);
        $password .= $charset[$randomIndex];
    }

    return $password;
}

function currentAuth()
{
    $user = null;
    $column = null;
    $type = null;

    if (auth()->user()) {
        $user = auth()->user();
        $column = 'user_id';
        $type = 'user';
    } elseif (authOwner()) {
        $user = authOwner();
        $column = 'owner_id';
        $type = 'owner';
    }

    return [
        'user' => $user,
        'column' => $column,
        'type' => $type
    ];
}

function plural($variable, $value)
{
    return Str::plural($variable, $value);
}

function getCurrentHotelId()
{
    try {
        if (app()->bound(VendorContext::class)) {
            $context = app(VendorContext::class);
            if ($context->isVendorSite()) {
                return $context->getHotelId();
            }
        }
    } catch (\Exception $e) {
    }

    $owner = authOwner();
    $allowedHotelIds = [];
    if ($owner && $owner->parent_id && $owner->allowed_hotel_ids) {
        $allowedHotelIds = json_decode($owner->allowed_hotel_ids, true);
        if (!is_array($allowedHotelIds)) {
            $allowedHotelIds = [];
        }
        $allowedHotelIds = array_map('intval', $allowedHotelIds);
    }

    $activeMode = activeBusinessMode();
    $hotelId = (int) session()->get('active_hotel_id');

    // For API requests: check X-Hotel-Id header when session is not available
    if (!$hotelId && request()->hasHeader('X-Hotel-Id')) {
        $hotelId = (int) request()->header('X-Hotel-Id');
    }

    if ($hotelId) {
        if (!empty($allowedHotelIds) && !in_array($hotelId, $allowedHotelIds)) {
            session()->forget('active_hotel_id');
        } else {
            $exists = \Illuminate\Support\Facades\DB::table('hotels')
                ->where('id', $hotelId)
                ->where('business_type', $activeMode)
                ->exists();
            if ($exists) {
                return $hotelId;
            } else {
                session()->forget('active_hotel_id');
            }
        }
    }
    $ownerId = getOwnerParentId();
    if ($ownerId) {
        $query = \Illuminate\Support\Facades\DB::table('hotels')
            ->where('owner_id', $ownerId)
            ->where('business_type', $activeMode);

        if (!empty($allowedHotelIds)) {
            $query->whereIn('id', $allowedHotelIds);
        }

        $hotelId = (int) $query->orderByDesc('is_default')
            ->orderBy('id')
            ->value('id');
        if ($hotelId) {
            session()->put('active_hotel_id', $hotelId);
            return $hotelId;
        }
    }
    return 0;
}

function getCurrentOutletId()
{
    $outletId = (int) session()->get('active_outlet_id');
    
    // For API requests: check X-Outlet-Id header when session is not available
    if (!$outletId && request()->hasHeader('X-Outlet-Id')) {
        $outletId = (int) request()->header('X-Outlet-Id');
    }
    
    if ($outletId) {
        // Verify the outlet belongs to the current owner
        $ownerId = getOwnerParentId();
        if ($ownerId) {
            $outletExists = \App\Models\BusinessOutlet::where('owner_id', $ownerId)
                ->where('id', $outletId)
                ->exists();
            
            if ($outletExists) {
                return $outletId;
            } else {
                session()->forget('active_outlet_id');
            }
        }
    }
    
    // If no outlet is selected, try to get default outlet for current module
    $ownerId = getOwnerParentId();
    if ($ownerId) {
        // Try to get outlet based on current hotel context
        $hotelId = getCurrentHotelId();
        if ($hotelId) {
            $outlet = \App\Models\BusinessOutlet::where('owner_id', $ownerId)
                ->where('hotel_id', $hotelId)
                ->first();
            
            if ($outlet) {
                session()->put('active_outlet_id', $outlet->id);
                return $outlet->id;
            }
        }
        
        // Get default outlet for the owner
        $outlet = \App\Models\BusinessOutlet::where('owner_id', $ownerId)
            ->where('is_default', true)
            ->first();
        
        if ($outlet) {
            session()->put('active_outlet_id', $outlet->id);
            return $outlet->id;
        }
        
        // Get first outlet
        $outlet = \App\Models\BusinessOutlet::where('owner_id', $ownerId)
            ->orderBy('id')
            ->first();
        
        if ($outlet) {
            session()->put('active_outlet_id', $outlet->id);
            return $outlet->id;
        }
    }
    
    return 0;
}

function hotelSetting($key = null)
{
    $cached = session()->get('hotelSetting');
    if ($cached) {
        if ($key)
            return @$cached->$key;
        return $cached;
    }

    $query = HotelSetting::where('owner_id', getOwnerParentId());
    $currentHotelId = getCurrentHotelId();
    if ($currentHotelId) {
        $query = $query->where('hotel_id', $currentHotelId);
    }
    $hotelSetting = $query->first();
    session()->put('hotelSetting', $hotelSetting);

    if ($key)
        return @$hotelSetting->$key;
    return $hotelSetting;
}

function getSelectedRooms($bookedRooms, $numberOfRooms)
{
    asort($bookedRooms);

    $selectedRooms = [];
    $i = 0;

    foreach ($bookedRooms as $key => $value) {
        if ($i == $numberOfRooms) {
            break;
        } else {
            $i++;
            $selectedRooms[] = $key;
        }
    }
    return $selectedRooms;
}

function diffInDays($from, $to)
{
    $from = Carbon::parse($from);
    $to = Carbon::parse($to);
    return $from->diffInDays($to);
}

function getCurrentHotel()
{
    $hotelId = getCurrentHotelId();
    if ($hotelId) {
        return \App\Models\Hotel::find($hotelId);
    }
    return null;
}

function checkPlanFeature($featureName, $type = 'feature')
{
    $ownerId = getOwnerParentId();
    if (!$ownerId)
        return false;

    $owner = \App\Models\Owner::find($ownerId);
    if (!$owner || !$owner->plan_id)
        return false;

    $plan = \App\Models\Plan::find($owner->plan_id);
    if (!$plan)
        return false;

    if ($type == 'max_hotels') {
        return $plan->max_hotels;
    }

    if ($type == 'custom_domain') {
        return $plan->allow_custom_domain;
    }

    if ($type == 'hotel_features') {
        if (is_array($plan->hotel_features) && in_array('all', $plan->hotel_features))
            return true;
        return is_array($plan->hotel_features) && in_array($featureName, $plan->hotel_features);
    }

    if ($type == 'restaurant_features') {
        if (is_array($plan->restaurant_features) && in_array('all', $plan->restaurant_features))
            return true;
        return is_array($plan->restaurant_features) && in_array($featureName, $plan->restaurant_features);
    }

    if ($type == 'integration_features') {
        return is_array($plan->integration_features) && in_array($featureName, $plan->integration_features);
    }

    if ($type == 'feature') {
        return is_array($plan->features) && in_array($featureName, $plan->features);
    }

    return false;
}

function hasBusinessMode($mode)
{
    $owner = authOwner();
    if (!$owner || empty($owner->business_modes))
        return false;

    // Check if it's already an array (because of Eloquent casting) or a JSON string
    $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];

    // Normalize mode string to lowercase for checking
    return in_array(strtolower($mode), array_map('strtolower', $modes));
}

function activeBusinessMode()
{
    if (session()->has('active_mode')) {
        return session('active_mode');
    }

    $owner = authOwner();
    if (!$owner || empty($owner->business_modes))
        return 'hotel';

    $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
    $default = count($modes) > 0 ? strtolower($modes[0]) : 'hotel';

    session(['active_mode' => $default]);
    return $default;
}

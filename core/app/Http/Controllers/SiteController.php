<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Models\Admin;
use App\Models\AdminNotification;
use App\Models\ContactSubmission;
use App\Models\DemoRequest;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Page;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;


class SiteController extends Controller
{
    public function index()
    {
        $reference = @$_GET['reference'];
        if ($reference) {
            session()->put('reference', $reference);
        }

        $pageTitle = 'Home';
        $sections = Page::where('tempname', activeTemplate())->where('slug', '/')->first();
        $seoContents = $sections?->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;

        // Real room-type rates for the homepage booking calculator.
        // Prices live on room_types (daily_price / hourly_price / monthly_price),
        // not on rooms. Deluxe Rooms (id 1, featured) is the calculator's default.
        $deluxe = \App\Models\RoomType::where('status', 1)
            ->where('name', 'like', '%Deluxe%')
            ->where('daily_price', '>', 0)
            ->orderByDesc('is_featured')->orderBy('id')->first();
        $hourlyType = \App\Models\RoomType::where('status', 1)
            ->where('hourly_price', '>', 0)->orderBy('id')->first();
        $rate = [
            'daily' => (int) ($deluxe->daily_price ?? 1121),
            'hourly' => (int) ($hourlyType->hourly_price ?? 349),
            'monthly' => (int) ($deluxe->monthly_price ?? 21000),
            'name' => $deluxe->name ?? 'Deluxe King',
        ];
        $rate['subtotal'] = $rate['daily'] * 2;
        $rate['gst'] = (int) round($rate['subtotal'] * 0.12);
        $rate['total'] = $rate['subtotal'] + $rate['gst'];

        // No-cache headers: the homepage is a single self-contained response
        // (CSS+JS inlined, 2026-11-10) served over a flaky tunnel to phones.
        // A stale cached copy once rendered completely unstyled on the user's
        // phone; never let a proxy/browser cache serve an old homepage again.
        // Relax later if production caching is wanted for this page.
        return response()
            ->view('templates.basic.mistral_home', compact('pageTitle', 'sections', 'seoContents', 'seoImage', 'rate'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function pages($slug)
    {
        $page = Page::where('tempname', activeTemplate())->where('slug', $slug)->firstOrFail();
        $pageTitle = $page->name;
        $sections = $page->secs;
        $seoContents = $page->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return view('Template::pages', compact('pageTitle', 'sections', 'seoContents', 'seoImage'));
    }



    /** No-cache headers — same reason as SiteController@index (2026-11-10):
     * these pages are single self-contained responses (CSS+JS inlined)
     * served over a flaky tunnel to phones; never let a proxy/browser
     * cache serve a stale copy again. */
    private function noCache($view, $data = [])
    {
        return response()->view($view, $data)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function contact()
    {

        $pageTitle = "Contact Us";
        $user = auth()->user();
        $sections = Page::where('tempname', activeTemplate())->where('slug', 'contact')->first();
        $seoContents = @$sections->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return $this->noCache('Template::marketing.contact', compact('pageTitle', 'user', 'sections', 'seoContents', 'seoImage'));
    }

    public function faq()
    {
        $pageTitle = "Frequently Asked Questions — Hotel, POS, Bar, Banquet & Resort Management";
        return $this->noCache('Template::faq', compact('pageTitle'));
    }


    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $submission = new ContactSubmission();
        $submission->name = $request->name;
        $submission->email = $request->email;
        $submission->phone = $request->phone ?? null;
        $submission->subject = $request->subject;
        $submission->message = $request->message;
        $submission->ip_address = getRealIP();
        $submission->status = 0; // Unread
        $submission->save();

        // Also create a SupportTicket backup so no legacy integration breaks
        $random = getNumber();
        $ticket = new SupportTicket();
        $ticket->user_id = auth()->id() ?? 0;
        $ticket->name = $request->name;
        $ticket->email = $request->email;
        $ticket->priority = Status::PRIORITY_MEDIUM;
        $ticket->ticket = $random;
        $ticket->subject = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status = Status::TICKET_OPEN;
        $ticket->save();

        $message = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message = $request->message;
        $message->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'New Contact Submission: ' . $request->subject;
        $adminNotification->click_url = urlPath('admin.contact.submissions.detail', $submission->id);
        $adminNotification->save();

        $admin = Admin::first();
        notify($admin, 'CONTACT_FORM_SUBMITTED', [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ], ['email'], false);

        $notify[] = ['success', 'Thank you! Your message has been sent to our team at hello@pixelgo.live. We will respond within 14 minutes.'];
        return back()->withNotify($notify);
    }

    public function demoRequestSubmit(Request $request)
    {
        // NOTE: do NOT use $request->validate() here. This app registers a
        // shouldRenderJsonWhen callback that only returns true for api/*
        // routes, so a ValidationException on this web route is converted to
        // a 302 redirect (never a 422 JSON) and the browser fetch then dies
        // following it. Validate manually and answer JSON ourselves.
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'property_name' => 'nullable|string|max:255',
            'property_type' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'biggest_pain' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please add your name and phone / WhatsApp number so the team can reach you.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $demo = new DemoRequest();
        $demo->name = $request->name;
        $demo->phone = $request->phone;
        $demo->property_name = $request->property_name ?? null;
        $demo->property_type = $request->property_type ?? null;
        $demo->city = $request->city ?? null;
        $demo->biggest_pain = $request->biggest_pain ?? null;
        $demo->ip_address = getRealIP();
        $demo->status = 0; // Unread
        $demo->save();

        $adminNotification = new AdminNotification();
        $adminNotification->user_id = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title = 'New Demo Request: ' . ($request->property_name ?: $request->name);
        $adminNotification->click_url = urlPath('admin.demo.requests.detail', $demo->id);
        $adminNotification->save();

        $admin = Admin::first();
        notify($admin, 'DEMO_REQUEST_SUBMITTED', [
            'name' => $request->name,
            'phone' => $request->phone,
            'property_name' => $request->property_name ?? '',
            'property_type' => $request->property_type ?? '',
            'city' => $request->city ?? '',
            'biggest_pain' => $request->biggest_pain ?? '',
        ], ['email'], false);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your demo request has been received. Our team will call you on ' . $request->phone . ' shortly.',
        ]);
    }

    public function policyPages($slug)
    {
        $policy = Frontend::where('slug', $slug)->where('data_keys', 'policy_pages.element')->first();
        $pageTitle = $policy->data_values->title ?? ucwords(str_replace('-', ' ', $slug));
        $seoContents = $policy->seo_content ?? null;
        $seoImage = @$seoContents->image ? frontendImage('policy_pages', $seoContents->image, getFileSize('seo'), true) : null;
        return $this->noCache('Template::policy', compact('policy', 'pageTitle', 'seoContents', 'seoImage', 'slug'));
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        return back();
    }


    public function cookieAccept()
    {
        Cookie::queue('gdpr_cookie', gs('site_name'), 43200);
    }

    public function cookiePolicy()
    {
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        $pageTitle = 'Cookie Policy & Tracking';
        $seoContents = $cookie->seo_content ?? null;
        $seoImage = @$seoContents->image ? frontendImage('cookie', $seoContents->image, getFileSize('seo'), true) : null;
        return $this->noCache('Template::cookie', compact('pageTitle', 'cookie', 'seoContents', 'seoImage'));
    }

    public function placeholderImage($size = null)
    {
        // Group 10 (W09): the old code did explode('x', $size)[0]/[1]
        // with no validation — a malformed size 500d, and a huge size
        // (e.g. 99999x99999) tried to allocate a giant GD canvas.
        if (!is_string($size) || !preg_match('/^(\d+)x(\d+)$/', $size, $m)) {
            abort(400, 'Invalid size. Use WIDTHxHEIGHT, e.g. 800x600.');
        }
        $imgWidth = (int) $m[1];
        $imgHeight = (int) $m[2];
        if ($imgWidth < 1 || $imgHeight < 1 || $imgWidth > 2000 || $imgHeight > 2000) {
            abort(400, 'Size must be between 1x1 and 2000x2000.');
        }
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        // Group 10 (W09): the old code echoed the JPEG with a raw
        // header() call, so the QueryPerformanceMiddleware's later
        // header() failed with "headers already sent" (logged on every
        // placeholder hit). Buffer the bytes and return a Response.
        ob_start();
        imagejpeg($image);
        imagedestroy($image);
        $bytes = ob_get_clean();

        return response($bytes, 200)->header('Content-Type', 'image/jpeg');
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        if (gs('maintenance_mode') == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        $seoContents = $maintenance->seo_content ?? null;
        $seoImage = @$seoContents->image ? frontendImage('maintenance', $seoContents->image, getFileSize('seo'), true) : null;
        return view('Template::maintenance', compact('pageTitle', 'maintenance', 'seoContents', 'seoImage'));
    }
}

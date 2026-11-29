<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\OwnerNotification;
use App\Models\Room;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\PaymentLog;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderPayment;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Constants\Status;
use App\Lib\GoogleAuthenticator;
use App\Models\Deposit;
use Illuminate\Support\Facades\Hash;

class OwnerController extends Controller
{
    public function dashboard(Request $request)
    {
        
        $aggregate = (bool) $request->get('aggregate');
        $bookedRoomsQuery = $aggregate ? BookedRoom::active()->ownerOnly('booking') : BookedRoom::active()->currentOwner('booking');
        $todaysBookedRoomIds = $bookedRoomsQuery->where('booked_for', todaysDate())->pluck('room_id')->toArray();
        $widget['today_booked'] = count($todaysBookedRoomIds);

        $widget['today_available'] = ($aggregate ? Room::ownerOnly() : Room::currentOwner())->active()->whereNotIn('id', $todaysBookedRoomIds)->count();
        $bookingQuery = $aggregate ? Booking::ownerOnly() : Booking::currentOwner();
        $widget['total'] = $bookingQuery->count();
        $widget['active'] = (clone $bookingQuery)->active()->count();
        $widget['pending_checkin'] = (clone $bookingQuery)->active()->KeyNotGiven()->whereDate('check_in', '<=', now())->count();
        $widget['delayed_checkout'] = (clone $bookingQuery)->delayedCheckout()->count();
        $widget['upcoming_checkin'] = (clone $bookingQuery)->active()->whereDate('check_in', '>', now())->whereDate('check_in', '<=', now()->addDays((int) hotelSetting('upcoming_checkin_days')))->count();
        $widget['upcoming_checkout'] = (clone $bookingQuery)->active()->whereDate('check_out', '>', now())->whereDate('check_out', '<=', now()->addDays((int) hotelSetting('upcoming_checkout_days')))->count();
        $widget['low_stock'] = ($aggregate ? RestaurantInventoryItem::ownerOnly() : RestaurantInventoryItem::currentOwner())->whereNotNull('min_stock_alert')->whereColumn('current_qty', '<=', 'min_stock_alert')->count();
        $widget['today_restaurant_orders'] = ($aggregate ? RestaurantOrder::ownerOnly() : RestaurantOrder::currentOwner())->whereDate('created_at', todaysDate())->count();
        $recentRoomPayments = ($aggregate ? RestaurantOrderPayment::ownerOnly() : RestaurantOrderPayment::currentOwner())->where('method', 'room')->latest()->limit(5)->get();
        
        // Add Bar and Banquet metrics
        $widget['today_bar_orders'] = ($aggregate ? \App\Models\BarOrder::ownerOnly() : \App\Models\BarOrder::currentOwner())->whereDate('created_at', todaysDate())->count();
        $widget['upcoming_events'] = ($aggregate ? \App\Models\EventBooking::ownerOnly() : \App\Models\EventBooking::currentOwner())->where('event_date', '>=', todaysDate())->count();

        return responseSuccess('success', ['Data fetched successfully'], ['widget' => $widget, 'recentRoomPayments' => $recentRoomPayments, 'aggregate' => $aggregate]);
    }

    public function pricingDashboard()
    {
        $ownerId = getOwnerParentId();

        // Real counts from the pricing-rule tables for this owner.
        $widget = [
            'seasonal_rules' => \App\Models\SeasonalPricingRule::where('owner_id', $ownerId)->count(),
            'demand_rules' => \App\Models\DemandPricingRule::where('owner_id', $ownerId)->count(),
            'discount_rules' => \App\Models\DiscountRule::where('owner_id', $ownerId)->count(),
            'corporate_rates' => \App\Models\CorporateRate::where('owner_id', $ownerId)->count(),
        ];

        // Real recent activity: the latest pricing logs, with the rule
        // types actually applied. Empty when nothing was ever priced.
        $recentActivity = \App\Models\PricingLog::where('owner_id', $ownerId)
            ->with('roomType:id,name')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($log) {
                $applied = collect($log->applied_rules ?? []);
                $first = $applied->first();
                return [
                    'type' => is_array($first) ? ($first['type'] ?? 'Pricing') : 'Pricing',
                    'name' => $log->roomType?->name ?? ('Room Type #' . $log->room_type_id),
                    'action' => 'Applied',
                    'date' => $log->created_at->format('M d, Y'),
                    'user' => auth()->user()->firstname . ' ' . auth()->user()->lastname,
                ];
            })
            ->all();

        // Get room types for the current owner
        $roomTypes = \App\Models\RoomType::currentOwner()->active()->get();

        return responseSuccess('success', ['Data fetched successfully'], ['widget' => $widget, 'recentActivity' => $recentActivity, 'roomTypes' => $roomTypes]);
    }

    public function pricingLogs()
    {
        
        
        // Get pricing logs for the current owner
        $logs = \App\Models\PricingLog::forOwner(auth()->guard('owner')->id())
            ->with(['booking', 'roomType'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        // Get room types for filtering
        $roomTypes = \App\Models\RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['logs' => $logs, 'roomTypes' => $roomTypes]);
    }

    public function documentation()
    {
        // The real owner guide lives in the web documentation page
        // (owner.documentation blade). The API returns its section index
        // so the endpoint is never an empty payload.
        $sections = [
            ['anchor' => 'intro', 'title' => 'Introduction', 'group' => 'Getting Started'],
            ['anchor' => 'dashboard', 'title' => 'Dashboard', 'group' => 'Getting Started'],
            ['anchor' => 'booking-management', 'title' => 'Booking Mgmt', 'group' => 'Front Office'],
            ['anchor' => 'room-management', 'title' => 'Room Mgmt', 'group' => 'Front Office'],
            ['anchor' => 'events-banquets', 'title' => 'Events & Banquets', 'group' => 'Operations'],
            ['anchor' => 'bar-operations', 'title' => 'Bar & Liquor', 'group' => 'Operations'],
            ['anchor' => 'restaurant-management', 'title' => 'Restaurant & POS', 'group' => 'Operations'],
            ['anchor' => 'master-bill', 'title' => 'Master Guest Ledger', 'group' => 'Operations'],
            ['anchor' => 'resort-management', 'title' => 'Resort Management', 'group' => 'Operations'],
            ['anchor' => 'day-shift', 'title' => 'Day Shift', 'group' => 'Operations'],
            ['anchor' => 'housekeeping', 'title' => 'Housekeeping', 'group' => 'Operations'],
            ['anchor' => 'maintenance', 'title' => 'Maintenance', 'group' => 'Operations'],
            ['anchor' => 'demand-pricing', 'title' => 'Demand Pricing', 'group' => 'Back Office'],
            ['anchor' => 'inventory', 'title' => 'Inventory', 'group' => 'Back Office'],
            ['anchor' => 'hrm-management', 'title' => 'HRM & Payroll', 'group' => 'Back Office'],
            ['anchor' => 'parking-management', 'title' => 'Parking', 'group' => 'Back Office'],
            ['anchor' => 'reports-analytics', 'title' => 'Reports', 'group' => 'Admin & Config'],
            ['anchor' => 'vendor-onboarding', 'title' => 'Business Modes & KYC', 'group' => 'Admin & Config'],
            ['anchor' => 'system-settings', 'title' => 'Settings', 'group' => 'Admin & Config'],
        ];

        return responseSuccess('success', ['Data fetched successfully'], [
            'title' => 'How to Use - Hotel Management Guide',
            'web_url' => route('owner.documentation'),
            'sections' => $sections,
        ]);
    }

    public function bookingReport(Request $request)
    {

        $diffInDays = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date));

        $groupBy = $diffInDays > 30 ? 'months' : 'days';
        $format = $diffInDays > 30 ? '%M-%Y'  : '%d-%M-%Y';

        if ($groupBy == 'days') {
            $dates = $this->getAllDates($request->start_date, $request->end_date);
        } else {
            $dates = $this->getAllMonths($request->start_date, $request->end_date);
        }
        $aggregate = (bool) $request->get('all_hotels');
        $bookings = ($aggregate ? BookedRoom::ownerOnly('booking') : BookedRoom::currentOwner('booking'))
            ->whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->whereIn('status', [Status::ROOM_ACTIVE, Status::ROOM_CHECKOUT])
            ->selectRaw("SUM( CASE WHEN status IN(1,9) THEN fare END) as amount")
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();

        $data = [];

        foreach ($dates as $date) {
            $data[] = [
                'created_on' => $date,
                'bookingAmounts' => getAmount($bookings->where('created_on', $date)->first()?->amount ?? 0)
            ];
        }

        $data = collect($data);
        $report['created_on']   = $data->pluck('created_on');
        $report['data']     = [
            [
                'name' => 'Booking Amount',
                'data' => $data->pluck('bookingAmounts')
            ]
        ];

        return response()->json($report);
    }

    public function paymentReport(Request $request)
    {
        $diffInDays = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date));

        $groupBy = $diffInDays > 30 ? 'months' : 'days';
        $format = $diffInDays > 30 ? '%M-%Y'  : '%d-%M-%Y';

        if ($groupBy == 'days') {
            $dates = $this->getAllDates($request->start_date, $request->end_date);
        } else {
            $dates = $this->getAllMonths($request->start_date, $request->end_date);
        }

        $aggregate = (bool) $request->get('all_hotels');
        $plusTransactions = PaymentLog::where('type', 'BOOKING_PAYMENT_RECEIVED')
            ->when($aggregate, function($q){ $q->ownerOnly(); }, function($q){ $q->currentOwner(); })
            ->whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();

        $minusTransactions = PaymentLog::where('type', 'BOOKING_PAYMENT_RETURNED')
            ->when($aggregate, function($q){ $q->ownerOnly(); }, function($q){ $q->currentOwner(); })
            ->whereDate('created_at', '>=', $request->start_date)
            ->whereDate('created_at', '<=', $request->end_date)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();


        $data = [];

        foreach ($dates as $date) {
            $data[] = [
                'created_on' => $date,
                'credits' => getAmount($plusTransactions->where('created_on', $date)->first()?->amount ?? 0),
                'debits' => getAmount($minusTransactions->where('created_on', $date)->first()?->amount ?? 0)
            ];
        }

        $data = collect($data);
        $report['created_on']   = $data->pluck('created_on');
        $report['data']     = [
            [
                'name' => 'Received Amount',
                'data' => $data->pluck('credits')
            ],
            [
                'name' => 'Returned Amount',
                'data' => $data->pluck('debits')
            ]
        ];

        return response()->json($report);
    }


    private function getAllDates($startDate, $endDate)
    {
        $dates = [];
        $currentDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);

        while ($currentDate <= $endDate) {
            $dates[] = $currentDate->format('d-F-Y');
            $currentDate->modify('+1 day');
        }

        return $dates;
    }

    private function  getAllMonths($startDate, $endDate)
    {
        if ($endDate > now()) {
            $endDate = now()->format('Y-m-d');
        }

        $startDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);

        $months = [];

        while ($startDate <= $endDate) {
            $months[] = $startDate->format('F-Y');
            $startDate->modify('+1 month');
        }

        return $months;
    }

    public function show2faForm()
    {
        $ga = new GoogleAuthenticator();
        $owner = auth()->user();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($owner->email . '@' . gs('site_name'), $secret);
        
        return responseSuccess('success', ['Data fetched successfully'], ['secret' => $secret, 'qrCodeUrl' => $qrCodeUrl]);
    }

    public function create2fa(Request $request)
    {
        $owner = auth()->user();
        $request->validate([
            'key' => 'required',
            'code' => 'required',
        ]);

        $response = verifyG2fa($owner, $request->code, $request->key);
        if ($response) {
            $owner->tsc = $request->key;
            $owner->ts = 1;
            $owner->save();
            return responseSuccess('success', ['Google authenticator activated successfully']);
        } else {
            return responseError('validation_error', ['Wrong verification code']);
        }
    }

    public function disable2fa(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $owner = auth()->user();
        $response = verifyG2fa($owner, $request->code);
        if ($response) {
            $owner->tsc = null;
            $owner->ts = 0;
            $owner->save();
            return responseSuccess('success', ['Two factor authenticator deactivated successfully']);
        } else {
            return responseError('validation_error', ['Wrong verification code']);
        }
        return responseSuccess('success', ['Action completed']);
    }

    public function profile()
    {
        
        $owner = auth()->user();
        return responseSuccess('success', ['Data fetched successfully'], ['owner' => $owner]);
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'firstname' => 'required|max:40',
            'lastname' => 'required|max:40',
            'image' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'business_modes' => 'required|array|min:1',
            'business_modes.*' => 'in:hotel,restaurant,bar,banquet',
        ], [
            'business_modes.required' => 'You must select at least one business mode to operate.'
        ]);
        $owner = auth()->user();

        if ($request->hasFile('image')) {
            try {
                $old = $owner->image ?: null;
                $owner->image = fileUploader($request->image, getFilePath('ownerProfile'), getFileSize('ownerProfile'), $old);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload your image']);
            }
        }

        $owner->firstname  = $request->firstname;
        $owner->lastname  = $request->lastname;
        $owner->business_modes = $request->business_modes;
        $owner->save();

        return responseSuccess('success', ['Profile and Business Modes updated successfully']);
    }


    public function password()
    {
        
        $owner = auth()->user();
        return responseSuccess('success', ['Data fetched successfully'], ['owner' => $owner]);
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = auth()->user();
        if (!Hash::check($request->old_password, $user->password)) {
            return responseError('validation_error', ['Password doesn\'t match!']);
        }
        $user->password = bcrypt($request->password);
        $user->save();
        return responseSuccess('success', ['Password changed successfully.']);
    }

    public function notifications()
    {
        // Group 6 (FA-027): the old query returned EVERY owner's
        // notifications. Scope to the signed-in owner.
        $notifications = OwnerNotification::where('owner_id', auth()->id())->orderBy('id', 'desc')->with('user')->paginate(getPaginate());

        return responseSuccess('success', ['Data fetched successfully'], ['notifications' => $notifications]);
    }

    public function notificationRead($id)
    {
        // Group 6 (same leak as FA-027/028): one owner could mark (and
        // follow the link of) another owner's notification.
        $notification = OwnerNotification::where('owner_id', auth()->id())->findOrFail($id);
        $notification->is_read = Status::YES;
        $notification->save();
        $url = $notification->click_url;
        if ($url == '#') {
            $url = url()->previous();
        }
        return redirect($url);
    }

    public function readAll()
    {
        // Group 6 (FA-028): the old query marked EVERY owner's
        // notifications read. Scope to the signed-in owner.
        OwnerNotification::where('owner_id', auth()->id())->where('is_read', Status::NO)->update([
            'is_read' => Status::YES
        ]);
        return responseSuccess('success', ['Notifications read successfully']);
    }

    public function downloadAttachment($fileHash)
    {
        try {
            $filePath = decrypt($fileHash);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            $notify[] = 'Ticket not found';
            return responseError('ticket_not_found', $notify)->setStatusCode(404);
        }
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $title = slug(gs('site_name')) . '- attachments.' . $extension;
        $mimetype = mime_content_type($filePath);
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function paymentHistory()
    {
        
        $deposits  = Deposit::where('status', '!=', Status::PAYMENT_INITIATE)->where('booking_id', 0)->where('owner_id', getOwnerParentId())->searchable(['trx'])->dateFilter()->with('gateway')->latest()->paginate(getPaginate());

        return responseSuccess('success', ['Data fetched successfully'], ['deposits' => $deposits]);
    }

    public function paymentPrint($id)
    {
        $deposit = Deposit::where('id', $id)->where('owner_id', getOwnerParentId())->firstOrFail();
        
        return responseSuccess('success', ['Data fetched successfully'], ['deposit' => $deposit]);
    }

    public function updateAutoPaymentStatus(Request $request)
    {
        $owner = auth()->user();
        $owner->auto_payment = $request->auto_payment ? 1 : 0;
        $owner->save();

        return responseSuccess('success', ['Auto payment status updated successfully']);
    }

    public function hideChangelogPopup(Request $request)
    {
        $owner = auth('owner')->user();
        $owner->update(['hide_changelog_popup' => true]);
        
        return response()->json(['success' => true, 'message' => 'Changelog popup will not be shown again']);
    }

    public function switchHotel($id)
    {
        $hotel = \App\Models\Hotel::where('id', $id)->where('owner_id', getOwnerParentId())->first();
        if (!$hotel) {
            return responseError('validation_error', ['Invalid hotel selection']);
        }
        $owner = auth('owner')->user();
        if ($owner && $owner->parent_id) {
            $allowed = $owner->allowed_hotel_ids ? json_decode($owner->allowed_hotel_ids, true) : [];
            if (is_array($allowed) && count($allowed) > 0 && !in_array((int) $hotel->id, array_map('intval', $allowed))) {
                return responseError('validation_error', ['You are not allowed to access this hotel']);
            }
        }
        session()->put('active_hotel_id', $hotel->id);
        session()->forget('hotelSetting');

        return responseSuccess('success', ['Switched to hotel: ' . $hotel->name]);
    }
}

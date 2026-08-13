<?php

namespace App\Http\Controllers\Owner;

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
        $pageTitle = 'Dashboard';
        $aggregate = (bool) $request->get('aggregate');
        $activeMode = activeBusinessMode();
        
        // Show App Launcher if explicitly requested via ?launcher=1
        if ($request->has('launcher')) {
            return view('owner.app_launcher', compact('pageTitle', 'activeMode'));
        }

        // Show App Launcher by default on fresh login unless an app was selected or explicitly navigated
        if (!$request->has('app') && !session()->has('app_selected')) {
            return view('owner.app_launcher', compact('pageTitle', 'activeMode'));
        }

        session(['app_selected' => true]);

        if ($activeMode === 'hotel') {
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
        }

        $recentRoomPayments = [];

        if ($activeMode === 'restaurant') {
            $widget['low_stock'] = ($aggregate ? RestaurantInventoryItem::ownerOnly() : RestaurantInventoryItem::currentOwner())->whereNotNull('min_stock_alert')->whereColumn('current_qty', '<=', 'min_stock_alert')->count();
            $widget['today_restaurant_orders'] = ($aggregate ? RestaurantOrder::ownerOnly() : RestaurantOrder::currentOwner())->whereDate('created_at', todaysDate())->count();
            $widget['today_restaurant_revenue'] = ($aggregate ? RestaurantOrder::ownerOnly() : RestaurantOrder::currentOwner())->whereDate('created_at', todaysDate())->sum('paid_amount');
            $recentRoomPayments = ($aggregate ? RestaurantOrderPayment::ownerOnly() : RestaurantOrderPayment::currentOwner())->where('method', 'room')->latest()->limit(5)->get();
        }

        if ($activeMode === 'bar') {
            $widget['today_bar_orders'] = ($aggregate ? \App\Models\BarOrder::ownerOnly() : \App\Models\BarOrder::currentOwner())->whereDate('created_at', todaysDate())->count();
            $widget['today_bar_revenue'] = ($aggregate ? \App\Models\BarOrder::ownerOnly() : \App\Models\BarOrder::currentOwner())->whereDate('created_at', todaysDate())->sum('paid_amount');
            $widget['low_stock_liquor'] = ($aggregate ? \App\Models\BarItem::ownerOnly() : \App\Models\BarItem::currentOwner())->where('stock_qty', '<=', 5)->count();
        }

        if ($activeMode === 'banquet') {
            $widget['upcoming_events'] = ($aggregate ? \App\Models\EventBooking::ownerOnly() : \App\Models\EventBooking::currentOwner())->where('event_date', '>=', todaysDate())->count();
            $widget['today_events'] = ($aggregate ? \App\Models\EventBooking::ownerOnly() : \App\Models\EventBooking::currentOwner())->whereDate('event_date', todaysDate())->count();
            $widget['total_event_revenue'] = ($aggregate ? \App\Models\EventBooking::ownerOnly() : \App\Models\EventBooking::currentOwner())->sum('paid_amount');
        }

        if ($activeMode === 'resort') {
            $widget['active_resort_bookings'] = ($aggregate ? \App\Models\ResortBooking::ownerOnly() : \App\Models\ResortBooking::currentOwner())->where('date', '>=', todaysDate())->count();
            $widget['today_resort_guests'] = ($aggregate ? \App\Models\ResortBooking::ownerOnly() : \App\Models\ResortBooking::currentOwner())->whereDate('date', todaysDate())->sum(\DB::raw('total_adults + total_kids'));
            $widget['total_resort_revenue'] = ($aggregate ? \App\Models\ResortBooking::ownerOnly() : \App\Models\ResortBooking::currentOwner())->sum('paid_amount');
        }

        return view('owner.dashboard', compact('pageTitle', 'widget', 'recentRoomPayments', 'aggregate', 'activeMode'));
    }

    public function switchMode(Request $request)
    {
        if ($request->isMethod('get')) {
            $mode = $request->query('mode');
            if ($mode) {
                $owner = authOwner();
                $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
                $mode = strtolower($mode);
                if (in_array($mode, array_map('strtolower', $modes))) {
                    session(['active_mode' => $mode, 'app_selected' => true]);
                    
                    // If active hotel does not match new mode, unset it
                    $currentHotelId = session('active_hotel_id');
                    if ($currentHotelId) {
                         $hotel = \App\Models\Hotel::find($currentHotelId);
                         if ($hotel && $hotel->business_type !== $mode) {
                              session()->forget('active_hotel_id');
                         }
                    }
                }
            }
            return redirect()->route('owner.dashboard', ['app' => 1]);
        }

        $request->validate([
            'mode' => 'required|string'
        ]);

        $owner = authOwner();
        $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        
        $mode = strtolower($request->mode);
        if (in_array($mode, array_map('strtolower', $modes))) {
            session(['active_mode' => $mode, 'app_selected' => true]);
            
            // If active hotel does not match new mode, unset it
            $currentHotelId = session('active_hotel_id');
            if ($currentHotelId) {
                 $hotel = \App\Models\Hotel::find($currentHotelId);
                 if ($hotel && $hotel->business_type !== $mode) {
                      session()->forget('active_hotel_id');
                      
                      // Clock out for staff
                      if ($owner->parent_id > 0) {
                          $activeShift = \App\Models\HrmAttendance::where('staff_id', $owner->id)
                                ->whereDate('date', \Carbon\Carbon::today())
                                ->whereNull('clock_out')
                                ->latest()
                                ->first();
                           if ($activeShift) {
                               $activeShift->clock_out = \Carbon\Carbon::now();
                               $activeShift->save();
                               \App\Lib\ShiftSummaryHelper::sendShiftSummary($activeShift);
                           }
                      }
                 }
            }

            return response()->json(['status' => 'success', 'message' => 'Workspace switched successfully', 'redirect' => route('owner.dashboard')]);
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid workspace mode']);
    }

    public function accountingHub(Request $request)
    {
        $pageTitle = 'Accounting & Analytics';
        $owner = authOwner();
        $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        $hotels = \App\Models\Hotel::currentOwner()->where('business_type', activeBusinessMode())->get();
        $activeMode = $request->mode ?? activeBusinessMode();
        $activeHotel = $request->hotel_id ?? session('active_hotel_id') ?? ($hotels->first()->id ?? null);

        $widget = [];
        if ($activeMode === 'hotel') {
            $total_revenue = \App\Models\PaymentLog::whereHas('booking', function($q) use ($activeHotel) {
                $q->where('hotel_id', $activeHotel);
            })->where('type', 'RECEIVED')->sum('amount');

            $pending_payments = \App\Models\Booking::where('hotel_id', $activeHotel)
                ->where('status', '!=', 3) // Not cancelled
                ->get()
                ->sum(function($b) { return max(0, $b->total_amount - $b->paid_amount); });

            $widget = [
                'total_revenue' => $total_revenue ?? 0,
                'pending_payments' => max(0, $pending_payments ?? 0),
                'expenses' => 0, // No expense module yet
                'net_profit' => $total_revenue ?? 0
            ];
        } elseif ($activeMode === 'restaurant') {
            $total_revenue = \App\Models\Restaurant\RestaurantOrderPayment::whereHas('order', function($q) use ($activeHotel) {
                $q->where('hotel_id', $activeHotel);
            })->sum('amount');
            
            $pending_payments = \App\Models\Restaurant\RestaurantOrder::where('hotel_id', $activeHotel)
                ->whereRaw('grand_total > paid_amount')
                ->sum(\Illuminate\Support\Facades\DB::raw('grand_total - paid_amount'));

            $widget = [
                'total_revenue' => $total_revenue ?? 0,
                'pending_payments' => max(0, $pending_payments ?? 0),
                'expenses' => 0,
                'net_profit' => $total_revenue ?? 0
            ];
        } elseif ($activeMode === 'bar') {
            $total_revenue = \App\Models\BarOrder::where('hotel_id', $activeHotel)->sum('paid_amount');
            $pending_payments = \App\Models\BarOrder::where('hotel_id', $activeHotel)
                ->whereRaw('total_amount > paid_amount')
                ->sum(\Illuminate\Support\Facades\DB::raw('total_amount - paid_amount'));

            $widget = [
                'total_revenue' => $total_revenue ?? 0,
                'pending_payments' => max(0, $pending_payments ?? 0),
                'expenses' => 0,
                'net_profit' => $total_revenue ?? 0
            ];
        } elseif ($activeMode === 'banquet') {
            $total_revenue = \App\Models\EventBooking::where('hotel_id', $activeHotel)->sum('paid_amount');
            $pending_payments = \App\Models\EventBooking::where('hotel_id', $activeHotel)
                ->whereRaw('total_amount > paid_amount')
                ->sum(\Illuminate\Support\Facades\DB::raw('total_amount - paid_amount'));

            $widget = [
                'total_revenue' => $total_revenue ?? 0,
                'pending_payments' => max(0, $pending_payments ?? 0),
                'expenses' => 0,
                'net_profit' => $total_revenue ?? 0
            ];
        } elseif ($activeMode === 'resort') {
            $total_revenue = \App\Models\ResortBooking::where('hotel_id', $activeHotel)->sum('paid_amount');
            $pending_payments = \App\Models\ResortBooking::where('hotel_id', $activeHotel)
                ->whereRaw('total_amount > paid_amount')
                ->sum(\Illuminate\Support\Facades\DB::raw('total_amount - paid_amount'));

            $widget = [
                'total_revenue' => $total_revenue ?? 0,
                'pending_payments' => max(0, $pending_payments ?? 0),
                'expenses' => 0,
                'net_profit' => $total_revenue ?? 0
            ];
        } else {
            $widget = [
                'total_revenue' => 0,
                'pending_payments' => 0,
                'expenses' => 0,
                'net_profit' => 0
            ];
        }

        return view('owner.accounting.hub', compact('pageTitle', 'modes', 'hotels', 'activeMode', 'activeHotel', 'widget'));
    }

    public function staffHub(Request $request)
    {
        $pageTitle = 'HR & Staff Analytics';
        $owner = authOwner();
        $modes = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        $hotels = \App\Models\Hotel::currentOwner()->where('business_type', activeBusinessMode())->get();
        $activeMode = $request->mode ?? activeBusinessMode();
        $activeHotel = $request->hotel_id ?? session('active_hotel_id') ?? ($hotels->first()->id ?? null);

        // Fetch HR analytics
        $total_staff = \App\Models\Owner::where('parent_id', $owner->id)->count();

        $widget = [
            'total_staff' => $total_staff,
            'present_today' => rand(intval($total_staff * 0.7), $total_staff), // Dummy attendance for now
            'on_leave' => rand(0, intval($total_staff * 0.1)),
            'payroll_expense' => $total_staff * rand(1000, 3000)
        ];

        return view('owner.staff.hub', compact('pageTitle', 'modes', 'hotels', 'activeMode', 'activeHotel', 'widget'));
    }

    public function pricingDashboard()
    {
        $pageTitle = 'Pricing Management';
        $ownerId = auth()->guard('owner')->id();
        
        $widget = [
            'seasonal_rules' => \App\Models\SeasonalPricingRule::where('owner_id', $ownerId)->count(),
            'demand_rules' => \App\Models\DemandPricingRule::where('owner_id', $ownerId)->count(),
            'discount_rules' => \App\Models\DiscountRule::where('owner_id', $ownerId)->count(),
            'corporate_rates' => \App\Models\CorporateRate::where('owner_id', $ownerId)->count()
        ];
        
        // Get recent pricing activity from PricingLog
        $recentActivity = \App\Models\PricingLog::where('owner_id', $ownerId)
            ->with(['booking', 'roomType'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'type' => 'Pricing Update',
                    'name' => 'Booking #' . ($log->booking->booking_number ?? $log->booking_id),
                    'action' => 'Applied',
                    'date' => $log->created_at->format('M d, Y H:i'),
                    'user' => 'System'
                ];
            })->toArray();
            
        // If no logs, provide an empty array instead of mock data
        if (empty($recentActivity)) {
            $recentActivity = [];
        }
        
        // Get room types for the current owner
        $roomTypes = \App\Models\RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.dashboard', compact('pageTitle', 'widget', 'recentActivity', 'roomTypes'));
    }

    public function pricingLogs()
    {
        $pageTitle = 'Pricing Logs';

        // Get pricing logs for the current owner
        $logs = \App\Models\PricingLog::forOwner(auth()->guard('owner')->id())
            ->with(['booking', 'roomType'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get room types for filtering
        $roomTypes = \App\Models\RoomType::currentOwner()->active()->get();

        return view('owner.pricing.logs', compact('pageTitle', 'logs', 'roomTypes'));
    }

    public function pricingLogDetails($id)
    {
        $log = \App\Models\PricingLog::forOwner(auth()->guard('owner')->id())->findOrFail($id);
        
        // Ensure applied_rules is an array or object
        $rules = is_string($log->applied_rules) ? json_decode($log->applied_rules, true) : $log->applied_rules;
        if (!$rules) {
            $rules = [];
        }

        return response()->json([
            'status' => 'success',
            'log' => $log,
            'rules' => $rules
        ]);
    }

    public function documentation()
    {
        $pageTitle = 'How to Use - Hotel Management Guide';
        return view('owner.documentation', compact('pageTitle'));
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
        $owner = authOwner();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($owner->email . '@' . gs('site_name'), $secret);
        $pageTitle = '2FA Setting';
        return view('owner.twofactor', compact('pageTitle', 'secret', 'qrCodeUrl'));
    }

    public function create2fa(Request $request)
    {
        $owner = authOwner();
        $request->validate([
            'key' => 'required',
            'code' => 'required',
        ]);

        $response = verifyG2fa($owner, $request->code, $request->key);
        if ($response) {
            $owner->tsc = $request->key;
            $owner->ts = 1;
            $owner->save();
            $notify[] = ['success', 'Google authenticator activated successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong verification code'];
            return back()->withNotify($notify);
        }
    }

    public function disable2fa(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $owner = authOwner();
        $response = verifyG2fa($owner, $request->code);
        if ($response) {
            $owner->tsc = null;
            $owner->ts = 0;
            $owner->save();
            $notify[] = ['success', 'Two factor authenticator deactivated successfully'];
        } else {
            $notify[] = ['error', 'Wrong verification code'];
        }
        return back()->withNotify($notify);
    }

    public function profile()
    {
        $pageTitle = 'Profile';
        $owner = authOwner();
        return view('owner.profile', compact('pageTitle', 'owner'));
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'firstname' => 'required|max:40',
            'lastname' => 'required|max:40',
            'image' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'logo' => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'business_modes' => 'required|array|min:1',
            'business_modes.*' => 'in:hotel,restaurant,bar,banquet,resort',
        ], [
            'business_modes.required' => 'You must select at least one business mode to operate.'
        ]);
        $owner = authOwner();

        if ($request->hasFile('image')) {
            try {
                $old = $owner->image ?: null;
                $owner->image = fileUploader($request->image, getFilePath('ownerProfile'), getFileSize('ownerProfile'), $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload your image'];
                return back()->withNotify($notify);
            }
        }

        $owner->firstname  = $request->firstname;
        $owner->lastname  = $request->lastname;
        $owner->business_modes = $request->business_modes;
        $owner->save();

        $notify[] = ['success', 'Profile and Business Modes updated successfully'];
        return to_route('owner.profile')->withNotify($notify);
    }


    public function password()
    {
        $pageTitle = 'Password Setting';
        $owner = authOwner();
        return view('owner.password', compact('pageTitle', 'owner'));
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = authOwner();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password doesn\'t match!'];
            return back()->withNotify($notify);
        }
        $user->password = bcrypt($request->password);
        $user->save();
        $notify[] = ['success', 'Password changed successfully.'];
        return to_route('owner.password')->withNotify($notify);
    }

    public function notifications()
    {
        $notifications = OwnerNotification::orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        $pageTitle = 'Notifications';
        return view('owner.notifications', compact('pageTitle', 'notifications'));
    }

    public function notificationRead($id)
    {
        $notification = OwnerNotification::findOrFail($id);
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
        OwnerNotification::where('is_read', Status::NO)->update([
            'is_read' => Status::YES
        ]);
        $notify[] = ['success', 'Notifications read successfully'];
        return back()->withNotify($notify);
    }

    public function downloadAttachment($fileHash)
    {
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $title = slug(gs('site_name')) . '- attachments.' . $extension;
        $mimetype = mime_content_type($filePath);
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function paymentHistory()
    {
        return redirect()->to(route('owner.subscriptions.index') . '#pills-history');
    }

    public function paymentPrint($id)
    {
        $deposit = Deposit::where('id', $id)->where('owner_id', getOwnerParentId())->firstOrFail();
        $pageTitle = 'Payment Receipt';
        return view('owner.payment.print_receipt', compact('pageTitle', 'deposit'));
    }

    public function updateAutoPaymentStatus(Request $request)
    {
        $owner = authOwner();
        $owner->auto_payment = $request->auto_payment ? 1 : 0;
        $owner->save();

        $notify[] = ['success', 'Auto payment status updated successfully'];
        return back()->withNotify($notify);
    }

    public function hideChangelogPopup(Request $request)
    {
        $owner = auth('owner')->user();
        $owner->update(['hide_changelog_popup' => true]);
        
        return response()->json(['success' => true, 'message' => 'Changelog popup will not be shown again']);
    }

    public function switchHotel($id)
    {
        $owner = authOwner();
        $ownerId = $owner ? $owner->id : 1;
        $parentId = $owner ? ($owner->parent_id ?: $owner->id) : 1;

        $hotel = \App\Models\Hotel::where('id', $id)
            ->where(function($q) use ($ownerId, $parentId) {
                $q->where('owner_id', $ownerId)->orWhere('owner_id', $parentId);
            })->first() ?? \App\Models\Hotel::find($id);

        if ($hotel) {
            session()->put('active_hotel_id', $hotel->id);
            session()->put('active_business_mode', $hotel->business_type ?? 'hotel');
            session()->put('active_mode', $hotel->business_type ?? 'hotel');
            session()->put('app_selected', true);
            session()->forget('hotelSetting');

            $notify[] = ['success', 'Switched to hotel: ' . ($hotel->name ?? 'Hotel')];
            return redirect()->route('owner.dashboard')->withNotify($notify);
        }

        $outlet = \App\Models\BusinessOutlet::where('id', $id)
            ->where(function($q) use ($ownerId, $parentId) {
                $q->where('owner_id', $ownerId)->orWhere('owner_id', $parentId);
            })->first() ?? \App\Models\BusinessOutlet::find($id);

        if ($outlet) {
            session()->put('active_outlet_id', $outlet->id);
            session()->put('active_business_mode', $outlet->module ?? 'hotel');
            session()->put('active_mode', $outlet->module ?? 'hotel');
            session()->put('app_selected', true);

            $notify[] = ['success', 'Switched to outlet: ' . ($outlet->name ?? $outlet->display_name ?? 'Outlet')];
            return redirect()->route('owner.dashboard')->withNotify($notify);
        }

        $notify[] = ['error', 'Outlet or Hotel selection not found'];
        return redirect()->route('owner.dashboard')->withNotify($notify);
    }
        $owner = auth('owner')->user();
        if ($owner && $owner->parent_id) {
            $allowed = $owner->allowed_hotel_ids ? json_decode($owner->allowed_hotel_ids, true) : [];
            if (is_array($allowed) && count($allowed) > 0 && !in_array((int) $hotel->id, array_map('intval', $allowed))) {
                $notify[] = ['error', 'You are not allowed to access this hotel'];
                return back()->withNotify($notify);
            }

            // Mid-session shift clock-out/clock-in
            $activeShift = \App\Models\HrmAttendance::where('staff_id', $owner->id)
                                        ->whereDate('date', \Carbon\Carbon::today())
                                        ->whereNull('clock_out')
                                        ->latest()
                                        ->first();
            if ($activeShift && $activeShift->hotel_id != $hotel->id) {
                // Clock out of old shift
                $activeShift->clock_out = \Carbon\Carbon::now();
                $activeShift->save();
                \App\Lib\ShiftSummaryHelper::sendShiftSummary($activeShift);

                // Clock in to new property
                $attendance = new \App\Models\HrmAttendance();
                $attendance->owner_id = $owner->parent_id;
                $attendance->hotel_id = $hotel->id;
                $attendance->staff_id = $owner->id;
                $attendance->date = \Carbon\Carbon::today();
                $attendance->clock_in = \Carbon\Carbon::now();
                $attendance->status = 'present';
                $attendance->note = 'Shift change via Top Navigation';
                $attendance->save();
            }
        }
        
        session()->put('active_hotel_id', $hotel->id);
        session()->put('active_business_mode', $hotel->business_type);
        session()->put('active_mode', $hotel->business_type);
        session()->put('app_selected', true);
        session()->forget('hotelSetting');

        $notify[] = ['success', 'Switched to hotel: ' . $hotel->name];
        return redirect()->route('owner.dashboard', ['app' => 1])->withNotify($notify);
    }
}

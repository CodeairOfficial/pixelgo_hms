<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\City;
use App\Models\Deposit;
use App\Models\Owner;
use App\Models\SupportRequest;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{

    public function dashboard()
    {
        

        $widget['total_users']              = User::count();
        $widget['total_owners']             = Owner::count();
        $widget['payment_pending']          = Deposit::pending()->count();
        $widget['pending_tickets']          = SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count();


        $topHotels = Owner::active()->withCount(['bookings as total_booking' => function ($booking) {
            $booking->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
        }])->having('total_booking', '>', 0)->orderBy('total_booking', 'DESC')->with('hotelSetting:owner_id,city_id,name',  'hotelSetting.city.country')->take(10)->get();

        $mostBookedCities = City::select('cities.id', 'cities.name','cities.image' ,'countries.name as country')->join('hotel_settings', 'cities.id', '=', 'hotel_settings.city_id')
            ->join('countries', 'cities.country_id', '=', 'countries.id')
            ->join('owners', 'hotel_settings.owner_id', '=', 'owners.id')
            ->leftJoin('bookings', function ($join) {
                $join->on('owners.id', '=', 'bookings.owner_id')
                    ->whereIn('bookings.status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT]);
            })
            ->selectRaw("COUNT(bookings.id) as total_booking")
            ->selectRaw("COUNT(DISTINCT hotel_settings.id) as total_hotel")
            ->groupBy('cities.id')
            ->having('total_booking', '>', 0)
            ->orderBy('total_booking', 'DESC')
            ->take(10)
            ->get();

        return responseSuccess('success', ['Data fetched successfully'], ['widget' => $widget, 'topHotels' => $topHotels, 'mostBookedCities' => $mostBookedCities]);
    }




    /**
     * Chart date range shared by the deposit/withdraw and transaction
     * charts. The admin dashboard always sends start/end, but a bare
     * call must not 500: missing dates default to the dashboard's own
     * range (last 15 days: today-14d .. today, dashboard.blade.php).
     * Invalid or reversed dates are a 422, not a 500. Returns
     * [$startDate, $endDate] (Y-m-d) or a 422 JsonResponse.
     */
    private function chartDateRange(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'remark' => 'validation_error',
                'status' => 'error',
                'message' => ['error' => $validator->errors()->all()],
            ], 422);
        }

        $startDate = $request->start_date ?: now()->subDays(14)->toDateString();
        $endDate = $request->end_date ?: now()->toDateString();

        if ($endDate < $startDate) {
            return response()->json([
                'remark' => 'validation_error',
                'status' => 'error',
                'message' => ['error' => ['end_date must be on or after start_date.']],
            ], 422);
        }

        return [$startDate, $endDate];
    }

    public function depositAndWithdrawReport(Request $request) {

        $range = $this->chartDateRange($request);
        if ($range instanceof \Illuminate\Http\JsonResponse) {
            return $range;
        }
        [$startDate, $endDate] = $range;

        $diffInDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));

        $groupBy = $diffInDays > 30 ? 'months' : 'days';
        $format = $diffInDays > 30 ? '%M-%Y'  : '%d-%M-%Y';

        if ($groupBy == 'days') {
            $dates = $this->getAllDates($startDate, $endDate);
        } else {
            $dates = $this->getAllMonths($startDate, $endDate);
        }

        $deposits = Deposit::successful()
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('pay_for_month', '>', 0)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();


        $withdrawals = Withdrawal::approved()
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();

        $data = [];

        foreach ($dates as $date) {
            $data[] = [
                'created_on' => $date,
                'deposits' => getAmount($deposits->where('created_on', $date)->first()?->amount ?? 0),
                'withdrawals' => getAmount($withdrawals->where('created_on', $date)->first()?->amount ?? 0)
            ];
        }

        $data = collect($data);

        // Monthly Deposit & Withdraw Report Graph
        $report['created_on']   = $data->pluck('created_on');
        $report['data']     = [
            [
                'name' => 'Bill Payment',
                'data' => $data->pluck('deposits')
            ],
            [
                'name' => 'Withdrawn',
                'data' => $data->pluck('withdrawals')
            ]
        ];

        return response()->json($report);
    }

    public function transactionReport(Request $request) {

        $range = $this->chartDateRange($request);
        if ($range instanceof \Illuminate\Http\JsonResponse) {
            return $range;
        }
        [$startDate, $endDate] = $range;

        $diffInDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate));

        $groupBy = $diffInDays > 30 ? 'months' : 'days';
        $format = $diffInDays > 30 ? '%M-%Y'  : '%d-%M-%Y';

        if ($groupBy == 'days') {
            $dates = $this->getAllDates($startDate, $endDate);
        } else {
            $dates = $this->getAllMonths($startDate, $endDate);
        }

        $plusTransactions   = Transaction::where('trx_type','+')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->selectRaw('SUM(amount) AS amount')
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as created_on")
            ->latest()
            ->groupBy('created_on')
            ->get();

        $minusTransactions  = Transaction::where('trx_type','-')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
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

        // Monthly Deposit & Withdraw Report Graph
        $report['created_on']   = $data->pluck('created_on');
        $report['data']     = [
            [
                'name' => 'Plus Transactions',
                'data' => $data->pluck('credits')
            ],
            [
                'name' => 'Minus Transactions',
                'data' => $data->pluck('debits')
            ]
        ];

        return response()->json($report);
    }


    private function getAllDates($startDate, $endDate) {
        $dates = [];
        $currentDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);

        while ($currentDate <= $endDate) {
            $dates[] = $currentDate->format('d-F-Y');
            $currentDate->modify('+1 day');
        }

        return $dates;
    }

    private function  getAllMonths($startDate, $endDate) {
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


    public function profile()
    {
        
        $admin = auth('admin')->user();
        return responseSuccess('success', ['Data fetched successfully'], ['admin' => $admin]);
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'image' => ['nullable','image',new FileTypeValidate(['jpg','jpeg','png'])]
        ]);
        $user = auth('admin')->user();

        if ($request->hasFile('image')) {
            try {
                $old = $user->image;
                $user->image = fileUploader($request->image, getFilePath('adminProfile'), getFileSize('adminProfile'), $old);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload your image']);
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();
        return responseSuccess('success', ['Profile updated successfully']);
    }

    public function password()
    {
        
        $admin = auth('admin')->user();
        return responseSuccess('success', ['Data fetched successfully'], ['admin' => $admin]);
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = auth('admin')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            return responseError('validation_error', ['Password doesn\'t match!!']);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        return responseSuccess('success', ['Password changed successfully.']);
    }

    public function notifications(){
        $notifications = AdminNotification::orderBy('id','desc')->with('user')->paginate(getPaginate());
        $hasUnread = AdminNotification::where('is_read',Status::NO)->exists();
        $hasNotification = AdminNotification::exists();
        
        return responseSuccess('success', ['Data fetched successfully'], ['notifications' => $notifications, 'hasUnread' => $hasUnread, 'hasNotification' => $hasNotification]);
    }


    public function notificationRead($id){
        $notification = AdminNotification::findOrFail($id);
        $notification->is_read = Status::YES;
        $notification->save();
        $url = $notification->click_url;
        if ($url == '#') {
            $url = url()->previous();
        }
        return responseSuccess('success', ['Action completed']);
    }

    public function requestReport()
    {
        $reports = SupportRequest::latest()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['reports' => $reports]);
    }

    public function reportSubmit(Request $request)
    {
        $request->validate([
            'type'=>'required|in:bug,feature',
            'message'=>'required',
        ]);

        $report = SupportRequest::create([
            'type' => $request->type,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        try {
            Mail::raw(
                "New support request ({$report->type}):\n\n{$report->message}",
                function ($message) {
                    $message->to(config('mail.support_address'))->subject('PixelGo support request');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Support request email failed', ['id' => $report->id, 'error' => $e->getMessage()]);
        }

        return responseSuccess('success', ['Report submitted successfully']);
    }

    public function readAllNotification(){
        AdminNotification::where('is_read',Status::NO)->update([
            'is_read'=>Status::YES
        ]);
        return responseSuccess('success', ['Notifications read successfully']);
    }

    public function deleteAllNotification(){
        AdminNotification::truncate();
        return responseSuccess('success', ['Notifications deleted successfully']);
    }

    public function deleteSingleNotification($id){
        AdminNotification::where('id',$id)->delete();
        return responseSuccess('success', ['Notification deleted successfully']);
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
        $title = slug(gs('site_name')).'- attachments.'.$extension;
        try {
            $mimetype = mime_content_type($filePath);
        } catch (\Exception $e) {
            return responseError('validation_error', ['File does not exists']);
        }
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function hideCronPopup(Request $request)
    {
        try {
            $admin = auth('admin')->user();
            
            if (!$admin) {
                return response()->json(['success' => false, 'message' => 'Admin not authenticated'], 401);
            }
            
            // Check if the column exists before trying to update
            if (!\Schema::hasColumn('admins', 'hide_cron_popup')) {
                \Log::error('hide_cron_popup column does not exist in admins table');
                return response()->json(['success' => false, 'message' => 'Database column missing. Please run migrations.'], 500);
            }
            
            $admin->update(['hide_cron_popup' => true]);
            
            return response()->json(['success' => true, 'message' => 'Cron popup will not be shown again']);
        } catch (\Exception $e) {
            \Log::error('Error hiding cron popup: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
    }

    public function hideChangelogPopup(Request $request)
    {
        $admin = auth('admin')->user();
        $admin->update(['hide_changelog_popup' => true]);
        
        return response()->json(['success' => true, 'message' => 'Changelog popup will not be shown again']);
    }


}

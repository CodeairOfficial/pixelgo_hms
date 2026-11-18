<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\PaymentLog;
use App\Models\User;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Rules\FileTypeValidate;

class ManageUsersController extends Controller
{

    public function loginAsGuest($id)
    {
        $user = User::findOrFail($id);
        $guest = Guest::where('email', $user->email)->first();
        if (!$guest) {
            $guest = new Guest();
            $guest->name = $user->fullname;
            $guest->username = $user->username;
            $guest->email = $user->email;
            $guest->mobile = $user->mobile;
            $guest->address = $user->address->address ?? '';
            $guest->status = 1;
            $guest->save();
        }
        Auth::guard('guest')->login($guest);
        return redirect()->route('guest.preview');
    }

    public function allUsers()
    {
        
        $users = $this->userData();
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }

    public function activeUsers()
    {
        
        $users = $this->userData('active');
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }

    public function bannedUsers()
    {
        
        $users = $this->userData('banned');
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }

    public function emailUnverifiedUsers()
    {
        
        $users = $this->userData('emailUnverified');
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }

    public function emailVerifiedUsers()
    {
        
        $users = $this->userData('emailVerified');
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }


    public function mobileUnverifiedUsers()
    {
        
        $users = $this->userData('mobileUnverified');
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }


    public function mobileVerifiedUsers()
    {
        
        $users = $this->userData('mobileVerified');
        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }

    public function deletedUsers()
    {
        
        $users = User::onlyTrashed()->searchable(['username', 'email'])->orderBy('id', 'desc')->paginate(getPaginate());

        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->tokens()->delete();
        $user->delete();

        return responseSuccess('success', ['Account deleted successfully']);
    }

    public function restoreDeletedUser($id)
    {
        User::onlyTrashed()->where('id', $id)->restore();
        return responseSuccess('success', ['Account restored successfully']);
    }


    protected function userData($scope = null)
    {
        if ($scope) {
            $users = User::$scope();
        } else {
            $users = User::query();
        }
        return $users->searchable(['username', 'email'])->orderBy('id', 'desc')->paginate(getPaginate());
    }


    public function detail($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        

        $widget['total_bookings']    = Booking::where('user_id', $id)->count();
        $widget['running_bookings']  = Booking::active()->where('user_id', $id)->count();
        $widget['booking_requests']  = BookingRequest::initial()->where('user_id', $id)->count();

        $widget['total_payment']     = PaymentLog::where('type', 'BOOKING_PAYMENT_RECEIVED')->whereHas('booking', function ($booking) use ($id) {
            $booking->where('user_id', $id);
        })->sum('amount');

        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        return responseSuccess('success', ['Data fetched successfully'], ['user' => $user, 'widget' => $widget, 'countries' => $countries]);
    }


    public function update(Request $request, $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $countryData = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryArray   = (array)$countryData;
        $countries      = implode(',', array_keys($countryArray));

        $countryCode    = $request->country;
        $country        = $countryData->$countryCode->country;
        $dialCode       = $countryData->$countryCode->dial_code;

        $request->validate([
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
            'email' => 'required|email|string|max:40|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:40',
            'country' => 'required|in:' . $countries,
        ]);

        $exists = User::where('mobile', $request->mobile)->where('dial_code', $dialCode)->where('id', '!=', $user->id)->exists();
        if ($exists) {
            return responseError('validation_error', ['The mobile number already exists.']);
        }

        $user->mobile = $request->mobile;
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->email = $request->email;

        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->zip = $request->zip;
        $user->country_name = @$country;
        $user->dial_code = $dialCode;
        $user->country_code = $countryCode;

        $user->ev = $request->ev ? Status::VERIFIED : Status::UNVERIFIED;
        $user->sv = $request->sv ? Status::VERIFIED : Status::UNVERIFIED;
        $user->save();

        return responseSuccess('success', ['User details updated successfully']);
    }

    public function status(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->status == Status::USER_ACTIVE) {
            $request->validate([
                'reason' => 'required|string|max:255'
            ]);
            $user->status = Status::USER_BAN;
            $user->ban_reason = $request->reason;
            return responseSuccess('success', ['User banned successfully']);
        } else {
            $user->status = Status::USER_ACTIVE;
            $user->ban_reason = null;
            return responseSuccess('success', ['User unbanned successfully']);
        }
        $user->save();
        return responseSuccess('success', ['Action completed']);
    }


    public function showNotificationSingleForm($id)
    {
        $user = User::findOrFail($id);
        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return responseSuccess('success', ['Action completed']);
        }
        
        return responseSuccess('success', ['Data fetched successfully'], ['user' => $user]);
    }

    public function sendNotificationSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required',
            'via'     => 'required|in:email,sms,push',
            'subject' => 'required_if:via,email,push',
            'image'   => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return responseSuccess('success', ['Action completed']);
        }

        $imageUrl = null;
        if ($request->via == 'push' && $request->hasFile('image')) {
            $imageUrl = fileUploader($request->image, getFilePath('push'));
        }

        $template = NotificationTemplate::where('act', 'DEFAULT')->where($request->via . '_status', Status::ENABLE)->exists();
        if (!$template) {
            $notify[] = ['warning', 'Default notification template is not enabled'];
            return responseSuccess('success', ['Action completed']);
        }

        $user = User::findOrFail($id);
        notify($user, 'DEFAULT', [
            'subject' => $request->subject,
            'message' => $request->message,
        ], [$request->via], pushImage: $imageUrl);
        return responseSuccess('success', ['Notification sent successfully']);
    }

    public function showNotificationAllForm()
    {
        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return responseSuccess('success', ['Action completed']);
        }

        $notifyToUser = User::notifyToUser();
        $users        = User::active()->count();
        

        if (session()->has('SEND_NOTIFICATION') && !request()->email_sent) {
            session()->forget('SEND_NOTIFICATION');
        }

        return responseSuccess('success', ['Data fetched successfully'], ['users' => $users, 'notifyToUser' => $notifyToUser]);
    }

    public function sendNotificationAll(Request $request)
    {
        $request->validate([
            'via'                          => 'required|in:email,sms,push',
            'message'                      => 'required',
            'subject'                      => 'required_if:via,email,push',
            'start'                        => 'required|integer|gte:1',
            'batch'                        => 'required|integer|gte:1',
            'being_sent_to'                => 'required',
            'cooling_time'                 => 'required|integer|gte:1',
            'number_of_top_deposited_user' => 'required_if:being_sent_to,topDepositedUsers|integer|gte:0',
            'number_of_days'               => 'required_if:being_sent_to,notLoginUsers|integer|gte:0',
            'image'                        => ["nullable", 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ], [
            'number_of_days.required_if'               => "Number of days field is required",
            'number_of_top_deposited_user.required_if' => "Number of top deposited user field is required",
        ]);

        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return responseSuccess('success', ['Action completed']);
        }


        $template = NotificationTemplate::where('act', 'DEFAULT')->where($request->via . '_status', Status::ENABLE)->exists();
        if (!$template) {
            $notify[] = ['warning', 'Default notification template is not enabled'];
            return responseSuccess('success', ['Action completed']);
        }

        if ($request->being_sent_to == 'selectedUsers') {
            if (session()->has("SEND_NOTIFICATION")) {
                $request->merge(['user' => session()->get('SEND_NOTIFICATION')['user']]);
            } else {
                if (!$request->user || !is_array($request->user) || empty($request->user)) {
                    return responseError('validation_error', ["Ensure that the user field is populated when sending an email to the designated user group"]);
                }
            }
        }

        $scope          = $request->being_sent_to;
        $userQuery      = User::oldest()->active()->$scope();

        if (session()->has("SEND_NOTIFICATION")) {
            $totalUserCount = session('SEND_NOTIFICATION')['total_user'];
        } else {
            $totalUserCount = (clone $userQuery)->count() - ($request->start - 1);
        }


        if ($totalUserCount <= 0) {
            return responseError('validation_error', ["Notification recipients were not found among the selected user base."]);
        }


        $imageUrl = null;

        if ($request->via == 'push' && $request->hasFile('image')) {
            if (session()->has("SEND_NOTIFICATION")) {
                $request->merge(['image' => session()->get('SEND_NOTIFICATION')['image']]);
            }
            if ($request->hasFile("image")) {
                $imageUrl = fileUploader($request->image, getFilePath('push'));
            }
        }

        $users = (clone $userQuery)->skip($request->start - 1)->limit($request->batch)->get();

        foreach ($users as $user) {
            notify($user, 'DEFAULT', [
                'subject' => $request->subject,
                'message' => $request->message,
            ], [$request->via], pushImage: $imageUrl);
        }

        return $this->sessionForNotification($totalUserCount, $request);
    }


    private function sessionForNotification($totalUserCount, $request)
    {
        if (session()->has('SEND_NOTIFICATION')) {
            $sessionData                = session("SEND_NOTIFICATION");
            $sessionData['total_sent'] += $sessionData['batch'];
        } else {
            $sessionData               = $request->except('_token');
            $sessionData['total_sent'] = $request->batch;
            $sessionData['total_user'] = $totalUserCount;
        }

        $sessionData['start'] = $sessionData['total_sent'] + 1;

        if ($sessionData['total_sent'] >= $totalUserCount) {
            session()->forget("SEND_NOTIFICATION");
            $message = ucfirst($request->via) . " notifications were sent successfully";
            $url     = route("admin.users.notification.all");
        } else {
            session()->put('SEND_NOTIFICATION', $sessionData);
            $message = $sessionData['total_sent'] . " " . $sessionData['via'] . "  notifications were sent successfully";
            $url     = route("admin.users.notification.all") . "?email_sent=yes";
        }
        return responseSuccess('success', [$message]);
    }

    public function countBySegment($methodName)
    {
        // Segments the admin notification UI can request (User::notifyToUser keys).
        // kycUnverified/kycVerified/kycPending are excluded: no working scope
        // exists for them (kycVerified references undefined Status::KYC_VERIFIED;
        // the other two have no scope at all).
        $allowedSegments = ['allUsers', 'selectedUsers', 'withBalance', 'emptyBalanceUsers', 'twoFaDisableUsers', 'twoFaEnableUsers', 'hasDepositedUsers', 'notDepositedUsers', 'pendingDepositedUsers', 'rejectedDepositedUsers', 'topDepositedUsers', 'hasWithdrawUsers', 'pendingWithdrawUsers', 'rejectedWithdrawUsers', 'pendingTicketUser', 'answerTicketUser', 'closedTicketUser', 'notLoginUsers'];
        if (!in_array($methodName, $allowedSegments, true)) {
            abort(404);
        }

        return User::active()->$methodName()->count();
    }

    public function list()
    {
        $query = User::active();

        if (request()->search) {
            $query->where(function ($q) {
                $q->where('email', 'like', '%' . request()->search . '%')->orWhere('username', 'like', '%' . request()->search . '%');
            });
        }
        $users = $query->orderBy('id', 'desc')->paginate(getPaginate());
        return response()->json([
            'success' => true,
            'users'   => $users,
            'more'    => $users->hasMorePages()
        ]);
    }

    public function notificationLog($id)
    {
        $user = User::findOrFail($id);
        
        $logs = NotificationLog::where('user_id', $id)->with('user')->orderBy('id', 'desc')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['logs' => $logs, 'user' => $user]);
    }
}

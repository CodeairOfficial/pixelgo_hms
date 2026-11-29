<?php

namespace App\Http\Controllers\Api\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\City;
use App\Models\Country;
use App\Models\CoverPhoto;
use App\Models\HotelSetting;
use App\Models\Location;
use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\Owner;
use App\Models\RoomType;
use App\Models\Transaction;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ManageOwnersController extends Controller
{
    public function allOwners()
    {
        
        $owners = $this->ownersData();
        return responseSuccess('success', ['Data fetched successfully'], ['owners' => $owners]);
    }

    public function activeOwners()
    {
        
        $owners = $this->ownersData('active');
        return responseSuccess('success', ['Data fetched successfully'], ['owners' => $owners]);
    }

    public function bannedOwners()
    {
        
        $owners = $this->ownersData('banned');
        return responseSuccess('success', ['Data fetched successfully'], ['owners' => $owners]);
    }

    public function delete($id)
    {
        $owner = Owner::findOrFail($id);

        $owner->hotelSetting()->delete();
        $owner->roomTypes()->delete();
        $owner->bookings()->delete();
        $owner->reviews()->delete();
        $owner->coverPhotos()->delete();
        $owner->delete();

        return responseSuccess('success', ['Hotel deleted successfully']);
    }

    public function detail($id)
    {
        $owner     = Owner::owner()->whereNotIn('status', [2, 5])->with('hotelSetting', 'hotelSetting.country', 'hotelSetting.city', 'hotelSetting.location')->findOrFail($id);
        

        $widget['total_room_type'] = RoomType::where('owner_id', $owner->id)->count();
        $widget['total_booking']   = Booking::active()->where('owner_id', $owner->id)->count();
        $widget['total_staff']     = Owner::where('parent_id', $owner->id)->count();
        $totalTransaction = Transaction::where('owner_id', $owner->id)->count();

        $countries = Country::active()->orderBy('name')->get();
        return responseSuccess('success', ['Data fetched successfully'], ['owner' => $owner, 'widget' => $widget, 'countries' => $countries]);
    }

    public function update(Request $request, $id)
    {
        $owner          = Owner::owner()->findOrFail($id);

        $request->validate([
            'firstname' => 'required',
            'lastname'  => 'required',
            'email'     => 'required|email|unique:owners,email,' . $owner->id,
            'country'   => 'required|exists:countries,code'
        ]);

        $country  = Country::where('code', $request->country)->first();

        $owner->dial_code    = $country->dial_code;
        $owner->mobile        = $country->dial_code . $request->mobile;
        $owner->country_code  = $country->code;
        $owner->firstname     = $request->firstname;
        $owner->lastname      = $request->lastname;
        $owner->email         = $request->email;
        $owner->address      = [
            'address'       => $request->address,
            'city'          => $request->city,
            'state'         => $request->state,
            'zip'           => $request->zip,
            'country'       => @$country,
        ];

        $owner->ts = $request->ts ? Status::ENABLE : Status::DISABLE;
        $owner->save();

        return responseSuccess('success', ['Vendor detail updated successfully']);
    }

    public function hotelSetting($id)
    {
        $owner     = Owner::owner()->with('hotelSetting')->findOrFail($id);
        
        $setting   = $owner->hotelSetting;

        $countries = Country::active()->orderBy('name')->with('cities.locations')->whereHas('cities', function ($city) {
            $city->whereHas('locations');
        })->get();

        $coverPhotos = CoverPhoto::where('owner_id', $owner->id)->get();

        $images      = [];
        foreach ($coverPhotos as $key => $image) {
            $img['id']  = $image->id;
            $img['src'] = getImage(getFilePath('coverPhoto') . '/' . $image->cover_photo);
            $images[]   = $img;
        }

        return responseSuccess('success', ['Data fetched successfully'], ['setting' => $setting, 'countries' => $countries, 'images' => $images]);
    }

    public function updateHotelSetting(Request $request, $id)
    {
        $this->hotelSettingValidation($request, $id);
        $hotelSetting = HotelSetting::findOrFail($id);

        $hotelSetting->name                             = $request->name;
        $hotelSetting->star_rating                      = $request->star_rating;
        $hotelSetting->hotel_address                    = $request->hotel_address;
        $hotelSetting->latitude                         = $request->latitude;
        $hotelSetting->longitude                        = $request->longitude;
        $hotelSetting->country_id                       = $request->country_id;
        $hotelSetting->city_id                          = $request->city_id;
        $hotelSetting->location_id                      = $request->location_id;
        $hotelSetting->tax_name                         = $request->tax_name;
        $hotelSetting->gstin                            = $request->gstin;
        $hotelSetting->tax_percentage                   = $request->tax_percentage;
        $hotelSetting->checkin_time                     = $request->checkin_time;
        $hotelSetting->checkout_time                    = $request->checkout_time;
        $hotelSetting->upcoming_checkin_days            = $request->upcoming_checkin_days;
        $hotelSetting->upcoming_checkout_days           = $request->upcoming_checkout_days;
        $hotelSetting->confirmation_amount_percentage   = $request->confirmation_amount_percentage;
        $hotelSetting->description                      = $request->description;
        $hotelSetting->cancellation_policy              = $request->cancellation_policy;

        if ($request->hasFile('image')) {
            try {
                $hotelSetting->image = fileUploader($request->image, getFilePath('hotelImage'), null, @$hotelSetting->image);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload the logo']);
            }
        }

        $this->uploadCoverPhoto($request, $hotelSetting->owner_id);
        $hotelSetting->save();

        return responseSuccess('success', ['Hotel setting updated successfully']);
    }



    private function uploadCoverPhoto($request, $ownerId)
    {
        $path = getFilePath('coverPhoto');
        $owner = Owner::where('id', $ownerId)->with('coverPhotos')->first();
        $previousImages = $owner->coverPhotos->pluck('id')->toArray();
        $imageToRemove  = array_values(array_diff($previousImages, $request->old ?? []));

        // remove previous file
        foreach ($imageToRemove as $item) {
            $coverPhoto   = CoverPhoto::where('owner_id', $owner->id)->find($item);
            @unlink($path . '/' . $coverPhoto->cover_photo);
            $coverPhoto->delete();
        }

        // upload updated file
        if ($request->hasFile('cover_photos')) {
            $size = getFileSize('coverPhoto');
            $coverPhotos = [];

            foreach ($request->file('cover_photos') as $file) {
                try {
                    $coverPhoto              = new CoverPhoto();
                    $coverPhoto->cover_photo = fileUploader($file, $path, $size);
                    $coverPhotos[]           = $coverPhoto;
                } catch (\Exception $e) {
                    throw ValidationException::withMessages(['error' =>  'Couldn\'t upload the cover photo']);
                }
            }

            $owner->coverPhotos()->saveMany($coverPhotos);
        }
    }

    private function hotelSettingValidation($request, $id)
    {
        $countryIds  = Country::active()->pluck('id')->toArray();
        $cityIds     = City::where('country_id', $request->country_id)->pluck('id')->toArray();
        $locationIds = Location::where('city_id', $request->city_id)->pluck('id')->toArray();

        $request->validate([
            'name'                      => 'required|max:255|unique:hotel_settings,name,' . $id,
            'star_rating'               => 'required|integer|min:1|max:' . gs('max_star_rating'),
            'hotel_address'             => 'required|string',
            'latitude'                  => 'required|numeric|between:-90,90',
            'longitude'                 => 'required|numeric|between:-180,180',
            'country_id'                => 'required|integer|in:' . implode(',', $countryIds),
            'city_id'                   => 'required|in:' . implode(',', $cityIds),
            'location_id'               => 'required|in:' . implode(',', $locationIds),
            'tax_name'                  => 'required',
            'gstin'                     => 'nullable|string|max:15',
            'tax_percentage'            => 'required|numeric|gte:0',
            'checkin_time'              => 'required|date_format:H:i',
            'checkout_time'             => 'required|date_format:H:i',
            'upcoming_checkin_days'     => 'required|numeric|min:1',
            'upcoming_checkout_days'    => 'required|numeric|min:1',
            'description'               => 'required|string',
            'image'                      => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'cover_photos'              => 'nullable|array',
            'cover_photos.*'            => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'cancellation_policy'       => 'required'
        ]);
    }

    public function addSubBalance(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'act' => 'required|in:add,sub',
            'remark' => 'required|string|max:255',
        ]);

        $owner = Owner::owner()->findOrFail($id);
        $amount = $request->amount;
        $trx = getTrx();

        $transaction = new Transaction();

        if ($request->act == 'add') {
            $owner->balance += $amount;

            $transaction->trx_type = '+';
            $transaction->remark = 'balance_add';

            $notifyTemplate = 'BAL_ADD';

            return responseSuccess('success', [gs('cur_sym') . $amount . ' added successfully']);
        } else {
            if ($amount > $owner->balance) {
                return responseError('validation_error', [$owner->fullname . ' doesn\'t have sufficient balance.']);
            }

            $owner->balance -= $amount;

            $transaction->trx_type = '-';
            $transaction->remark = 'balance_subtract';

            $notifyTemplate = 'BAL_SUB';
            return responseSuccess('success', [gs('cur_sym') . $amount . ' subtracted successfully']);
        }

        $owner->save();

        $transaction->owner_id = $owner->id;
        $transaction->amount = $amount;
        $transaction->post_balance = $owner->balance;
        $transaction->charge = 0;
        $transaction->trx =  $trx;
        $transaction->details = $request->remark;
        $transaction->save();

        notify($owner, $notifyTemplate, [
            'trx' => $trx,
            'amount' => showAmount($amount, currencyFormat: false),
            'remark' => $request->remark,
            'post_balance' => showAmount($owner->balance, currencyFormat: false)
        ]);

        return responseSuccess('success', ['Action completed']);
    }

    public function status(Request $request, $id)
    {
        $owner = Owner::owner()->findOrFail($id);
        if ($owner->status == Status::USER_ACTIVE) {
            $request->validate([
                'reason' => 'required|string|max:255'
            ]);

            $owner->status = Status::USER_BAN;
            $owner->ban_reason = $request->reason;
            return responseSuccess('success', ['Vendor banned successfully']);
        } else {
            $owner->status = Status::USER_ACTIVE;
            $owner->ban_reason = null;
            return responseSuccess('success', ['Vendor unbanned successfully']);
        }

        $owner->save();
        return responseSuccess('success', ['Action completed']);
    }

    public function notificationLog($id)
    {
        $owner = Owner::findOrFail($id);
        
        $logs = NotificationLog::where('owner_id', $id)->with('owner')->orderBy('id', 'desc')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['logs' => $logs, 'owner' => $owner]);
    }

    public function showNotificationSingleForm($id)
    {
        $owner = Owner::owner()->findOrFail($id);
        $general = gs();
        if (!$general->en && !$general->sn) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return responseSuccess('success', ['Action completed']);
        }
        
        return responseSuccess('success', ['Data fetched successfully'], ['owner' => $owner]);
    }

    public function sendNotificationSingle(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
            'subject' => 'required|string',
        ]);

        $owner = Owner::owner()->findOrFail($id);
        notify($owner, 'DEFAULT', [
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        return responseSuccess('success', ['Notification sent successfully']);
    }


    public function showNotificationAllForm()
    {
        if (!gs('en') && !gs('sn') && !gs('pn')) {
            $notify[] = ['warning', 'Notification options are disabled currently'];
            return responseSuccess('success', ['Action completed']);
        }

        $notifyToOwner = Owner::notifyToOwner();
        $owners = Owner::owner()->active()->count();
        

        if (session()->has('SEND_NOTIFICATION') && !request()->email_sent) {
            session()->forget('SEND_NOTIFICATION');
        }

        return responseSuccess('success', ['Data fetched successfully'], ['owners' => $owners, 'notifyToOwner' => $notifyToOwner]);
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
            'number_of_top_deposited_owner' => 'required_if:being_sent_to,topDepositedOwners|integer|gte:0',
            'number_of_days'               => 'required_if:being_sent_to,notLoginOwners|integer|gte:0',
            'image'                        => ["nullable", 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ], [
            'number_of_days.required_if'               => "Number of days field is required",
            'number_of_top_deposited_owner.required_if' => "Number of top deposited vendor field is required",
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

        if ($request->being_sent_to == 'selectedOwners') {
            if (session()->has("SEND_NOTIFICATION")) {
                $request->merge(['owner' => session()->get('SEND_NOTIFICATION')['owner']]);
            } else {
                if (!$request->owner || !is_array($request->owner) || empty($request->owner)) {
                    return responseError('validation_error', ["Ensure that the vendor field is populated when sending an email to the designated vendor group"]);
                }
            }
        }

        $scope          = $request->being_sent_to;
        $ownerQuery      = Owner::owner()->oldest()->active()->$scope();

        if (session()->has("SEND_NOTIFICATION")) {
            $totalOwnerCount = session('SEND_NOTIFICATION')['total_owner'];
        } else {
            $totalOwnerCount = (clone $ownerQuery)->count() - ($request->start - 1);
        }


        if ($totalOwnerCount <= 0) {
            return responseError('validation_error', ["Notification recipients were not found among the selected vendor base."]);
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

        $owners = (clone $ownerQuery)->skip($request->start - 1)->limit($request->batch)->get();

        foreach ($owners as $owner) {
            notify($owner, 'DEFAULT', [
                'subject' => $request->subject,
                'message' => $request->message,
            ], [$request->via], pushImage: $imageUrl);
        }

        return $this->sessionForNotification($totalOwnerCount, $request);
    }


    private function sessionForNotification($totalOwnerCount, $request)
    {
        if (session()->has('SEND_NOTIFICATION')) {
            $sessionData                = session("SEND_NOTIFICATION");
            $sessionData['total_sent'] += $sessionData['batch'];
        } else {
            $sessionData               = $request->except('_token');
            $sessionData['total_sent'] = $request->batch;
            $sessionData['total_owner'] = $totalOwnerCount;
        }

        $sessionData['start'] = $sessionData['total_sent'] + 1;

        if ($sessionData['total_sent'] >= $totalOwnerCount) {
            session()->forget("SEND_NOTIFICATION");
            $message = ucfirst($request->via) . " notifications were sent successfully";
            $url     = route("admin.owners.notification.all");
        } else {
            session()->put('SEND_NOTIFICATION', $sessionData);
            $message = $sessionData['total_sent'] . " " . $sessionData['via'] . "  notifications were sent successfully";
            $url     = route("admin.owners.notification.all") . "?email_sent=yes";
        }
        return responseSuccess('success', [$message]);
    }

    public function countBySegment($methodName)
    {
        // Segments the admin notification UI can request (Owner::notifyToOwner keys).
        $allowedSegments = ['allOwners', 'selectedOwners', 'withBalance', 'emptyBalanceOwners', 'twoFaDisableOwners', 'twoFaEnableOwners', 'hasDepositedOwners', 'notDepositedOwners', 'pendingDepositedOwners', 'rejectedDepositedOwners', 'topDepositedOwners', 'hasWithdrawOwners', 'pendingWithdrawOwners', 'rejectedWithdrawOwners', 'pendingTicketOwner', 'answerTicketOwner', 'closedTicketOwner', 'notLoginOwners'];
        if (!in_array($methodName, $allowedSegments, true)) {
            abort(404);
        }

        return Owner::owner()->active()->$methodName()->count();
    }

    public function list()
    {
        $query = Owner::owner()->active();

        if (request()->search) {
            $query->where(function ($q) {
                $q->where('email', 'like', '%' . request()->search . '%')->orWhere('email', 'like', '%' . request()->search . '%');
            });
        }

        $owners = $query->orderBy('id', 'desc')->paginate(getPaginate());

        return response()->json([
            'success'  => true,
            'owners'   => $owners,
            'more'     => $owners->hasMorePages()
        ]);
    }

    private function ownersData($scope = null)
    {
        $owners = Owner::owner();

        if ($scope) {
            $owners = $owners->$scope();
        } else {
            $owners = $owners->where('status', '!=', 2);
        }

        if (request()->search) {
            $search = request()->search;
            $owners = $owners->where('email', 'like', "%$search%")->orWhere(function ($query) use ($search) {
                $query->whereRaw("CONCAT(firstname, ' ',lastname) LIKE?", ["%$search%"]);
            })->orWhere(function ($query) use ($search) {
                $query->whereHas('hotelSetting', function ($hotelSetting) use ($search) {
                    $hotelSetting->where('name', 'like', "%$search%");
                });
            });
        }
        return $owners->latest()->with('hotelSetting', 'hotelSetting.country', 'hotelSetting.city', 'hotelSetting.location')->paginate(getPaginate());
    }

    public function updateFeatureStatus($id)
    {
        $owner = Owner::findOrFail($id);
        $owner->is_featured = $owner->is_featured == Status::YES ? Status::NO : Status::YES;
        $owner->save();

        return responseSuccess('success', ['Feature status updated successfully']);
    }
}

<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;
use App\Models\PaymentSystem;
use App\Models\CustomDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HotelSettingsApiController extends Controller
{
    // ─── HOTEL SETTINGS (single record) ────────────────────────────────

    public function getSettings()
    {
        $settings = hotelSetting();
        return responseSuccess('hotel_settings', ['Settings fetched'], ['settings' => $settings]);
    }

    public function updateSettings(Request $request)
    {
        $ownerId = getOwnerParentId();
        $hotelId = getCurrentHotelId();

        $settings = HotelSetting::firstOrCreate([
            'owner_id' => $ownerId,
            'hotel_id' => $hotelId,
        ]);

        $settings->update($request->only([
            'hotel_name', 'phone', 'email', 'address',
            'tax_percentage', 'check_in_time', 'check_out_time',
            'guest_site_enabled', 'landing_page_enabled',
        ]));

        // Clear cached setting
        session()->forget('hotelSetting');

        return responseSuccess('settings_updated', ['Settings saved successfully'], ['settings' => $settings]);
    }

    // ─── PAYMENT SYSTEMS ───────────────────────────────────────────────

    public function paymentSystems()
    {
        $data = PaymentSystem::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('payment_systems', ['Payment systems fetched'], ['payment_systems' => $data]);
    }

    public function storePaymentSystem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new PaymentSystem();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->type = $request->type ?? 'cash';
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('payment_system_created', ['Payment system created'], ['payment_system' => $item]);
    }

    public function updatePaymentSystem(Request $request, $id)
    {
        $item = PaymentSystem::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Payment system not found'], 404);
        $item->update($request->only(['name', 'type', 'status']));
        return responseSuccess('payment_system_updated', ['Payment system updated'], ['payment_system' => $item]);
    }

    public function destroyPaymentSystem($id)
    {
        $item = PaymentSystem::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Payment system not found'], 404);
        $item->delete();
        return responseSuccess('payment_system_deleted', ['Payment system deleted']);
    }

    // ─── CUSTOM DOMAINS ────────────────────────────────────────────────

    public function domains()
    {
        $data = CustomDomain::where('owner_id', getOwnerParentId())->latest()->paginate(getPaginate());
        return responseSuccess('domains', ['Domains fetched'], ['domains' => $data]);
    }

    public function storeDomain(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'domain' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new CustomDomain();
        $item->owner_id = getOwnerParentId();
        $item->domain = $request->domain;
        $item->type = $request->type ?? 'subdomain';
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('domain_created', ['Domain created'], ['domain' => $item]);
    }

    public function destroyDomain($id)
    {
        $item = CustomDomain::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Domain not found'], 404);
        $item->delete();
        return responseSuccess('domain_deleted', ['Domain deleted']);
    }
}

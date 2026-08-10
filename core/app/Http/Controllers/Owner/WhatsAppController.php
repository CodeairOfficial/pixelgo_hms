<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppSetting;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function index()
    {
        $pageTitle = 'WhatsApp Settings';
        $setting = WhatsAppSetting::currentOwner()->first();
        return view('owner.whatsapp.index', compact('pageTitle', 'setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'whatsapp_number' => 'required|string|max:20',
            'chat_enable' => 'nullable|in:on,1',
            'order_enable' => 'nullable|in:on,1',
            'business_account_id' => 'nullable|string',
            'phone_number_id' => 'nullable|string',
            'access_token' => 'nullable|string',
        ]);

        $setting = WhatsAppSetting::currentOwner()->firstOrNew([
            'owner_id' => getOwnerParentId(),
            'hotel_id' => function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0
        ]);

        $setting->whatsapp_number = $request->whatsapp_number;
        $setting->chat_enable = $request->chat_enable ? 1 : 0;
        $setting->order_enable = $request->order_enable ? 1 : 0;
        $setting->business_account_id = $request->business_account_id;
        $setting->phone_number_id = $request->phone_number_id;
        $setting->access_token = $request->access_token;
        $setting->save();

        $notify[] = ['success', 'WhatsApp settings updated successfully'];
        return back()->withNotify($notify);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Rules\FileTypeValidate;

class PwaSettingController extends Controller
{
    public function index()
    {
        $pageTitle = 'PWA System Configuration & Web Push';
        $general = gs();
        return view('admin.setting.pwa', compact('pageTitle', 'general'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'pwa_app_name' => 'required|string|max:100',
            'pwa_short_name' => 'required|string|max:40',
            'pwa_description' => 'nullable|string|max:255',
            'pwa_theme_color' => 'required|string|max:20',
            'pwa_bg_color' => 'required|string|max:20',
            'pwa_install_prompt' => 'required|in:0,1',
            'pwa_fcm_apiKey' => 'nullable|string|max:255',
            'pwa_fcm_projectId' => 'nullable|string|max:255',
            'pwa_fcm_messagingSenderId' => 'nullable|string|max:255',
            'pwa_fcm_appId' => 'nullable|string|max:255',
            'pwa_fcm_serverKey' => 'nullable|string|max:500',
            'pwa_icon' => ['nullable', new FileTypeValidate(['png', 'jpg', 'jpeg', 'ico'])],
        ]);

        $general = gs();
        $general->pwa_app_name = $request->pwa_app_name;
        $general->pwa_short_name = $request->pwa_short_name;
        $general->pwa_description = $request->pwa_description;
        $general->pwa_theme_color = $request->pwa_theme_color;
        $general->pwa_bg_color = $request->pwa_bg_color;
        $general->pwa_install_prompt = $request->pwa_install_prompt;
        $general->pwa_fcm_apiKey = $request->pwa_fcm_apiKey;
        $general->pwa_fcm_projectId = $request->pwa_fcm_projectId;
        $general->pwa_fcm_messagingSenderId = $request->pwa_fcm_messagingSenderId;
        $general->pwa_fcm_appId = $request->pwa_fcm_appId;
        $general->pwa_fcm_serverKey = $request->pwa_fcm_serverKey;

        if ($request->hasFile('pwa_icon')) {
            try {
                $path = 'assets/images/logoIcon';
                $filename = 'pwa_icon_512.png';
                $request->file('pwa_icon')->move(public_path($path), $filename);
                $general->pwa_icon = $path . '/' . $filename;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Could not upload PWA Icon'];
                return back()->withNotify($notify);
            }
        }

        $general->save();

        $notify[] = ['success', 'PWA Configuration and FCM Push Settings updated successfully'];
        return back()->withNotify($notify);
    }
}

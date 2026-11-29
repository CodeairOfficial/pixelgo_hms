<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\HotelSetting;
use App\Models\VendorWebsite;

class TemplateController extends Controller
{
    public function index()
    {
        
        $templates = DB::table('templates')->where('is_active', 1)->orderBy('name')->paginate(getPaginate());
        
        $ownerId = auth()->guard('owner')->id();
        $website = VendorWebsite::where('owner_id', $ownerId)->first();
        $appliedId = $website ? $website->template_id : null;

        return responseSuccess('success', ['Data fetched successfully'], ['templates' => $templates, 'appliedId' => $appliedId]);
    }

    public function preview($id)
    {
        
        $tpl = DB::table('templates')->where('id', $id)->first();
        
        $ownerId = auth()->guard('owner')->id();
        $website = VendorWebsite::where('owner_id', $ownerId)->first();
        $appliedId = $website ? $website->template_id : null;
        
        return responseSuccess('success', ['Data fetched successfully'], ['tpl' => $tpl, 'appliedId' => $appliedId]);
    }

    public function apply($id)
    {
        $exists = DB::table('templates')->where('id', $id)->where('is_active', 1)->exists();
        if (!$exists) {
            return responseError('validation_error', ['Template not found']);
        }

        $ownerId = auth()->guard('owner')->id();
        $website = VendorWebsite::where('owner_id', $ownerId)->first();
        
        if ($website) {
            $website->template_id = $id;
            $website->save();
            $notify[] = ['success', 'Template applied successfully'];
        } else {
            // Group 10 (S8/FA-317): without a website row there is
            // nothing to apply the theme to. The old code still
            // returned a success envelope with only an error notify
            // entry, so the app showed "Theme applied" for a no-op.
            return responseError('validation_error', ['Vendor website configuration not found. Create your website first, then apply a theme.']);
        }

        return responseSuccess('success', ['Action completed']);
    }
}


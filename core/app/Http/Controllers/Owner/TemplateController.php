<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\HotelSetting;
use App\Models\VendorWebsite;

class TemplateController extends Controller
{
    public function index()
    {
        $pageTitle = 'Templates';
        $templates = DB::table('templates')->where('is_active', 1)->orderBy('name')->paginate(getPaginate());
        
        $ownerId = auth()->guard('owner')->id();
        $website = VendorWebsite::where('owner_id', $ownerId)->first();
        $appliedId = $website ? $website->template_id : null;

        return view('owner.template.index', compact('pageTitle', 'templates', 'appliedId'));
    }

    public function preview($id)
    {
        $pageTitle = 'Preview Template';
        $tpl = DB::table('templates')->where('id', $id)->first();
        
        $ownerId = auth()->guard('owner')->id();
        $website = VendorWebsite::where('owner_id', $ownerId)->first();
        $appliedId = $website ? $website->template_id : null;
        
        return view('owner.template.preview', compact('pageTitle', 'tpl', 'appliedId'));
    }

    public function apply($id)
    {
        $exists = DB::table('templates')->where('id', $id)->where('is_active', 1)->exists();
        if (!$exists) {
            $notify[] = ['error', 'Template not found'];
            return back()->withNotify($notify);
        }

        $ownerId = auth()->guard('owner')->id();
        $website = VendorWebsite::where('owner_id', $ownerId)->first();
        
        if ($website) {
            $website->template_id = $id;
            $website->save();
            $notify[] = ['success', 'Template applied successfully'];
        } else {
            $notify[] = ['error', 'Vendor website configuration not found'];
        }

        return back()->withNotify($notify);
    }
}


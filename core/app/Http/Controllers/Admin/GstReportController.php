<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GstReportController extends Controller
{
    public function gstr1()
    {
        $pageTitle = 'SaaS GSTR-1 Report (Sales)';
        return view('admin.reports.gst.gstr1', compact('pageTitle'));
    }

    public function gstr3b()
    {
        $pageTitle = 'SaaS GSTR-3B Report (Summary)';
        return view('admin.reports.gst.gstr3b', compact('pageTitle'));
    }

    public function gstr9()
    {
        $pageTitle = 'SaaS GSTR-9 Report (Annual)';
        return view('admin.reports.gst.gstr9', compact('pageTitle'));
    }

    public function gstr9c()
    {
        $pageTitle = 'SaaS GSTR-9C Report (Audit)';
        return view('admin.reports.gst.gstr9c', compact('pageTitle'));
    }

    public function gstr8()
    {
        $pageTitle = 'SaaS GSTR-8 Report (TCS)';
        return view('admin.reports.gst.gstr8', compact('pageTitle'));
    }

    public function gstr7()
    {
        $pageTitle = 'SaaS GSTR-7 Report (TDS)';
        return view('admin.reports.gst.gstr7', compact('pageTitle'));
    }

    public function gstr5a()
    {
        $pageTitle = 'SaaS GSTR-5A Report (Foreign)';
        return view('admin.reports.gst.gstr5a', compact('pageTitle'));
    }
}

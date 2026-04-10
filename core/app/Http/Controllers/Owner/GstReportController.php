<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GstReportController extends Controller
{
    public function gstr1()
    {
        $pageTitle = 'GSTR-1 Report (Sales)';
        return view('owner.reports.gst.gstr1', compact('pageTitle'));
    }

    public function gstr3b()
    {
        $pageTitle = 'GSTR-3B Report (Summary)';
        return view('owner.reports.gst.gstr3b', compact('pageTitle'));
    }

    public function gstr9()
    {
        $pageTitle = 'GSTR-9 Report (Annual)';
        return view('owner.reports.gst.gstr9', compact('pageTitle'));
    }

    public function cmp08()
    {
        $pageTitle = 'CMP-08 Report (Composition)';
        return view('owner.reports.gst.cmp08', compact('pageTitle'));
    }

    public function gstr4()
    {
        $pageTitle = 'GSTR-4 Report (Composition Annual)';
        return view('owner.reports.gst.gstr4', compact('pageTitle'));
    }
}

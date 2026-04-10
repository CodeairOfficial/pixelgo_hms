<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BarReportController extends Controller
{
    public function dailySales()
    {
        $pageTitle = 'Bar Daily Sales Report';
        return view('owner.reports.bar.daily_sales', compact('pageTitle'));
    }

    public function topItems()
    {
        $pageTitle = 'Bar Top Items Report';
        return view('owner.reports.bar.top_items', compact('pageTitle'));
    }

    public function inventoryConsumption()
    {
        $pageTitle = 'Bar Inventory Consumption';
        return view('owner.reports.bar.inventory', compact('pageTitle'));
    }
}

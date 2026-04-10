<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ResortPackage;
use Illuminate\Http\Request;

class ResortPackageController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Resort Packages';
        $packages = ResortPackage::where('owner_id', authOwner()->id)->latest()->paginate(getPaginate());
        return view('owner.resort.package.index', compact('pageTitle', 'packages'));
    }

    public function create()
    {
        $pageTitle = 'Add New Package';
        return view('owner.resort.package.form', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:day_outing,overnight',
            'price' => 'required|numeric|min:0',
            'timings' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'inclusions' => 'nullable|array'
        ]);

        $package = new ResortPackage();
        $package->owner_id = authOwner()->id;
        $package->name = $request->name;
        $package->type = $request->type;
        $package->price = $request->price;
        $package->timings = $request->timings;
        $package->description = $request->description;
        $package->inclusions = $request->inclusions;
        $package->status = $request->status ? 1 : 0;
        $package->save();

        $notify[] = ['success', 'Resort package added successfully'];
        return back()->withNotify($notify);
    }

    public function edit($id)
    {
        $package = ResortPackage::where('owner_id', authOwner()->id)->findOrFail($id);
        $pageTitle = 'Update Package';
        return view('owner.resort.package.form', compact('pageTitle', 'package'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:day_outing,overnight',
            'price' => 'required|numeric|min:0',
            'timings' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'inclusions' => 'nullable|array'
        ]);

        $package = ResortPackage::where('owner_id', authOwner()->id)->findOrFail($id);
        $package->name = $request->name;
        $package->type = $request->type;
        $package->price = $request->price;
        $package->timings = $request->timings;
        $package->description = $request->description;
        $package->inclusions = $request->inclusions;
        $package->status = $request->status ? 1 : 0;
        $package->save();

        $notify[] = ['success', 'Resort package updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $package = ResortPackage::where('owner_id', authOwner()->id)->findOrFail($id);
        $package->status = $package->status == 1 ? 0 : 1;
        $package->save();

        $notify[] = ['success', 'Resort package status updated successfully'];
        return back()->withNotify($notify);
    }
}

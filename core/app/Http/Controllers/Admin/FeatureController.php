<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\FeaturePurchaseLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeatureController extends Controller
{
    public function index()
    {
        $pageTitle = 'Feature Pricing';
        $features = Feature::orderBy('name')->get();
        return view('admin.features.index', compact('pageTitle', 'features'));
    }

    public function save(Request $request)
    {
        $items = $request->get('features', []);
        $newItems = $request->get('new_features', []);
        foreach ($items as $id => $data) {
            $feature = Feature::find($id);
            if ($feature) {
                $feature->name = $data['name'] ?? $feature->name;
                $feature->price_amount = $data['price_amount'] ?? $feature->price_amount;
                $feature->unit_label = $data['unit_label'] ?? $feature->unit_label;
                $feature->enabled = isset($data['enabled']) ? 1 : 0;
                $feature->save();
            }
        }
        foreach ($newItems as $data) {
            $code = isset($data['code']) ? Str::slug($data['code'], '_') : null;
            $name = $data['name'] ?? null;
            if (!$code || !$name) {
                continue;
            }
            if (Feature::where('code', $code)->exists()) {
                continue;
            }
            Feature::create([
                'code' => $code,
                'name' => $name,
                'price_amount' => isset($data['price_amount']) ? $data['price_amount'] : 0,
                'unit_label' => $data['unit_label'] ?? null,
                'enabled' => isset($data['enabled']) ? 1 : 0,
            ]);
        }
        $notify[] = ['success', 'Features updated'];
        return back()->withNotify($notify);
    }

    public function history()
    {
        $pageTitle = 'Feature Purchase History';
        $logs = FeaturePurchaseLog::latest()->paginate(20);
        return view('admin.features.history', compact('pageTitle', 'logs'));
    }
}

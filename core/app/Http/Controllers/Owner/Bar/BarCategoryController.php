<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use App\Models\Bar\BarCategory;
use Illuminate\Http\Request;

class BarCategoryController extends Controller
{
    public function index()
    {
        $pageTitle = 'Bar Categories';
        $emptyMessage = 'No categories found.';
        $categories = BarCategory::currentOwner()->latest()->paginate(getPaginate());
        return view('owner.bar.category.index', compact('pageTitle', 'emptyMessage', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category = new BarCategory();
        $category->name = $request->name;
        $category->owner_id = getOwnerParentId();
        $category->status = 1;
        $category->save();

        $notify[] = ['success', 'Bar Category added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category = BarCategory::currentOwner()->findOrFail($id);
        $category->name = $request->name;
        $category->save();

        $notify[] = ['success', 'Bar Category updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return BarCategory::changeStatus($id);
    }
}

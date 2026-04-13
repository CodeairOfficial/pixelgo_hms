<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use App\Models\Bar\BarTable;
use Illuminate\Http\Request;

class BarTableController extends Controller
{
    public function index()
    {
        $pageTitle = 'Bar Tables';
        $emptyMessage = 'No tables found.';
        $tables = BarTable::currentOwner()->latest()->paginate(getPaginate());
        return view('owner.bar.table.index', compact('pageTitle', 'emptyMessage', 'tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        $table = new BarTable();
        $table->name = $request->name;
        $table->capacity = $request->capacity;
        $table->owner_id = getOwnerParentId();
        $table->status = 1;
        $table->save();

        $notify[] = ['success', 'Table added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        $table = BarTable::currentOwner()->findOrFail($id);
        $table->name = $request->name;
        $table->capacity = $request->capacity;
        $table->save();

        $notify[] = ['success', 'Table updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return BarTable::changeStatus($id);
    }
}

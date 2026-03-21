<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmPayroll;
use App\Models\Owner;
use Illuminate\Http\Request;

class HrmPayrollController extends Controller
{
    public function index()
    {
        $pageTitle = 'Payroll Management';
        $payrolls = HrmPayroll::currentOwner()->with('staff')->orderByDesc('year')->orderByDesc('month')->paginate(getPaginate());
        $staffs = Owner::where('parent_id', getOwnerParentId())->where('status', 1)->orderBy('firstname')->get();
        return view('owner.hrm.payroll.index', compact('pageTitle', 'payrolls', 'staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:owners,id',
            'month' => 'required|date_format:Y-m',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'status' => 'required|in:0,1',
            'note' => 'nullable|string'
        ]);

        $payroll = new HrmPayroll();
        $payroll->owner_id = getOwnerParentId();
        $payroll->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $payroll->staff_id = $request->staff_id;
        $payroll->month = $request->month;
        $payroll->year = explode('-', $request->month)[0];
        $payroll->basic_salary = $request->basic_salary;
        $payroll->allowances = $request->allowances ?? 0;
        $payroll->deductions = $request->deductions ?? 0;
        $payroll->net_salary = $request->basic_salary + ($request->allowances ?? 0) - ($request->deductions ?? 0);
        $payroll->status = $request->status;
        $payroll->note = $request->note;
        if ($payroll->status == 1) {
            $payroll->payment_date = now();
        }
        $payroll->save();

        $notify[] = ['success', 'Payroll added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'status' => 'required|in:0,1',
            'note' => 'nullable|string'
        ]);

        $payroll = HrmPayroll::currentOwner()->findOrFail($id);
        
        $payroll->basic_salary = $request->basic_salary;
        $payroll->allowances = $request->allowances ?? 0;
        $payroll->deductions = $request->deductions ?? 0;
        $payroll->net_salary = $request->basic_salary + ($request->allowances ?? 0) - ($request->deductions ?? 0);
        
        if ($request->status == 1 && $payroll->status != 1) {
            $payroll->payment_date = now();
        }
        
        $payroll->status = $request->status;
        $payroll->note = $request->note;
        $payroll->save();

        $notify[] = ['success', 'Payroll updated successfully'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $payroll = HrmPayroll::currentOwner()->findOrFail($id);
        $payroll->delete();
        $notify[] = ['success', 'Payroll deleted successfully'];
        return back()->withNotify($notify);
    }
}

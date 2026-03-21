<?php

namespace App\Http\Controllers\Api\Owner\Hrm;

use App\Http\Controllers\Controller;
use App\Models\HrmDepartment;
use App\Models\HrmPosition;
use App\Models\HrmPayroll;
use App\Models\HrmLeaveType;
use App\Models\HrmLeave;
use App\Models\HrmHoliday;
use App\Models\DutyRoster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HrmApiController extends Controller
{
    // ─── DEPARTMENTS ───────────────────────────────────────────────────

    public function departments()
    {
        $data = HrmDepartment::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('departments', ['Departments fetched'], ['departments' => $data]);
    }

    public function storeDepartment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HrmDepartment();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('department_created', ['Department created successfully'], ['department' => $item]);
    }

    public function updateDepartment(Request $request, $id)
    {
        $item = HrmDepartment::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Department not found'], 404);

        $item->update($request->only(['name', 'description', 'status']));
        return responseSuccess('department_updated', ['Department updated successfully'], ['department' => $item]);
    }

    public function destroyDepartment($id)
    {
        $item = HrmDepartment::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Department not found'], 404);
        $item->delete();
        return responseSuccess('department_deleted', ['Department deleted successfully']);
    }

    // ─── POSITIONS ─────────────────────────────────────────────────────

    public function positions()
    {
        $data = HrmPosition::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('positions', ['Positions fetched'], ['positions' => $data]);
    }

    public function storePosition(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HrmPosition();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->department_id = $request->department_id;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('position_created', ['Position created successfully'], ['position' => $item]);
    }

    public function updatePosition(Request $request, $id)
    {
        $item = HrmPosition::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Position not found'], 404);

        $item->update($request->only(['name', 'department_id', 'description', 'status']));
        return responseSuccess('position_updated', ['Position updated successfully'], ['position' => $item]);
    }

    public function destroyPosition($id)
    {
        $item = HrmPosition::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Position not found'], 404);
        $item->delete();
        return responseSuccess('position_deleted', ['Position deleted successfully']);
    }

    // ─── PAYROLL ───────────────────────────────────────────────────────

    public function payroll()
    {
        $data = HrmPayroll::currentOwner()->with('staff')->latest()->paginate(getPaginate());
        return responseSuccess('payroll', ['Payroll fetched'], ['payroll' => $data]);
    }

    public function storePayroll(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'     => 'required|integer',
            'month'        => 'required|integer|min:1|max:12',
            'year'         => 'required|integer',
            'basic_salary' => 'required|numeric|min:0',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HrmPayroll();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->staff_id = $request->staff_id;
        $item->month = $request->month;
        $item->year = $request->year;
        $item->basic_salary = $request->basic_salary;
        $item->bonus = $request->bonus ?? 0;
        $item->deductions = $request->deductions ?? 0;
        $item->status = $request->status ?? 0;
        $item->save();

        return responseSuccess('payroll_created', ['Payroll created successfully'], ['payroll' => $item]);
    }

    public function updatePayroll(Request $request, $id)
    {
        $item = HrmPayroll::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Payroll not found'], 404);

        $item->update($request->only(['staff_id', 'month', 'year', 'basic_salary', 'bonus', 'deductions', 'status']));
        return responseSuccess('payroll_updated', ['Payroll updated successfully'], ['payroll' => $item]);
    }

    // ─── LEAVE TYPES ───────────────────────────────────────────────────

    public function leaveTypes()
    {
        $data = HrmLeaveType::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('leave_types', ['Leave types fetched'], ['leave_types' => $data]);
    }

    public function storeLeaveType(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:255',
            'total_days' => 'required|integer|min:1',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HrmLeaveType();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->total_days = $request->total_days;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('leave_type_created', ['Leave type created'], ['leave_type' => $item]);
    }

    public function updateLeaveType(Request $request, $id)
    {
        $item = HrmLeaveType::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Leave type not found'], 404);
        $item->update($request->only(['name', 'total_days', 'description', 'status']));
        return responseSuccess('leave_type_updated', ['Leave type updated'], ['leave_type' => $item]);
    }

    public function destroyLeaveType($id)
    {
        $item = HrmLeaveType::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Leave type not found'], 404);
        $item->delete();
        return responseSuccess('leave_type_deleted', ['Leave type deleted']);
    }

    // ─── LEAVE REQUESTS ────────────────────────────────────────────────

    public function leaveRequests()
    {
        $data = HrmLeave::currentOwner()->with(['staff', 'leaveType'])->latest()->paginate(getPaginate());
        return responseSuccess('leave_requests', ['Leave requests fetched'], ['leave_requests' => $data]);
    }

    public function storeLeaveRequest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id'      => 'required|integer',
            'leave_type_id' => 'required|integer',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
            'reason'        => 'required|string',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HrmLeave();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->staff_id = $request->staff_id;
        $item->leave_type_id = $request->leave_type_id;
        $item->start_date = $request->start_date;
        $item->end_date = $request->end_date;
        $item->reason = $request->reason;
        $item->status = $request->status ?? 0;
        $item->save();

        return responseSuccess('leave_created', ['Leave request created'], ['leave_request' => $item]);
    }

    public function updateLeaveRequest(Request $request, $id)
    {
        $item = HrmLeave::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Leave request not found'], 404);
        $item->update($request->only(['staff_id', 'leave_type_id', 'start_date', 'end_date', 'reason', 'status']));
        return responseSuccess('leave_updated', ['Leave request updated'], ['leave_request' => $item]);
    }

    // ─── HOLIDAYS ──────────────────────────────────────────────────────

    public function holidays()
    {
        $data = HrmHoliday::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('holidays', ['Holidays fetched'], ['holidays' => $data]);
    }

    public function storeHoliday(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'date' => 'required|date',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new HrmHoliday();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->date = $request->date;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('holiday_created', ['Holiday created'], ['holiday' => $item]);
    }

    public function updateHoliday(Request $request, $id)
    {
        $item = HrmHoliday::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Holiday not found'], 404);
        $item->update($request->only(['name', 'date', 'description', 'status']));
        return responseSuccess('holiday_updated', ['Holiday updated'], ['holiday' => $item]);
    }

    public function destroyHoliday($id)
    {
        $item = HrmHoliday::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Holiday not found'], 404);
        $item->delete();
        return responseSuccess('holiday_deleted', ['Holiday deleted']);
    }

    // ─── DUTY ROSTER ───────────────────────────────────────────────────

    public function roster()
    {
        $data = DutyRoster::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('roster', ['Roster fetched'], ['roster' => $data]);
    }

    public function storeRoster(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'staff_id' => 'required|integer',
            'date'     => 'required|date',
            'shift'    => 'required|string',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new DutyRoster();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->staff_id = $request->staff_id;
        $item->date = $request->date;
        $item->shift = $request->shift;
        $item->notes = $request->notes;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('roster_created', ['Roster entry created'], ['roster' => $item]);
    }

    public function updateRoster(Request $request, $id)
    {
        $item = DutyRoster::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Roster entry not found'], 404);
        $item->update($request->only(['staff_id', 'date', 'shift', 'notes', 'status']));
        return responseSuccess('roster_updated', ['Roster entry updated'], ['roster' => $item]);
    }

    public function destroyRoster($id)
    {
        $item = DutyRoster::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Roster entry not found'], 404);
        $item->delete();
        return responseSuccess('roster_deleted', ['Roster entry deleted']);
    }
}

import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

/// HRM Departments screen - matches owner/hrm/departments.blade.php
class HrmDepartmentsScreen extends StatelessWidget {
  const HrmDepartmentsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Departments',
      apiPath: 'owner/hrm/departments',
      itemLabel: 'Department',
      nameKey: 'department_name',
      columns: [
        CrudColumn(key: 'department_name', label: 'Name'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Department Name', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
      ],
    );
  }
}

/// HRM Positions screen - matches owner/hrm/positions.blade.php
class HrmPositionsScreen extends StatelessWidget {
  const HrmPositionsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Positions',
      apiPath: 'owner/hrm/positions',
      itemLabel: 'Position',
      nameKey: 'position_name',
      columns: [
        CrudColumn(key: 'position_name', label: 'Name'),
        CrudColumn(key: 'department_name', label: 'Department'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Position Name', required: true),
        CrudField(key: 'department_id', label: 'Department', type: CrudFieldType.number, hint: 'Department ID'),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
      ],
    );
  }
}

/// HRM Payroll screen - matches owner/hrm/payroll/index.blade.php
class HrmPayrollScreen extends StatelessWidget {
  const HrmPayrollScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Payroll',
      apiPath: 'owner/hrm/payroll',
      itemLabel: 'Payroll',
      columns: [
        CrudColumn(key: 'staff_name', label: 'Staff'),
        CrudColumn(key: 'month', label: 'Month'),
        CrudColumn(key: 'year', label: 'Year'),
        CrudColumn(key: 'basic_salary', label: 'Basic Salary'),
        CrudColumn(key: 'net_salary', label: 'Net Salary'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'staff_id', label: 'Staff ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'month', label: 'Month', type: CrudFieldType.number, required: true),
        CrudField(key: 'year', label: 'Year', type: CrudFieldType.number, required: true),
        CrudField(key: 'basic_salary', label: 'Basic Salary', type: CrudFieldType.number, required: true),
        CrudField(key: 'bonus', label: 'Bonus', type: CrudFieldType.number),
        CrudField(key: 'deductions', label: 'Deductions', type: CrudFieldType.number),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, options: [
          CrudOption(value: '0', label: 'Pending'),
          CrudOption(value: '1', label: 'Paid'),
        ]),
      ],
    );
  }
}

/// HRM Leave Types screen - matches owner/hrm/leave/types.blade.php
class HrmLeaveTypesScreen extends StatelessWidget {
  const HrmLeaveTypesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Leave Types',
      apiPath: 'owner/hrm/leave-types',
      itemLabel: 'Leave Type',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'total_days', label: 'Total Days'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Leave Type Name', required: true),
        CrudField(key: 'total_days', label: 'Total Days Per Year', type: CrudFieldType.number, required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// HRM Leave Requests screen - matches owner/hrm/leave/index.blade.php
class HrmLeaveRequestsScreen extends StatelessWidget {
  const HrmLeaveRequestsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Leave Requests',
      apiPath: 'owner/hrm/leave-requests',
      itemLabel: 'Leave Request',
      columns: [
        CrudColumn(key: 'staff_name', label: 'Staff'),
        CrudColumn(key: 'leave_type_name', label: 'Leave Type'),
        CrudColumn(key: 'start_date', label: 'From'),
        CrudColumn(key: 'end_date', label: 'To'),
        CrudColumn(key: 'total_days', label: 'Days'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'staff_id', label: 'Staff ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'leave_type_id', label: 'Leave Type ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'start_date', label: 'Start Date', type: CrudFieldType.date, required: true),
        CrudField(key: 'end_date', label: 'End Date', type: CrudFieldType.date, required: true),
        CrudField(key: 'reason', label: 'Reason', type: CrudFieldType.textarea, required: true),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '0', options: [
          CrudOption(value: '0', label: 'Pending'),
          CrudOption(value: '1', label: 'Approved'),
          CrudOption(value: '2', label: 'Rejected'),
        ]),
      ],
    );
  }
}

/// HRM Holidays screen - matches owner/hrm/holiday/index.blade.php
class HrmHolidaysScreen extends StatelessWidget {
  const HrmHolidaysScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Holidays',
      apiPath: 'owner/hrm/holidays',
      itemLabel: 'Holiday',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'date', label: 'Date'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Holiday Name', required: true),
        CrudField(key: 'date', label: 'Date', type: CrudFieldType.date, required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// HRM Duty Roster screen - matches owner/hrm/roster/index.blade.php
class HrmRosterScreen extends StatelessWidget {
  const HrmRosterScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Duty Roster',
      apiPath: 'owner/hrm/roster',
      itemLabel: 'Roster',
      columns: [
        CrudColumn(key: 'staff_name', label: 'Staff'),
        CrudColumn(key: 'date', label: 'Date'),
        CrudColumn(key: 'shift', label: 'Shift'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'staff_id', label: 'Staff ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'date', label: 'Date', type: CrudFieldType.date, required: true),
        CrudField(key: 'shift', label: 'Shift', type: CrudFieldType.dropdown, required: true, options: [
          CrudOption(value: 'morning', label: 'Morning'),
          CrudOption(value: 'afternoon', label: 'Afternoon'),
          CrudOption(value: 'evening', label: 'Evening'),
          CrudOption(value: 'night', label: 'Night'),
        ]),
        CrudField(key: 'notes', label: 'Notes', type: CrudFieldType.textarea),
      ],
    );
  }
}

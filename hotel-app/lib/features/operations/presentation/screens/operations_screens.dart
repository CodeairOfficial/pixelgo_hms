import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

/// Cleaning Workflows - matches owner/cleaning/index.blade.php
class CleaningScreen extends StatelessWidget {
  const CleaningScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Cleaning Workflows',
      apiPath: 'owner/operations/cleaning',
      itemLabel: 'Workflow',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'room_type_name', label: 'Room Type'),
        CrudColumn(key: 'frequency', label: 'Frequency'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Workflow Name', required: true),
        CrudField(key: 'room_type_id', label: 'Room Type ID', type: CrudFieldType.number),
        CrudField(key: 'frequency', label: 'Frequency', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'daily', label: 'Daily'),
          CrudOption(value: 'checkout', label: 'On Checkout'),
          CrudOption(value: 'weekly', label: 'Weekly'),
        ]),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Maintenance Requests - matches owner/maintenance/index.blade.php
class MaintenanceScreen extends StatelessWidget {
  const MaintenanceScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Maintenance',
      apiPath: 'owner/operations/maintenance',
      itemLabel: 'Request',
      nameKey: 'title',
      columns: [
        CrudColumn(key: 'title', label: 'Title'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'priority', label: 'Priority'),
        CrudColumn(key: 'assigned_to', label: 'Assigned To'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'title', label: 'Title', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea, required: true),
        CrudField(key: 'room_id', label: 'Room ID', type: CrudFieldType.number),
        CrudField(key: 'priority', label: 'Priority', type: CrudFieldType.dropdown, defaultValue: 'medium', options: [
          CrudOption(value: 'low', label: 'Low'),
          CrudOption(value: 'medium', label: 'Medium'),
          CrudOption(value: 'high', label: 'High'),
          CrudOption(value: 'urgent', label: 'Urgent'),
        ]),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '0', options: [
          CrudOption(value: '0', label: 'Open'),
          CrudOption(value: '1', label: 'In Progress'),
          CrudOption(value: '2', label: 'Completed'),
        ]),
      ],
    );
  }
}

/// Housekeeping Products - matches owner/housekeeping/products.blade.php
class HousekeepingProductsScreen extends StatelessWidget {
  const HousekeepingProductsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Housekeeping Products',
      apiPath: 'owner/operations/housekeeping/products',
      itemLabel: 'Product',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'quantity', label: 'Quantity'),
        CrudColumn(key: 'unit', label: 'Unit'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Product Name', required: true),
        CrudField(key: 'quantity', label: 'Quantity', type: CrudFieldType.number),
        CrudField(key: 'unit', label: 'Unit', hint: 'e.g. pcs, liters, kg'),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Housekeeping Checklist - matches owner/housekeeping/checklist_items.blade.php
class HousekeepingChecklistScreen extends StatelessWidget {
  const HousekeepingChecklistScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Checklist Items',
      apiPath: 'owner/operations/housekeeping/checklist',
      itemLabel: 'Item',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'category', label: 'Category'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Item Name', required: true),
        CrudField(key: 'category', label: 'Category'),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Housekeeping Laundry Orders - matches owner/housekeeping/laundry_orders.blade.php
class HousekeepingLaundryScreen extends StatelessWidget {
  const HousekeepingLaundryScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Laundry Orders',
      apiPath: 'owner/operations/housekeeping/laundry',
      itemLabel: 'Order',
      columns: [
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'items_count', label: 'Items'),
        CrudColumn(key: 'total_amount', label: 'Amount'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      nameKey: 'room_number',
      formFields: [
        CrudField(key: 'room_id', label: 'Room ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'total_amount', label: 'Total Amount', type: CrudFieldType.number),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '0', options: [
          CrudOption(value: '0', label: 'Pending'),
          CrudOption(value: '1', label: 'In Progress'),
          CrudOption(value: '2', label: 'Completed'),
        ]),
      ],
    );
  }
}

/// Housekeeping QR Codes - matches owner/housekeeping/qr_codes.blade.php
class HousekeepingQrCodesScreen extends StatelessWidget {
  const HousekeepingQrCodesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'QR Codes',
      apiPath: 'owner/operations/housekeeping/qr',
      itemLabel: 'QR Code',
      columns: [
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'code', label: 'Code'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      nameKey: 'room_number',
      canAdd: true,
      formFields: [
        CrudField(key: 'room_id', label: 'Room ID', type: CrudFieldType.number, required: true),
      ],
    );
  }
}

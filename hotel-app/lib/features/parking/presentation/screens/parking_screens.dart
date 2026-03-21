import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

/// Parking Zones - matches owner/parking/zones.blade.php
class ParkingZonesScreen extends StatelessWidget {
  const ParkingZonesScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Parking Zones',
      apiPath: 'owner/parking/zones',
      itemLabel: 'Zone',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Zone Name', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Parking Slots - matches owner/parking/slots.blade.php
class ParkingSlotsScreen extends StatelessWidget {
  const ParkingSlotsScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Parking Slots',
      apiPath: 'owner/parking/slots',
      itemLabel: 'Slot',
      columns: [
        CrudColumn(key: 'slot_number', label: 'Slot Number'),
        CrudColumn(key: 'zone_name', label: 'Zone'),
        CrudColumn(key: 'floor', label: 'Floor'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      nameKey: 'slot_number',
      formFields: [
        CrudField(key: 'slot_number', label: 'Slot Number', required: true),
        CrudField(key: 'zone_id', label: 'Zone ID', type: CrudFieldType.number, required: true),
        CrudField(key: 'floor', label: 'Floor'),
        CrudField(key: 'type', label: 'Type', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'standard', label: 'Standard'),
          CrudOption(value: 'compact', label: 'Compact'),
          CrudOption(value: 'handicapped', label: 'Handicapped'),
          CrudOption(value: 'vip', label: 'VIP'),
        ]),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'),
          CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Parking History - matches owner/parking/history.blade.php
class ParkingHistoryScreen extends StatelessWidget {
  const ParkingHistoryScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Parking History',
      apiPath: 'owner/parking/history',
      itemLabel: 'Entry',
      nameKey: 'vehicle_number',
      canAdd: false,
      canDelete: false,
      canEdit: false,
      columns: [
        CrudColumn(key: 'vehicle_number', label: 'Vehicle'),
        CrudColumn(key: 'slot_number', label: 'Slot'),
        CrudColumn(key: 'zone_name', label: 'Zone'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
        CrudColumn(key: 'amount', label: 'Amount'),
      ],
      formFields: [],
    );
  }
}

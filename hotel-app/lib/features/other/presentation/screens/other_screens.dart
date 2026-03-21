import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

// ─── Other / Miscellaneous screens ───

/// Guests - matches owner/guests/index.blade.php
class GuestsScreen extends StatelessWidget {
  const GuestsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Guests', apiPath: 'owner/guests', itemLabel: 'Guest',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'email', label: 'Email'),
        CrudColumn(key: 'mobile', label: 'Mobile'),
        CrudColumn(key: 'address', label: 'Address'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Name', required: true),
        CrudField(key: 'email', label: 'Email', type: CrudFieldType.email),
        CrudField(key: 'mobile', label: 'Mobile', type: CrudFieldType.phone, required: true),
        CrudField(key: 'address', label: 'Address', type: CrudFieldType.textarea),
      ],
    );
  }
}

/// Registered Guests/Users
class RegisteredUsersScreen extends StatelessWidget {
  const RegisteredUsersScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Registered Users', apiPath: 'owner/users', itemLabel: 'User',
      canAdd: false, canDelete: false, canEdit: false,
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'email', label: 'Email'),
        CrudColumn(key: 'mobile', label: 'Mobile'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      nameKey: 'name', formFields: [],
    );
  }
}

/// Coupons/Promotions - matches owner/coupons/index.blade.php
class CouponsScreen extends StatelessWidget {
  const CouponsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Coupons', apiPath: 'owner/coupons', itemLabel: 'Coupon',
      nameKey: 'code',
      columns: [
        CrudColumn(key: 'code', label: 'Code'),
        CrudColumn(key: 'discount_type', label: 'Type'),
        CrudColumn(key: 'discount_value', label: 'Value'),
        CrudColumn(key: 'usage_limit', label: 'Limit'),
        CrudColumn(key: 'used_count', label: 'Used'),
        CrudColumn(key: 'expiry_date', label: 'Expires'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'code', label: 'Coupon Code', required: true),
        CrudField(key: 'discount_type', label: 'Discount Type', type: CrudFieldType.dropdown, required: true, options: [
          CrudOption(value: 'percentage', label: 'Percentage'),
          CrudOption(value: 'fixed', label: 'Fixed Amount'),
        ]),
        CrudField(key: 'discount_value', label: 'Discount Value', type: CrudFieldType.number, required: true),
        CrudField(key: 'usage_limit', label: 'Usage Limit', type: CrudFieldType.number),
        CrudField(key: 'min_amount', label: 'Min Booking Amount', type: CrudFieldType.number),
        CrudField(key: 'expiry_date', label: 'Expiry Date', type: CrudFieldType.date),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Amenities - matches owner/amenities/index.blade.php
class AmenitiesScreen extends StatelessWidget {
  const AmenitiesScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Amenities', apiPath: 'owner/amenities', itemLabel: 'Amenity',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'icon', label: 'Icon'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Amenity Name', required: true),
        CrudField(key: 'icon', label: 'Icon Class', hint: 'las la-wifi'),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Complements - matches owner/complements/index.blade.php
class ComplementsScreen extends StatelessWidget {
  const ComplementsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Complements', apiPath: 'owner/complements', itemLabel: 'Complement',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Complement Name', required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Extra Services - matches owner/extra-services/index.blade.php
/// (already exists but adding here for completeness)
class ExtraServicesListScreen extends StatelessWidget {
  const ExtraServicesListScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Extra Services', apiPath: 'owner/extra-services', itemLabel: 'Service',
      columns: [
        CrudColumn(key: 'name', label: 'Name'),
        CrudColumn(key: 'cost', label: 'Cost'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'name', label: 'Service Name', required: true),
        CrudField(key: 'cost', label: 'Cost', type: CrudFieldType.number, required: true),
        CrudField(key: 'description', label: 'Description', type: CrudFieldType.textarea),
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, defaultValue: '1', options: [
          CrudOption(value: '1', label: 'Active'), CrudOption(value: '0', label: 'Inactive'),
        ]),
      ],
    );
  }
}

/// Support Tickets - matches owner/tickets/index.blade.php
class SupportTicketsScreen extends StatelessWidget {
  const SupportTicketsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Support Tickets', apiPath: 'owner/tickets', itemLabel: 'Ticket',
      nameKey: 'subject',
      columns: [
        CrudColumn(key: 'ticket_id', label: 'Ticket #'),
        CrudColumn(key: 'subject', label: 'Subject'),
        CrudColumn(key: 'priority', label: 'Priority'),
        CrudColumn(key: 'status', label: 'Status'),
        CrudColumn(key: 'created_at', label: 'Date'),
      ],
      formFields: [
        CrudField(key: 'subject', label: 'Subject', required: true),
        CrudField(key: 'message', label: 'Message', type: CrudFieldType.textarea, required: true),
        CrudField(key: 'priority', label: 'Priority', type: CrudFieldType.dropdown, defaultValue: 'medium', options: [
          CrudOption(value: 'low', label: 'Low'),
          CrudOption(value: 'medium', label: 'Medium'),
          CrudOption(value: 'high', label: 'High'),
        ]),
      ],
    );
  }
}

/// Notifications - matches owner/notifications/index.blade.php
class NotificationsScreen extends StatelessWidget {
  const NotificationsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Notifications', apiPath: 'owner/notifications', itemLabel: 'Notification',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'title',
      columns: [
        CrudColumn(key: 'title', label: 'Title'),
        CrudColumn(key: 'message', label: 'Message'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'created_at', label: 'Date'),
        CrudColumn(key: 'read_at', label: 'Read'),
      ],
      formFields: [],
    );
  }
}

/// Activity Log - matches owner/activity/index.blade.php
class ActivityLogScreen extends StatelessWidget {
  const ActivityLogScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Activity Log', apiPath: 'owner/activity-log', itemLabel: 'Log',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'action',
      columns: [
        CrudColumn(key: 'action', label: 'Action'),
        CrudColumn(key: 'user', label: 'User'),
        CrudColumn(key: 'description', label: 'Description'),
        CrudColumn(key: 'created_at', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

// ─── Reports ─── (matches owner/reports/*.blade.php)

class ReportBookingsScreen extends StatelessWidget {
  const ReportBookingsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Bookings Report', apiPath: 'owner/reports/bookings', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_type', label: 'Room Type'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
        CrudColumn(key: 'total_amount', label: 'Total'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

class ReportBookingActionsScreen extends StatelessWidget {
  const ReportBookingActionsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Booking Actions', apiPath: 'owner/reports/actions', itemLabel: 'Action',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'action', label: 'Action'),
        CrudColumn(key: 'performed_by', label: 'By'),
        CrudColumn(key: 'created_at', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

class ReportTransactionsScreen extends StatelessWidget {
  const ReportTransactionsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Transactions', apiPath: 'owner/reports/transactions', itemLabel: 'Transaction',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'trx',
      columns: [
        CrudColumn(key: 'trx', label: 'TRX'),
        CrudColumn(key: 'booking_number', label: 'Booking'),
        CrudColumn(key: 'amount', label: 'Amount'),
        CrudColumn(key: 'type', label: 'Type'),
        CrudColumn(key: 'created_at', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

class ReportReceivedPaymentsScreen extends StatelessWidget {
  const ReportReceivedPaymentsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Received Payments', apiPath: 'owner/reports/received', itemLabel: 'Payment',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'amount', label: 'Amount'),
        CrudColumn(key: 'method', label: 'Method'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

class ReportReturnedPaymentsScreen extends StatelessWidget {
  const ReportReturnedPaymentsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Returned Payments', apiPath: 'owner/reports/returned', itemLabel: 'Payment',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'amount', label: 'Amount'),
        CrudColumn(key: 'reason', label: 'Reason'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

class ReportLateCheckoutsScreen extends StatelessWidget {
  const ReportLateCheckoutsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Late Checkouts', apiPath: 'owner/reports/late', itemLabel: 'Checkout',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'expected_checkout', label: 'Expected'),
        CrudColumn(key: 'actual_checkout', label: 'Actual'),
        CrudColumn(key: 'extra_charge', label: 'Extra Charge'),
      ],
      formFields: [],
    );
  }
}

class ReportWaivedAmountsScreen extends StatelessWidget {
  const ReportWaivedAmountsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Waived Amounts', apiPath: 'owner/reports/waived', itemLabel: 'Waiver',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'waived_amount', label: 'Waived'),
        CrudColumn(key: 'reason', label: 'Reason'),
        CrudColumn(key: 'date', label: 'Date'),
      ],
      formFields: [],
    );
  }
}

class ReportLoyaltyTrackingScreen extends StatelessWidget {
  const ReportLoyaltyTrackingScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Loyalty Tracking', apiPath: 'owner/reports/loyalty', itemLabel: 'Log',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'guest_name',
      columns: [
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'points', label: 'Points'),
        CrudColumn(key: 'total_bookings', label: 'Bookings'),
        CrudColumn(key: 'total_spent', label: 'Total Spent'),
      ],
      formFields: [],
    );
  }
}

class ReportEmailDetailsScreen extends StatelessWidget {
  const ReportEmailDetailsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Email Details', apiPath: 'owner/reports/email-details', itemLabel: 'Email',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'subject',
      columns: [
        CrudColumn(key: 'subject', label: 'Subject'),
        CrudColumn(key: 'to', label: 'To'),
        CrudColumn(key: 'sent_at', label: 'Sent'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

class ReportAggregatedScreen extends StatelessWidget {
  const ReportAggregatedScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Aggregated Overview', apiPath: 'owner/reports/aggregated', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'metric',
      columns: [
        CrudColumn(key: 'metric', label: 'Metric'),
        CrudColumn(key: 'value', label: 'Value'),
        CrudColumn(key: 'period', label: 'Period'),
      ],
      formFields: [],
    );
  }
}

class ReportHotelComparisonScreen extends StatelessWidget {
  const ReportHotelComparisonScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Hotel Comparison', apiPath: 'owner/reports/comparison', itemLabel: 'Report',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'hotel_name',
      columns: [
        CrudColumn(key: 'hotel_name', label: 'Hotel'),
        CrudColumn(key: 'total_bookings', label: 'Bookings'),
        CrudColumn(key: 'revenue', label: 'Revenue'),
        CrudColumn(key: 'occupancy', label: 'Occupancy %'),
      ],
      formFields: [],
    );
  }
}

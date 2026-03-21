import 'package:flutter/material.dart';
import 'package:hotel_app/core/widgets/crud_list_screen.dart';

// ─── Booking sub-pages ─── (matches owner/booking/*.blade.php)

/// Booking Requests - matches owner/booking/requests.blade.php
class BookingRequestsScreen extends StatelessWidget {
  const BookingRequestsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Booking Requests', apiPath: 'owner/bookings/requests', itemLabel: 'Request',
      canAdd: false, canDelete: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_type', label: 'Room Type'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [
        CrudField(key: 'status', label: 'Status', type: CrudFieldType.dropdown, options: [
          CrudOption(value: 'approved', label: 'Approve'),
          CrudOption(value: 'rejected', label: 'Reject'),
        ]),
      ],
    );
  }
}

/// Today's Booked - matches owner/booking/todays-booked.blade.php
class TodaysBookedScreen extends StatelessWidget {
  const TodaysBookedScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: "Today's Booked", apiPath: 'owner/bookings/todays-booked', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

/// Today's Check-in - matches owner/booking/todays-checkin.blade.php
class TodaysCheckinScreen extends StatelessWidget {
  const TodaysCheckinScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: "Today's Check-in", apiPath: 'owner/bookings/todays-checkin', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'expected_checkin', label: 'Expected'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

/// Today's Check-out - matches owner/booking/todays-checkout.blade.php
class TodaysCheckoutScreen extends StatelessWidget {
  const TodaysCheckoutScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: "Today's Check-out", apiPath: 'owner/bookings/todays-checkout', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'expected_checkout', label: 'Expected'),
        CrudColumn(key: 'status', label: 'Status'),
      ],
      formFields: [],
    );
  }
}

/// Pending Check-ins - matches owner/booking/pending-checkin.blade.php
class PendingCheckinsScreen extends StatelessWidget {
  const PendingCheckinsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Pending Check-ins', apiPath: 'owner/bookings/pending-checkin', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
      ],
      formFields: [],
    );
  }
}

/// Delayed Checkouts - matches owner/booking/delayed-checkouts.blade.php
class DelayedCheckoutsScreen extends StatelessWidget {
  const DelayedCheckoutsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Delayed Checkouts', apiPath: 'owner/bookings/delayed', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'expected_checkout', label: 'Expected'),
        CrudColumn(key: 'days_delayed', label: 'Days Delayed'),
      ],
      formFields: [],
    );
  }
}

/// Upcoming Bookings - matches owner/booking/upcoming.blade.php
class UpcomingBookingsScreen extends StatelessWidget {
  const UpcomingBookingsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Upcoming Bookings', apiPath: 'owner/bookings/upcoming', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_type', label: 'Room Type'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
        CrudColumn(key: 'total_amount', label: 'Amount'),
      ],
      formFields: [],
    );
  }
}

/// Late Checkouts - matches owner/booking/late-checkouts.blade.php
class LateCheckoutsScreen extends StatelessWidget {
  const LateCheckoutsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Late Checkouts', apiPath: 'owner/bookings/late', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'expected_checkout', label: 'Expected'),
        CrudColumn(key: 'extra_charge', label: 'Extra Charge'),
      ],
      formFields: [],
    );
  }
}

/// Waivers - matches owner/booking/waivers.blade.php
class BookingWaiversScreen extends StatelessWidget {
  const BookingWaiversScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Waivers', apiPath: 'owner/bookings/waivers', itemLabel: 'Waiver',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'original_amount', label: 'Original'),
        CrudColumn(key: 'waived_amount', label: 'Waived'),
        CrudColumn(key: 'reason', label: 'Reason'),
      ],
      formFields: [],
    );
  }
}

/// Cancelled Bookings - matches owner/booking/cancelled.blade.php
class CancelledBookingsScreen extends StatelessWidget {
  const CancelledBookingsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Cancelled Bookings', apiPath: 'owner/bookings/cancelled', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_type', label: 'Room Type'),
        CrudColumn(key: 'cancelled_at', label: 'Cancelled'),
        CrudColumn(key: 'cancellation_fee', label: 'Fee'),
      ],
      formFields: [],
    );
  }
}

/// Checked Out Bookings - matches owner/booking/checked-out.blade.php
class CheckedOutBookingsScreen extends StatelessWidget {
  const CheckedOutBookingsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'Checked Out', apiPath: 'owner/bookings/checked-out', itemLabel: 'Booking',
      canAdd: false, canDelete: false, canEdit: false, nameKey: 'booking_number',
      columns: [
        CrudColumn(key: 'booking_number', label: 'Booking #'),
        CrudColumn(key: 'guest_name', label: 'Guest'),
        CrudColumn(key: 'room_number', label: 'Room'),
        CrudColumn(key: 'check_in', label: 'Check In'),
        CrudColumn(key: 'check_out', label: 'Check Out'),
        CrudColumn(key: 'total_amount', label: 'Total'),
      ],
      formFields: [],
    );
  }
}

/// All Bookings - matches owner/booking/all.blade.php
class AllBookingsScreen extends StatelessWidget {
  const AllBookingsScreen({super.key});
  @override
  Widget build(BuildContext context) {
    return const CrudListScreen(
      title: 'All Bookings', apiPath: 'owner/bookings', itemLabel: 'Booking',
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

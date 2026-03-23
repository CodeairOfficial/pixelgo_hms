import 'dart:io';

void main() async {
  final missingScreens = [
    // Top level
    {'name': 'HowToUseScreen', 'path': 'how_to_use/screens/how_to_use_screen.dart', 'route': 'How to Use', 'group': ''},
    
    // Booking Group
    {'name': 'AdditionalFeaturesScreen', 'path': 'bookings/screens/additional_features_screen.dart', 'route': 'Additional Features', 'group': 'Booking'},
    {'name': 'BookRoomScreen', 'path': 'bookings/screens/book_room_screen.dart', 'route': 'Book Room', 'group': 'Booking'},
    {'name': 'AddServiceScreen', 'path': 'bookings/screens/add_service_screen.dart', 'route': 'Add Service', 'group': 'Booking'},

    // Acknowledgement Group
    {'name': 'BookingRequestsScreen', 'path': 'acknowledgement/screens/booking_requests_screen.dart', 'route': 'Booking Requests', 'group': 'Acknowledgement'},
    {'name': 'TodaysBookedScreen', 'path': 'acknowledgement/screens/todays_booked_screen.dart', 'route': 'Todays Booked', 'group': 'Acknowledgement'},
    {'name': 'TodaysCheckinScreen', 'path': 'acknowledgement/screens/todays_checkin_screen.dart', 'route': 'Todays Checkin', 'group': 'Acknowledgement'},
    {'name': 'PendingCheckInsScreen', 'path': 'acknowledgement/screens/pending_checkins_screen.dart', 'route': 'Pending Check-Ins', 'group': 'Acknowledgement'},
    {'name': 'TodaysCheckoutScreen', 'path': 'acknowledgement/screens/todays_checkout_screen.dart', 'route': 'Todays Checkout', 'group': 'Acknowledgement'},
    {'name': 'DelayedCheckoutsScreen', 'path': 'acknowledgement/screens/delayed_checkouts_screen.dart', 'route': 'Delayed Checkouts', 'group': 'Acknowledgement'},
    {'name': 'UpcomingCheckInsScreen', 'path': 'acknowledgement/screens/upcoming_checkins_screen.dart', 'route': 'Upcoming Check-Ins', 'group': 'Acknowledgement'},
    {'name': 'UpcomingCheckoutsScreen', 'path': 'acknowledgement/screens/upcoming_checkouts_screen.dart', 'route': 'Upcoming Checkouts', 'group': 'Acknowledgement'},
  ];

  final basePath = 'e:/hotel/hotel-app/lib/features/owner';

  for (var screen in missingScreens) {
    final path = screen['path']!;
    final name = screen['name']!;
    final route = screen['route']!;
    final file = File('$basePath/$path');
    await file.create(recursive: true);
    await file.writeAsString('''import 'package:flutter/material.dart';

class $name extends StatelessWidget {
  const $name({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.build, size: 64, color: Colors.grey),
            const SizedBox(height: 16),
            const Text(
              '$route',
              style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text(
              'This view is currently under development.',
              style: TextStyle(color: Colors.grey),
            ),
          ],
        ),
      ),
    );
  }
}
''');
  }
  print('Generated \${missingScreens.length} missing screens.');
}
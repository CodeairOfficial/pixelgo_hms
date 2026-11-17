import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/services/deep_link_service.dart';
import 'package:shared_core/core/utils/marketplace_accessibility.dart';
import 'package:shared_core/core/widgets/marketplace_action_button.dart';

/// A1/A6: dedicated booking confirmation screen with the real booking
/// number. Reached from the booking flow and from deep links
/// (pixelgo://booking/<number> -> /guest/booking/<number>).
/// The number shown is the one the server returned when the booking
/// was created — never a placeholder.
class BookingConfirmationScreen extends StatelessWidget {
  final String bookingNumber;
  final Map<String, dynamic> summary;

  const BookingConfirmationScreen({
    super.key,
    required this.bookingNumber,
    this.summary = const {},
  });

  @override
  Widget build(BuildContext context) {
    final hotelName = summary['hotel_name']?.toString() ?? 'Your stay';
    final roomType = summary['room_type_name']?.toString();
    final checkIn = summary['check_in']?.toString();
    final checkOut = summary['check_out']?.toString();
    final nights = summary['nights']?.toString();
    final total = summary['total_amount']?.toString();
    final deepLink = DeepLinkService.bookingLink(bookingNumber);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Booking confirmed'),
        backgroundColor: MarketplaceAccessibility.ink,
        foregroundColor: Colors.white,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Semantics(
              label: 'Booking confirmed. Booking number $bookingNumber',
              child: Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: MarketplaceAccessibility.ink,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Column(
                  children: [
                    const Icon(Icons.check_circle,
                        color: MarketplaceAccessibility.mistralOrange,
                        size: 56,
                        semanticLabel: 'Confirmed'),
                    const SizedBox(height: 12),
                    const Text(
                      'Booking confirmed',
                      style: TextStyle(
                          color: Colors.white,
                          fontSize: 22,
                          fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 8),
                    SelectableText(
                      bookingNumber,
                      style: const TextStyle(
                          color: Colors.white,
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          letterSpacing: 1.2),
                      textAlign: TextAlign.center,
                    ),
                    const SizedBox(height: 4),
                    const Text(
                      'Show this number at check-in',
                      style: TextStyle(color: MistralColors.muted, fontSize: 13),
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 20),
            _row('Property', hotelName),
            if (roomType != null) _row('Room', roomType),
            if (checkIn != null) _row('Check-in', checkIn),
            if (checkOut != null) _row('Check-out', checkOut),
            if (nights != null) _row('Nights', nights),
            if (total != null)
              _row('Total', '₹$total', isTotal: true),
            const SizedBox(height: 20),
            Semantics(
              button: true,
              label: 'Copy booking deep link',
              child: OutlinedButton.icon(
                onPressed: () async {
                  await Clipboard.setData(ClipboardData(text: deepLink));
                  if (context.mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      const SnackBar(
                          content: Text('Booking link copied')),
                    );
                  }
                },
                icon: const Icon(Icons.link),
                label: const Text('Copy booking link'),
                style: OutlinedButton.styleFrom(
                  minimumSize: const Size.fromHeight(
                      MarketplaceAccessibility.minTapTarget),
                ),
              ),
            ),
            const SizedBox(height: 12),
            MarketplaceActionButton(
              label: 'View my bookings',
              semanticLabel: 'View my bookings',
              onPressed: () => context.go('/guest/bookings'),
            ),
            const SizedBox(height: 12),
            MarketplaceActionButton(
              label: 'Keep exploring',
              semanticLabel: 'Keep exploring properties',
              isPrimary: false,
              onPressed: () => context.go('/discover'),
            ),
          ],
        ),
      ),
    );
  }

  Widget _row(String label, String value, {bool isTotal = false}) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 12),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(label,
              style: TextStyle(
                  color: MistralColors.ink2, fontSize: isTotal ? 16 : 14)),
          Flexible(
            child: Text(value,
                textAlign: TextAlign.right,
                style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: isTotal ? 18 : 15,
                    color: MarketplaceAccessibility.ink)),
          ),
        ],
      ),
    );
  }
}

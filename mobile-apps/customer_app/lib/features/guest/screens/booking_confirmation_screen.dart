import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/services/deep_link_service.dart';
import 'package:shared_core/core/utils/marketplace_accessibility.dart';
import 'package:shared_core/core/widgets/marketplace_action_button.dart';
import 'package:shared_core/core/widgets/state_widgets.dart';

/// A1/A6: dedicated booking confirmation screen with the real booking
/// number. Reached from the booking flow and from deep links
/// (pixelgo://booking/<number> -> /guest/booking/<number>).
///
/// S4-19: a typed or deep-linked number is NOT trusted on its face. When
/// the screen opens without a just-booked summary it verifies the number
/// against GET /api/bookings/verify/{number} and renders only what the
/// server confirms; an unknown number shows a not-found state instead of
/// a fake "Booking confirmed" page. When the booking flow passes a
/// summary (just booked), it renders that directly.
class BookingConfirmationScreen extends StatefulWidget {
  final String bookingNumber;
  final Map<String, dynamic> summary;

  const BookingConfirmationScreen({
    super.key,
    required this.bookingNumber,
    this.summary = const {},
  });

  @override
  State<BookingConfirmationScreen> createState() => _BookingConfirmationScreenState();
}

class _BookingConfirmationScreenState extends State<BookingConfirmationScreen> {
  bool _verifying = false;
  bool _notFound = false;
  String? _verifyError;
  Map<String, dynamic>? _verified;

  @override
  void initState() {
    super.initState();
    if (widget.summary.isEmpty) {
      _verify();
    }
  }

  Future<void> _verify() async {
    setState(() {
      _verifying = true;
      _notFound = false;
      _verifyError = null;
    });
    try {
      final res = await ApiClient().getPublic(
        'bookings/verify/${Uri.encodeComponent(widget.bookingNumber)}',
      );
      if (!mounted) return;
      final map = res is Map ? res : <String, dynamic>{};
      final data = map['data'] is Map ? Map<String, dynamic>.from(map['data'] as Map) : map;
      setState(() {
        _verified = data;
        _verifying = false;
      });
    } catch (e) {
      if (!mounted) return;
      final msg = e.toString();
      setState(() {
        _verifying = false;
        if (msg.contains('404') || msg.toLowerCase().contains('not found')) {
          _notFound = true;
        } else {
          _verifyError = msg.replaceFirst('Exception: ', '');
        }
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_verifying) {
      return Scaffold(
        appBar: AppBar(title: const Text('Booking')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }
    if (_notFound) {
      return Scaffold(
        appBar: AppBar(title: const Text('Booking')),
        body: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              const Icon(Icons.search_off_outlined, size: 56, color: MistralColors.muted),
              const SizedBox(height: 16),
              Text(
                'No booking found for ${widget.bookingNumber}',
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              const Text(
                'Check the booking number and try again, or look it up with the last name on the booking.',
                textAlign: TextAlign.center,
                style: TextStyle(color: MistralColors.muted),
              ),
              const SizedBox(height: 24),
              MarketplaceActionButton(
                label: 'Look up a booking',
                semanticLabel: 'Look up a booking',
                onPressed: () => context.push('/lookup-booking'),
              ),
              const SizedBox(height: 12),
              MarketplaceActionButton(
                label: 'View my bookings',
                semanticLabel: 'View my bookings',
                isPrimary: false,
                onPressed: () => context.go('/guest/bookings'),
              ),
            ],
          ),
        ),
      );
    }
    if (_verifyError != null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Booking')),
        body: Center(
          child: ErrorState(message: _verifyError!, onRetry: _verify),
        ),
      );
    }

    final summary = _verified ?? widget.summary;
    final hotelName = summary['hotel_name']?.toString() ?? 'Your stay';
    final roomType = summary['room_type_name']?.toString();
    final checkIn = summary['check_in']?.toString();
    final checkOut = summary['check_out']?.toString();
    final nights = summary['nights']?.toString();
    final total = summary['total_amount']?.toString();
    final status = summary['status']?.toString();
    final deepLink = DeepLinkService.bookingLink(widget.bookingNumber);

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
              label: 'Booking confirmed. Booking number ${widget.bookingNumber}',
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
                      widget.bookingNumber,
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
            if (status != null && status.isNotEmpty) _row('Status', status),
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

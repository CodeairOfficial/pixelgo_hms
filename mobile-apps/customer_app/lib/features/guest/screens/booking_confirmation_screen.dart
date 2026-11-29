import 'package:flutter/material.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:flutter/services.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/services/deep_link_service.dart';
import 'package:shared_core/core/widgets/astryx_components.dart';
import 'package:shared_core/core/widgets/state_widgets.dart';

/// Meta-grade dedicated booking confirmation screen with Astryx Design tokens.
/// Reached from the booking flow and deep links (pixelgo://booking/number).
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
      final data = map['data'] is Map ? Map<String, dynamic>.from(map['data'] as Map) : Map<String, dynamic>.from(map);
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
        backgroundColor: MistralColors.bg,
        appBar: AppBar(title: const Text('Verifying Booking')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }
    if (_notFound) {
      return Scaffold(
        backgroundColor: MistralColors.bg,
        appBar: AppBar(title: const Text('Booking Status')),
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
                style: MistralType.screen,
              ),
              const SizedBox(height: 8),
              const Text(
                'Please double-check your booking reference number or look through your past bookings.',
                textAlign: TextAlign.center,
                style: MistralType.body,
              ),
              const SizedBox(height: 24),
              AstryxButton(
                label: 'View My Bookings',
                onPressed: () => context.go('/guest/bookings'),
              ),
            ],
          ),
        ),
      );
    }
    if (_verifyError != null) {
      return Scaffold(
        backgroundColor: MistralColors.bg,
        appBar: AppBar(title: const Text('Booking Details')),
        body: Center(
          child: ErrorState(message: _verifyError!, onRetry: _verify),
        ),
      );
    }

    final summary = _verified ?? widget.summary;
    final hotelName = summary['hotel_name']?.toString() ?? 'Your Stay';
    final roomType = summary['room_type_name']?.toString() ?? 'Room';
    final checkIn = summary['check_in']?.toString() ?? '';
    final checkOut = summary['check_out']?.toString() ?? '';
    final nights = summary['nights']?.toString() ?? '1';
    final total = summary['total_amount']?.toString() ?? '0';
    final status = summary['status']?.toString() ?? 'Confirmed';
    final deepLink = DeepLinkService.bookingLink(widget.bookingNumber);

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: const Text('Booking Confirmed'),
        backgroundColor: MistralColors.bg,
        elevation: 0,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            // Meta-grade Pass Hero
            AstryxCard(
              padding: EdgeInsets.zero,
              child: Column(
                children: [
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 24),
                    decoration: const BoxDecoration(
                      color: MistralColors.steel950,
                      borderRadius: BorderRadius.vertical(top: Radius.circular(MistralRadius.card)),
                    ),
                    child: Column(
                      children: [
                        Container(
                          padding: const EdgeInsets.all(12),
                          decoration: BoxDecoration(
                            color: MistralColors.orange.withValues(alpha: 0.15),
                            shape: BoxShape.circle,
                          ),
                          child: const Icon(
                            Icons.check_circle_rounded,
                            color: MistralColors.orange,
                            size: 48,
                          ),
                        ),
                        const SizedBox(height: 14),
                        const Text(
                          'Booking Confirmed!',
                          style: TextStyle(
                            fontFamily: 'packages/shared_core/Inter Tight',
                            fontSize: 22,
                            fontWeight: FontWeight.w700,
                            color: Colors.white,
                          ),
                        ),
                        const SizedBox(height: 6),
                        SelectableText(
                          widget.bookingNumber,
                          style: const TextStyle(
                            fontFamily: 'packages/shared_core/Space Mono',
                            fontSize: 20,
                            fontWeight: FontWeight.w700,
                            color: MistralColors.orange,
                            letterSpacing: 1.2,
                          ),
                          textAlign: TextAlign.center,
                        ),
                        const SizedBox(height: 6),
                        const Text(
                          'Show this confirmation number upon arrival',
                          style: TextStyle(
                            fontFamily: 'packages/shared_core/Inter',
                            color: MistralColors.muted,
                            fontSize: 12.5,
                          ),
                        ),
                      ],
                    ),
                  ),

                  // Detail rows in Astryx Card
                  Padding(
                    padding: const EdgeInsets.all(18),
                    child: Column(
                      children: [
                        _infoRow('Property', hotelName, isBold: true),
                        const Divider(height: 16, color: MistralColors.line),
                        _infoRow('Room Type', roomType),
                        const Divider(height: 16, color: MistralColors.line),
                        _infoRow('Status', status.toUpperCase(), isStatus: true),
                        const Divider(height: 16, color: MistralColors.line),
                        if (checkIn.isNotEmpty) ...[
                          _infoRow('Check-in', checkIn),
                          const Divider(height: 16, color: MistralColors.line),
                        ],
                        if (checkOut.isNotEmpty) ...[
                          _infoRow('Check-out', checkOut),
                          const Divider(height: 16, color: MistralColors.line),
                        ],
                        _infoRow('Duration', '$nights night(s)'),
                        const Divider(height: 16, color: MistralColors.line),
                        _infoRow('Total Paid', '₹$total', isTotal: true),
                      ],
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 20),

            // Secondary Actions
            AstryxButton(
              label: 'Copy Booking Link',
              icon: Icons.link_rounded,
              variant: AstryxButtonVariant.outline,
              onPressed: () async {
                await Clipboard.setData(ClipboardData(text: deepLink));
                if (context.mounted) {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Booking reference link copied to clipboard')),
                  );
                }
              },
            ),
            const SizedBox(height: 12),
            AstryxButton(
              label: 'View in My Bookings',
              icon: Icons.confirmation_number_outlined,
              variant: AstryxButtonVariant.primary,
              onPressed: () => context.go('/guest/bookings'),
            ),
            const SizedBox(height: 12),
            AstryxButton(
              label: 'Keep Exploring',
              icon: Icons.explore_outlined,
              variant: AstryxButtonVariant.ghost,
              onPressed: () => context.go('/discover'),
            ),
          ],
        ),
      ),
    );
  }

  Widget _infoRow(String label, String value, {bool isTotal = false, bool isBold = false, bool isStatus = false}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: MistralType.caption.copyWith(
            fontSize: isTotal ? 14 : 13,
            fontWeight: isTotal ? FontWeight.w600 : FontWeight.w400,
            color: isTotal ? MistralColors.ink : MistralColors.muted,
          ),
        ),
        if (isStatus)
          const AstryxStatusBadge(
            label: 'CONFIRMED',
            variant: AstryxStatusVariant.success,
            isDense: true,
          )
        else
          Flexible(
            child: Text(
              value,
              textAlign: TextAlign.right,
              style: isTotal
                  ? MistralType.mono.copyWith(
                      fontSize: 18,
                      fontWeight: FontWeight.w700,
                      color: MistralColors.orange,
                    )
                  : TextStyle(
                      fontFamily: isBold ? 'packages/shared_core/Inter Tight' : 'packages/shared_core/Inter',
                      fontSize: isBold ? 15 : 13.5,
                      fontWeight: isBold ? FontWeight.w700 : FontWeight.w500,
                      color: MistralColors.ink,
                    ),
            ),
          ),
      ],
    );
  }
}

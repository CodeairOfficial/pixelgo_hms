import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../providers/booking_lookup_provider.dart';
import '../../providers/discovery_provider.dart';

/// My Stay — the active-booking dashboard (S4-03/S4-09/S4-21/S4-36/S4-41).
///
/// Every value comes from the active booking map or a live endpoint:
/// status is derived from the real status + dates (never hardcoded
/// "Checked In"), rows with no server value are omitted (no 'Standard
/// Room' / 'TBD' inventions), loyalty points come from
/// GET /api/v1/user/loyalty, and every quick action opens a real screen:
/// Room Service / Restaurant Menu -> in-stay order (charge-to-room),
/// Digital Key -> the digital-key screen, Loyalty -> loyalty screen,
/// Hotel Info -> the property detail (when the booking names a property),
/// Call Reception -> tel: with an honest fallback when no dialer exists.
/// Folio is fetched from GET /api/v1/user/bookings/{id}/folio.
class MyStayScreen extends StatefulWidget {
  const MyStayScreen({super.key});

  @override
  State<MyStayScreen> createState() => _MyStayScreenState();
}

class _MyStayScreenState extends State<MyStayScreen> {
  int? _loyaltyPoints;
  bool _loyaltyFailed = false;

  @override
  void initState() {
    super.initState();
    _loadLoyalty();
  }

  Future<void> _loadLoyalty() async {
    try {
      final res = await ApiClient().getRaw('/api/v1/user/loyalty');
      if (!mounted) return;
      final map = res is Map ? res : <String, dynamic>{};
      final data = map['data'] is Map ? map['data'] as Map : map;
      final points = data['available_points'] ?? data['total_points'];
      setState(() => _loyaltyPoints = (points as num?)?.toInt());
    } on UnauthorizedException {
      // Logged-out guest: no loyalty to show; handled by the login gate.
      if (mounted) setState(() => _loyaltyFailed = true);
    } catch (_) {
      if (mounted) setState(() => _loyaltyFailed = true);
    }
  }

  // S4-21: derive the stay status from the real booking status + dates.
  String _stayStatus(Map<String, dynamic> booking) {
    final raw = (booking['status']?.toString() ?? '').toLowerCase();
    if (raw == 'cancelled' || raw == 'canceled') return 'Cancelled';
    if (raw == 'completed' || raw == 'checked_out' || raw == 'checked-out') {
      return 'Completed';
    }
    final checkIn = DateTime.tryParse(booking['check_in']?.toString() ?? '');
    final checkOut = DateTime.tryParse(booking['check_out']?.toString() ?? '');
    final today = DateTime(DateTime.now().year, DateTime.now().month, DateTime.now().day);
    if (raw == 'checked_in' || raw == 'checked-in') return 'Checked In';
    if (checkIn != null && checkOut != null) {
      if (!today.isBefore(checkIn) && today.isBefore(checkOut)) return 'Checked In';
      if (today.isAfter(checkOut) || today.isAtSameMomentAs(checkOut)) return 'Completed';
      return 'Upcoming';
    }
    if (raw.isNotEmpty) {
      return raw.replaceAll('_', ' ').replaceFirstMapped(
            RegExp(r'^.'),
            (m) => m.group(0)!.toUpperCase(),
          );
    }
    return 'Booked';
  }

  // S4-36: email the hotel only when a real address exists; when the
  // device has no mail app, say so instead of a silent no-op.
  Future<void> _emailHotel(String? email) async {
    if (email == null || email.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No email address is listed for this stay.')),
      );
      return;
    }
    final uri = Uri(scheme: 'mailto', path: email.trim());
    final ok = await canLaunchUrl(uri);
    if (!ok || !await launchUrl(uri)) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('No email app is available on this device. Hotel email: $email')),
        );
      }
    }
  }

  // S4-36: call the hotel only when a real phone number exists; when the
  // device has no dialer, say so instead of a silent no-op.
  Future<void> _callReception(String? phone) async {
    if (phone == null || phone.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('No reception number is listed for this stay.')),
      );
      return;
    }
    final uri = Uri(scheme: 'tel', path: phone.trim());
    final ok = await canLaunchUrl(uri);
    if (!ok || !await launchUrl(uri)) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Cannot place calls on this device. Reception: $phone')),
        );
      }
    }
  }

  Future<void> _showFolio(int bookingId) async {
    try {
      final folio = await context.read<DiscoveryProvider>().fetchFolio(bookingId);
      if (!mounted) return;
      final lines = (folio['folio_lines'] as List?) ?? const [];
      final due = (folio['due_amount'] as num?)?.toDouble();
      final total = (folio['folio_total'] as num?)?.toDouble();
      final paid = (folio['paid_amount'] as num?)?.toDouble();
      await showModalBottomSheet(
        context: context,
        isScrollControlled: true,
        builder: (ctx) => DraggableScrollableSheet(
          expand: false,
          builder: (ctx, controller) => ListView(
            controller: controller,
            padding: const EdgeInsets.all(20),
            children: [
              Text('Your folio', style: Theme.of(ctx).textTheme.titleLarge),
              const SizedBox(height: 12),
              if (lines.isEmpty)
                const Text('No charges posted to your folio yet.')
              else
                ...lines.map((l) {
                  final m = l is Map ? Map<String, dynamic>.from(l) : <String, dynamic>{};
                  return ListTile(
                    contentPadding: EdgeInsets.zero,
                    title: Text(m['description']?.toString() ?? m['label']?.toString() ?? 'Charge'),
                    trailing: Text('₹${(m['amount'] as num?)?.toStringAsFixed(0) ?? '—'}'),
                  );
                }),
              const Divider(),
              if (total != null) _folioRow('Total', total),
              if (paid != null) _folioRow('Paid', paid),
              if (due != null) _folioRow('Balance due', due),
            ],
          ),
        ),
      );
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Could not load folio: ${e.toString().replaceFirst('Exception: ', '')}')),
      );
    }
  }

  Widget _folioRow(String label, double value) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(label, style: const TextStyle(fontWeight: FontWeight.w600)),
            Text('₹${value.toStringAsFixed(0)}'),
          ],
        ),
      );

  void _requireLogin(VoidCallback action) {
    if (context.read<AuthProvider>().isAuthenticated) {
      action();
    } else {
      context.push('/login');
    }
  }

  @override
  Widget build(BuildContext context) {
    final booking = context.watch<BookingLookupProvider>().activeBooking;

    if (booking == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('My Stay')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(32),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.hotel_outlined, size: 64, color: MistralColors.muted),
                const SizedBox(height: 16),
                Text('No active booking', style: Theme.of(context).textTheme.titleLarge),
                const SizedBox(height: 8),
                const Text(
                  'Look up a booking by its number to make it your active stay.',
                  textAlign: TextAlign.center,
                ),
                const SizedBox(height: 24),
                ElevatedButton.icon(
                  icon: const Icon(Icons.search),
                  label: const Text('Look up a booking'),
                  onPressed: () => context.push('/lookup-booking'),
                ),
              ],
            ),
          ),
        ),
      );
    }

    final propertyName = booking['hotel_name']?.toString() ??
        booking['property_name']?.toString() ??
        booking['outlet_name']?.toString();
    final bookingNumber = booking['booking_number']?.toString() ?? '';
    final guestName = booking['guest_name']?.toString() ?? booking['name']?.toString();
    final roomType = booking['room_type']?.toString() ?? booking['room_type_name']?.toString();
    final roomNumber = booking['room_number']?.toString();
    final checkIn = booking['check_in']?.toString();
    final checkOut = booking['check_out']?.toString();
    final status = _stayStatus(booking);
    final numericId = (booking['id'] as num?)?.toInt();
    final outletId = (booking['outlet_id'] as num?)?.toInt();
    final hotelId = (booking['hotel_id'] as num?)?.toInt();
    final receptionPhone = booking['hotel_phone']?.toString() ?? booking['phone']?.toString();
    final owner = booking['owner'];
    final hotelInfo = booking['hotel'] ?? booking['hotel_info'];
    final hotelEmail = booking['hotel_email']?.toString() ??
        (owner is Map ? owner['email']?.toString() : null) ??
        (hotelInfo is Map ? hotelInfo['email']?.toString() : null);

    return Scaffold(
      appBar: AppBar(title: const Text('My Stay')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Expanded(
                        child: Text(
                          propertyName ?? (bookingNumber.isNotEmpty ? 'Booking #$bookingNumber' : 'Your stay'),
                          style: Theme.of(context).textTheme.titleLarge,
                        ),
                      ),
                      Chip(
                        label: Text(status),
                        backgroundColor: status == 'Checked In'
                            ? MistralColors.green.withValues(alpha: 0.15)
                            : MistralColors.surface,
                      ),
                    ],
                  ),
                  if (bookingNumber.isNotEmpty) ...[
                    const SizedBox(height: 4),
                    Text('Booking #$bookingNumber', style: const TextStyle(color: MistralColors.muted)),
                  ],
                  const SizedBox(height: 12),
                  if (guestName != null && guestName.isNotEmpty) _row('Guest', guestName),
                  if (checkIn != null && checkIn.isNotEmpty) _row('Check-in', checkIn.split('T').first),
                  if (checkOut != null && checkOut.isNotEmpty) _row('Check-out', checkOut.split('T').first),
                  if (roomType != null && roomType.isNotEmpty) _row('Room type', roomType),
                  if (roomNumber != null && roomNumber.isNotEmpty) _row('Room', roomNumber),
                  if (_loyaltyPoints != null)
                    _row('Loyalty points', _loyaltyPoints.toString())
                  else if (_loyaltyFailed)
                    _row('Loyalty points', '—'),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Text('Quick actions', style: Theme.of(context).textTheme.titleMedium),
          const SizedBox(height: 8),
          GridView.count(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            crossAxisCount: 3,
            mainAxisSpacing: 8,
            crossAxisSpacing: 8,
            childAspectRatio: 1.05,
            children: [
              _action(Icons.room_service_outlined, 'Room Service', () {
                _requireLogin(() => context.push('/guest/in-stay-order'));
              }),
              _action(Icons.restaurant_menu, 'Restaurant Menu', () {
                _requireLogin(() => context.push('/guest/in-stay-order'));
              }),
              _action(Icons.key_outlined, 'Digital Key', () {
                _requireLogin(() => context.push('/guest/digital-key'));
              }),
              _action(Icons.workspace_premium_outlined, 'Loyalty Points', () {
                context.push('/guest/loyalty');
              }),
              _action(
                Icons.info_outline,
                'Hotel Info',
                (outletId != null || hotelId != null)
                    ? () => context.push('/guest/hotel/${outletId ?? hotelId}')
                    : null,
              ),
              _action(Icons.call_outlined, 'Call Reception', () => _callReception(receptionPhone)),
              _action(Icons.email_outlined, 'Email Hotel', () => _emailHotel(hotelEmail)),
            ],
          ),
          if (numericId != null) ...[
            const SizedBox(height: 16),
            OutlinedButton.icon(
              icon: const Icon(Icons.receipt_long_outlined),
              label: const Text('View folio'),
              onPressed: () => _showFolio(numericId),
            ),
          ],
        ],
      ),
    );
  }

  Widget _row(String label, String value) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(label, style: const TextStyle(color: MistralColors.muted)),
            Flexible(child: Text(value, textAlign: TextAlign.right)),
          ],
        ),
      );

  Widget _action(IconData icon, String label, VoidCallback? onTap) => Card(
        child: InkWell(
          onTap: onTap,
          borderRadius: BorderRadius.circular(12),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Icon(icon, color: onTap == null ? MistralColors.muted : MistralColors.orange),
              const SizedBox(height: 8),
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 6),
                child: Text(
                  label,
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 12,
                    color: onTap == null ? MistralColors.muted : null,
                  ),
                ),
              ),
            ],
          ),
        ),
      );
}

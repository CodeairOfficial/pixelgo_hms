import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import 'package:go_router/go_router.dart';
import '../../providers/booking_lookup_provider.dart';

class LookupBookingScreen extends StatefulWidget {
  const LookupBookingScreen({super.key});

  @override
  State<LookupBookingScreen> createState() => _LookupBookingScreenState();
}

class _LookupBookingScreenState extends State<LookupBookingScreen> {
  final _bookingNumberController = TextEditingController();
  final _lastNameController = TextEditingController();
  final _formKey = GlobalKey<FormState>();

  @override
  void dispose() {
    _bookingNumberController.dispose();
    _lastNameController.dispose();
    super.dispose();
  }

  void _lookup() {
    if (!_formKey.currentState!.validate()) return;
    final provider = context.read<BookingLookupProvider>();
    provider.lookupBooking(
      bookingNumber: _bookingNumberController.text.trim(),
      lastName: _lastNameController.text.trim(),
    );
  }

  void _saveBooking(Map<String, dynamic> booking) {
    final provider = context.read<BookingLookupProvider>();
    provider.addToSavedBookings(booking);
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text('Booking added to My Bookings'),
        backgroundColor: MistralColors.green,
      ),
    );
  }

  void _setAsActive(Map<String, dynamic> booking) {
    final provider = context.read<BookingLookupProvider>();
    provider.setActiveBooking(booking);
    context.push('/guest/my-stay');
    ScaffoldMessenger.of(context).showSnackBar(
      const SnackBar(
        content: Text('Booking set as active. Opening your stay dashboard.'),
        backgroundColor: MistralColors.green,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<BookingLookupProvider>();
    final theme = Theme.of(context);
    final result = provider.lookupResult;

    return Scaffold(
      appBar: AppBar(
        title: const Text('Find My Booking'),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24),
        child: provider.isLoading
            ? const Center(
                child: Padding(
                  padding: EdgeInsets.only(top: 100),
                  child: Column(
                    children: [
                      CircularProgressIndicator(),
                      SizedBox(height: 16),
                      Text('Looking up your booking...'),
                    ],
                  ),
                ),
              )
            : result != null
                ? _buildResultView(result, provider, theme)
                : _buildSearchForm(provider, theme),
      ),
    );
  }

  Widget _buildSearchForm(
      BookingLookupProvider provider, ThemeData theme) {
    return Form(
      key: _formKey,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          const SizedBox(height: 40),
          Icon(
            Icons.search,
            size: 64,
            color: theme.colorScheme.primary.withOpacity(0.6),
          ),
          const SizedBox(height: 16),
          Text(
            'Enter your booking details',
            textAlign: TextAlign.center,
            style: theme.textTheme.headlineSmall?.copyWith(
              fontWeight: FontWeight.bold,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Find your booking by number and last name',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: theme.colorScheme.onSurfaceVariant,
            ),
          ),
          const SizedBox(height: 32),
          TextFormField(
            controller: _bookingNumberController,
            decoration: InputDecoration(
              labelText: 'Booking Number',
              hintText: 'e.g. PXG-0000123',
              prefixIcon: const Icon(Icons.confirmation_number),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
            textInputAction: TextInputAction.next,
            validator: (v) {
              if (v == null || v.trim().isEmpty) {
                return 'Please enter your booking number';
              }
              return null;
            },
          ),
          const SizedBox(height: 16),
          TextFormField(
            controller: _lastNameController,
            decoration: InputDecoration(
              labelText: 'Last Name',
              hintText: 'Enter the last name on the booking',
              prefixIcon: const Icon(Icons.person),
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12),
              ),
            ),
            textInputAction: TextInputAction.done,
            onFieldSubmitted: (_) => _lookup(),
            validator: (v) {
              if (v == null || v.trim().isEmpty) {
                return 'Please enter the last name';
              }
              return null;
            },
          ),
          if (provider.error != null) ...[
            const SizedBox(height: 16),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: MistralColors.red.withOpacity(0.08),
                borderRadius: BorderRadius.circular(10),
              ),
              child: Row(
                children: [
                  const Icon(Icons.error_outline, color: MistralColors.red, size: 20),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Text(
                      provider.error!,
                      style: const TextStyle(color: MistralColors.red, fontSize: 13),
                    ),
                  ),
                ],
              ),
            ),
          ],
          const SizedBox(height: 24),
          FilledButton.icon(
            onPressed: _lookup,
            icon: const Icon(Icons.search),
            label: const Text('Find My Booking'),
            style: FilledButton.styleFrom(
              minimumSize: const Size(double.infinity, 52),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          ),
          const SizedBox(height: 16),
          Text(
            'Tip: You can find your Booking Number in your confirmation email or SMS.',
            textAlign: TextAlign.center,
            style: TextStyle(
              color: theme.colorScheme.onSurfaceVariant,
              fontSize: 12,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildResultView(Map<String, dynamic> booking,
      BookingLookupProvider provider, ThemeData theme) {
    final number = booking['booking_number']?.toString() ?? 'N/A';
    final status = booking['status']?.toString() ?? 'N/A';
    final checkIn = booking['check_in']?.toString() ?? '';
    final checkOut = booking['check_out']?.toString() ?? '';
    final totalAmount = booking['total_amount']?.toString() ?? 'N/A';
    final hotelName = _extractHotelName(booking);
    final roomType = booking['room_type']?.toString() ??
        booking['room_type_name']?.toString() ?? 'N/A';
    final guestName = booking['guest_name']?.toString() ??
        '${booking['first_name'] ?? booking['firstname'] ?? ''} ${booking['last_name'] ?? booking['lastname'] ?? ''}';
    final isSaved = provider.isBookingSaved(number);
    final isActive = provider.activeBooking?['booking_number']?.toString() == number;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        const SizedBox(height: 16),
        Container(
          padding: const EdgeInsets.all(24),
          decoration: BoxDecoration(
            color: theme.colorScheme.primaryContainer.withOpacity(0.3),
            borderRadius: BorderRadius.circular(20),
          ),
          child: Column(
            children: [
              Icon(
                Icons.check_circle,
                size: 48,
                color: MistralColors.mint,
              ),
              const SizedBox(height: 12),
              Text(
                'Booking Found!',
                style: theme.textTheme.headlineSmall?.copyWith(
                  fontWeight: FontWeight.bold,
                ),
              ),
              const SizedBox(height: 4),
              Text(
                'Booking #$number',
                style: TextStyle(color: theme.colorScheme.onSurfaceVariant),
              ),
            ],
          ),
        ),
        const SizedBox(height: 24),
        _detailRow('Status', status.toUpperCase(), theme,
            valueColor: _statusColor(status)),
        const Divider(height: 20),
        if (hotelName.isNotEmpty)
          _detailRow('Hotel', hotelName, theme),
        if (guestName.trim().isNotEmpty) _detailRow('Guest', guestName.trim(), theme),
        _detailRow('Room Type', roomType, theme),
        if (checkIn.isNotEmpty) _detailRow('Check-in', _formatDate(checkIn), theme),
        if (checkOut.isNotEmpty)
          _detailRow('Check-out', _formatDate(checkOut), theme),
        _detailRow('Total Amount', '₹$totalAmount', theme,
            valueStyle: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
        const SizedBox(height: 24),
        if (!isActive)
          FilledButton.icon(
            onPressed: () => _setAsActive(booking),
            icon: const Icon(Icons.hotel),
            label: const Text('View Stay Dashboard'),
            style: FilledButton.styleFrom(
              minimumSize: const Size(double.infinity, 50),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          ),
        if (isActive) ...[
          FilledButton.tonalIcon(
            onPressed: () {
              context.push('/guest/my-stay');
            },
            icon: const Icon(Icons.meeting_room),
            label: const Text('Stay Dashboard'),
            style: FilledButton.styleFrom(
              minimumSize: const Size(double.infinity, 50),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          ),
          const SizedBox(height: 10),
          OutlinedButton.icon(
            onPressed: () => provider.setActiveBooking(null),
            icon: const Icon(Icons.clear),
            label: const Text('Remove Active Booking'),
            style: OutlinedButton.styleFrom(
              minimumSize: const Size(double.infinity, 50),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          ),
        ],
        const SizedBox(height: 10),
        if (!isSaved)
          OutlinedButton.icon(
            onPressed: () => _saveBooking(booking),
            icon: const Icon(Icons.bookmark_add_outlined),
            label: const Text('Add to Bookings'),
            style: OutlinedButton.styleFrom(
              minimumSize: const Size(double.infinity, 50),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          )
        else
          OutlinedButton.icon(
            onPressed: () => provider.removeSavedBooking(number),
            icon: const Icon(Icons.bookmark_remove),
            label: const Text('Remove Booking'),
            style: OutlinedButton.styleFrom(
              minimumSize: const Size(double.infinity, 50),
              foregroundColor: MistralColors.red,
              side: const BorderSide(color: MistralColors.red),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(14),
              ),
            ),
          ),
        const SizedBox(height: 16),
        TextButton(
          onPressed: () {
            provider.clearLookup();
            _bookingNumberController.clear();
            _lastNameController.clear();
          },
          child: const Text('Search Another Booking'),
        ),
      ],
    );
  }

  Widget _detailRow(String label, String value, ThemeData theme,
      {Color? valueColor, TextStyle? valueStyle}) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 100,
            child: Text(
              label,
              style: TextStyle(
                color: theme.colorScheme.onSurfaceVariant,
                fontSize: 13,
              ),
            ),
          ),
          Expanded(
            child: Text(
              value,
              style: valueStyle ??
                  TextStyle(
                    fontWeight: FontWeight.w600,
                    fontSize: 14,
                    color: valueColor,
                  ),
            ),
          ),
        ],
      ),
    );
  }

  Color _statusColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('cancel')) return MistralColors.red;
    if (s.contains('complete') || s.contains('checked_out')) return MistralColors.muted;
    if (s.contains('active') || s.contains('confirmed')) return MistralColors.green;
    return MistralColors.orange;
  }

  String _extractHotelName(Map<String, dynamic> booking) {
    final owner = booking['owner'];
    if (owner is Map) {
      final setting = owner['hotel_setting'] ?? owner['hotelSetting'] ?? {};
      if (setting is Map && setting['name'] != null) {
        return setting['name'].toString();
      }
      return (owner['company_name'] ?? owner['name'] ??
              '${owner['firstname'] ?? ''} ${owner['lastname'] ?? ''}')
          .toString()
          .trim();
    }
    final hotelInfo = booking['hotel'] ?? booking['hotel_info'];
    if (hotelInfo is Map) {
      return (hotelInfo['name'] ?? '').toString();
    }
    return '';
  }

  String _formatDate(String raw) {
    final dt = DateTime.tryParse(raw);
    if (dt == null) return raw;
    final months = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
    ];
    return '${dt.day} ${months[dt.month - 1]} ${dt.year}';
  }
}

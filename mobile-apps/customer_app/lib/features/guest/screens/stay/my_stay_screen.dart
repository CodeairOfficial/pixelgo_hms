import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../providers/booking_lookup_provider.dart';
import '../booking/lookup_booking_screen.dart';

class MyStayScreen extends StatelessWidget {
  const MyStayScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<BookingLookupProvider>();
    final booking = provider.activeBooking;
    final theme = Theme.of(context);

    if (booking == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('My Stay')),
        body: Center(
          child: Padding(
            padding: const EdgeInsets.all(32),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(
                  Icons.hotel_outlined,
                  size: 64,
                  color: theme.colorScheme.onSurfaceVariant,
                ),
                const SizedBox(height: 16),
                Text(
                  'No active booking',
                  style: theme.textTheme.titleLarge?.copyWith(
                    fontWeight: FontWeight.bold,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  'Find your booking to access your stay dashboard.',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    color: theme.colorScheme.onSurfaceVariant,
                  ),
                ),
                const SizedBox(height: 24),
                FilledButton.icon(
                  onPressed: () {
                    Navigator.of(context).push(
                      MaterialPageRoute(
                        builder: (_) => const LookupBookingScreen(),
                      ),
                    );
                  },
                  icon: const Icon(Icons.search),
                  label: const Text('Find My Booking'),
                ),
              ],
            ),
          ),
        ),
      );
    }

    final number = booking['booking_number']?.toString() ?? 'N/A';
    final checkIn = booking['check_in']?.toString() ?? '';
    final checkOut = booking['check_out']?.toString() ?? '';
    final roomType = booking['room_type']?.toString() ??
        booking['room_type_name']?.toString() ?? 'Standard Room';
    final roomNumber = booking['room_number']?.toString() ??
        booking['room_no']?.toString() ?? 'TBD';
    final hotelName = _extractHotelName(booking);
    final hotelPhone = _extractHotelPhone(booking);
    final hotelEmail = _extractHotelEmail(booking);
    final loyaltyPoints = booking['loyalty_points']?.toString() ??
        booking['points']?.toString() ?? '0';
    final guestName = booking['guest_name']?.toString() ??
        '${booking['first_name'] ?? booking['firstname'] ?? ''} ${booking['last_name'] ?? booking['lastname'] ?? ''}';
    final nights = _calculateNights(checkIn, checkOut);

    return Scaffold(
      appBar: AppBar(
        title: const Text('My Stay'),
        actions: [
          IconButton(
            icon: const Icon(Icons.search),
            tooltip: 'Find Another Booking',
            onPressed: () {
              Navigator.of(context).push(
                MaterialPageRoute(
                  builder: (_) => const LookupBookingScreen(),
                ),
              );
            },
          ),
        ],
      ),
      body: RefreshIndicator(
        onRefresh: () async {
          final p = context.read<BookingLookupProvider>();
          await p.loadSavedBookings();
        },
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.all(20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              _buildBookingStatusCard(theme, hotelName, roomNumber,
                  roomType, checkIn, checkOut, nights, number, guestName),
              const SizedBox(height: 24),
              Text('Quick Actions',
                  style: theme.textTheme.titleLarge
                      ?.copyWith(fontWeight: FontWeight.bold)),
              const SizedBox(height: 14),
              _buildQuickActionsGrid(context, theme, hotelPhone, hotelEmail),
              const SizedBox(height: 24),
              _buildInfoSection(theme, hotelName, hotelPhone,
                  hotelEmail, loyaltyPoints),
              const SizedBox(height: 12),
              OutlinedButton.icon(
                onPressed: () => provider.setActiveBooking(null),
                icon: const Icon(Icons.meeting_room_outlined),
                label: const Text('Check Out / Remove Active Booking'),
                style: OutlinedButton.styleFrom(
                  minimumSize: const Size(double.infinity, 48),
                  foregroundColor: theme.colorScheme.error,
                  side: BorderSide(color: theme.colorScheme.error),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
              ),
              const SizedBox(height: 32),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildBookingStatusCard(
    ThemeData theme,
    String hotelName,
    String roomNumber,
    String roomType,
    String checkIn,
    String checkOut,
    int nights,
    String number,
    String guestName,
  ) {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
        side: BorderSide(color: theme.colorScheme.outlineVariant),
      ),
      child: Column(
        children: [
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: MistralColors.green.withOpacity(0.08),
              borderRadius:
                  const BorderRadius.vertical(top: Radius.circular(16)),
            ),
            child: Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: MistralColors.green.withOpacity(0.15),
                    shape: BoxShape.circle,
                  ),
                  child: const Icon(
                    Icons.meeting_room,
                    color: MistralColors.green,
                    size: 28,
                  ),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Checked In',
                        style: TextStyle(
                          color: MistralColors.greenDeep,
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        'Booking #$number',
                        style: TextStyle(
                          color: theme.colorScheme.onSurfaceVariant,
                          fontSize: 13,
                        ),
                      ),
                    ],
                  ),
                ),
                Column(
                  children: [
                    Text(
                      '$nights',
                      style: const TextStyle(
                        fontSize: 28,
                        fontWeight: FontWeight.bold,
                      ),
                    ),
                    Text(
                      nights == 1 ? 'night' : 'nights',
                      style: TextStyle(
                        color: theme.colorScheme.onSurfaceVariant,
                        fontSize: 12,
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              children: [
                _stayDetailRow(Icons.hotel, 'Hotel', hotelName, theme),
                const Divider(height: 16),
                _stayDetailRow(Icons.meeting_room, 'Room', '$roomNumber - $roomType', theme),
                const Divider(height: 16),
                if (guestName.trim().isNotEmpty)
                  _stayDetailRow(Icons.person, 'Guest', guestName.trim(), theme),
                if (guestName.trim().isNotEmpty) const Divider(height: 16),
                _stayDetailRow(
                  Icons.calendar_today,
                  'Check-in',
                  _formatDisplayDate(checkIn),
                  theme,
                ),
                const SizedBox(height: 12),
                _stayDetailRow(
                  Icons.calendar_today,
                  'Check-out',
                  _formatDisplayDate(checkOut),
                  theme,
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _stayDetailRow(
      IconData icon, String label, String value, ThemeData theme) {
    return Row(
      children: [
        Icon(icon, size: 18, color: theme.colorScheme.primary),
        const SizedBox(width: 10),
        SizedBox(
          width: 80,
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
            style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
          ),
        ),
      ],
    );
  }

  Widget _buildQuickActionsGrid(BuildContext context, ThemeData theme,
      String hotelPhone, String hotelEmail) {
    final actions = [
      _ActionItem(
          'Room Service', Icons.room_service, MistralColors.orange),
      _ActionItem(
          'Restaurant Menu', Icons.restaurant_menu, MistralColors.red),
      _ActionItem('Digital Key', Icons.key, MistralColors.blue),
      _ActionItem(
          'Call Reception', Icons.call, MistralColors.green,
          phone: hotelPhone),
      _ActionItem('Loyalty Points', Icons.stars, MistralColors.yellow),
      _ActionItem('Hotel Info', Icons.info_outline, MistralColors.steel950),
    ];

    return GridView.builder(
      shrinkWrap: true,
      physics: const NeverScrollableScrollPhysics(),
      gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
        crossAxisCount: 3,
        mainAxisSpacing: 10,
        crossAxisSpacing: 10,
        childAspectRatio: 1.0,
      ),
      itemCount: actions.length,
      itemBuilder: (context, index) {
        final action = actions[index];
        return GestureDetector(
          onTap: () => _handleAction(context, action, hotelPhone, hotelEmail),
          child: Container(
            decoration: BoxDecoration(
              color: action.color.withOpacity(0.08),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  padding: const EdgeInsets.all(10),
                  decoration: BoxDecoration(
                    color: action.color.withOpacity(0.15),
                    shape: BoxShape.circle,
                  ),
                  child: Icon(
                    action.icon,
                    color: action.color,
                    size: 22,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  action.label,
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w500,
                    color: action.color.withOpacity(0.9),
                  ),
                ),
              ],
            ),
          ),
        );
      },
    );
  }

  void _handleAction(BuildContext context, _ActionItem action,
      String hotelPhone, String hotelEmail) {
    switch (action.label) {
      case 'Call Reception':
        if (action.phone?.isNotEmpty == true || hotelPhone.isNotEmpty) {
          _launchPhone(action.phone ?? hotelPhone);
        } else {
          _showUnavailable(context, 'Phone number not available');
        }
        break;
      case 'Room Service':
      case 'Restaurant Menu':
      case 'Digital Key':
      case 'Loyalty Points':
      case 'Hotel Info':
        _showComingSoon(context, action.label);
        break;
    }
  }

  Widget _buildInfoSection(ThemeData theme, String hotelName,
      String hotelPhone, String hotelEmail, String loyaltyPoints) {
    return Card(
      elevation: 0,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(16),
        side: BorderSide(color: theme.colorScheme.outlineVariant),
      ),
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Hotel Information',
                style: theme.textTheme.titleMedium
                    ?.copyWith(fontWeight: FontWeight.bold)),
            const SizedBox(height: 14),
            if (hotelName.isNotEmpty)
              _infoSectionRow(
                  Icons.business, hotelName, theme),
            if (hotelPhone.isNotEmpty) ...[
              const SizedBox(height: 10),
              GestureDetector(
                onTap: () => _launchPhone(hotelPhone),
                child: _infoSectionRow(
                    Icons.phone, hotelPhone, theme,
                    trailing: const Icon(Icons.call, size: 18)),
              ),
            ],
            if (hotelEmail.isNotEmpty) ...[
              const SizedBox(height: 10),
              GestureDetector(
                onTap: () => _launchEmail(hotelEmail),
                child: _infoSectionRow(
                    Icons.email, hotelEmail, theme,
                    trailing: const Icon(Icons.email, size: 18)),
              ),
            ],
            const SizedBox(height: 10),
            _infoSectionRow(
              Icons.stars,
              '$loyaltyPoints Loyalty Points',
              theme,
            ),
          ],
        ),
      ),
    );
  }

  Widget _infoSectionRow(IconData icon, String text, ThemeData theme,
      {Widget? trailing}) {
    return Row(
      children: [
        Icon(icon, size: 18, color: theme.colorScheme.primary),
        const SizedBox(width: 10),
        Expanded(
          child: Text(text,
              style: const TextStyle(fontSize: 14)),
        ),
        if (trailing != null) trailing,
      ],
    );
  }

  void _launchPhone(String phone) async {
    final uri = Uri.parse('tel:$phone');
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri);
    }
  }

  void _launchEmail(String email) async {
    final uri = Uri.parse('mailto:$email');
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri);
    }
  }

  void _showUnavailable(BuildContext context, String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text(message)),
    );
  }

  void _showComingSoon(BuildContext context, String feature) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text('$feature — coming soon'),
        duration: const Duration(seconds: 2),
      ),
    );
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

  String _extractHotelPhone(Map<String, dynamic> booking) {
    final owner = booking['owner'];
    if (owner is Map) {
      return (owner['mobile'] ?? owner['phone'] ?? '').toString();
    }
    final hotelInfo = booking['hotel'] ?? booking['hotel_info'];
    if (hotelInfo is Map) {
      return (hotelInfo['phone'] ?? hotelInfo['mobile'] ?? '').toString();
    }
    return '';
  }

  String _extractHotelEmail(Map<String, dynamic> booking) {
    final owner = booking['owner'];
    if (owner is Map) {
      return (owner['email'] ?? '').toString();
    }
    final hotelInfo = booking['hotel'] ?? booking['hotel_info'];
    if (hotelInfo is Map) {
      return (hotelInfo['email'] ?? '').toString();
    }
    return '';
  }

  int _calculateNights(String checkIn, String checkOut) {
    final inDate = DateTime.tryParse(checkIn);
    final outDate = DateTime.tryParse(checkOut);
    if (inDate == null || outDate == null) return 0;
    return outDate.difference(inDate).inDays;
  }

  String _formatDisplayDate(String raw) {
    final dt = DateTime.tryParse(raw);
    if (dt == null) return raw;
    final months = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
    ];
    final weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    return '${weekdays[dt.weekday - 1]}, ${dt.day} ${months[dt.month - 1]} ${dt.year}';
  }
}

class _ActionItem {
  final String label;
  final IconData icon;
  final Color color;
  final String? phone;

  const _ActionItem(this.label, this.icon, this.color, {this.phone});
}

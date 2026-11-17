import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import '../providers/guest_provider.dart';

class GuestDetailScreen extends StatefulWidget {
  final int guestId;
  const GuestDetailScreen({super.key, required this.guestId});

  @override
  State<GuestDetailScreen> createState() => _GuestDetailScreenState();
}

class _GuestDetailScreenState extends State<GuestDetailScreen> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<GuestProvider>().loadGuestDetail(widget.guestId);
    });
  }

  Color _moduleColor(String? module) {
    switch (module?.toString().toLowerCase()) {
      case 'hotel': return MistralColors.blue;
      case 'restaurant': return MistralColors.orange;
      case 'bar': return MistralColors.blue;
      case 'banquet': return MistralColors.green;
      case 'resort': return MistralColors.green;
      default: return MistralColors.blue;
    }
  }

  Color _bookingStatusColor(String? status) {
    switch (status?.toString().toLowerCase()) {
      case 'confirmed': return MistralColors.green;
      case 'checked_in': return MistralColors.blue;
      case 'checked_out': return MistralColors.green;
      case 'cancelled': return MistralColors.red;
      case 'pending': return MistralColors.orange;
      default: return MistralColors.muted;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Consumer<GuestProvider>(
      builder: (context, provider, _) {
        if (provider.guestDetailLoading) {
          return Scaffold(
            backgroundColor: Colors.transparent,
            appBar: AppBar(
              backgroundColor: Colors.transparent,
              elevation: 0,
              title: const Text('Guest Detail'),
            ),
            body: const Center(child: CircularProgressIndicator()),
          );
        }

        if (provider.guestDetailError != null && provider.guestDetail == null) {
          return Scaffold(
            backgroundColor: Colors.transparent,
            appBar: AppBar(
              backgroundColor: Colors.transparent,
              elevation: 0,
              title: const Text('Guest Detail'),
            ),
            body: Center(
              child: Padding(
                padding: const EdgeInsets.all(24),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
                    const SizedBox(height: 12),
                    const Text(
                      'Could not load guest details',
                      style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      provider.guestDetailError ?? '',
                      textAlign: TextAlign.center,
                      style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton.icon(
                      onPressed: () => provider.loadGuestDetail(widget.guestId),
                      icon: const Icon(Icons.refresh),
                      label: const Text('Retry'),
                    ),
                  ],
                ),
              ),
            ),
          );
        }

        final guest = provider.guestDetail;
        if (guest == null) return const SizedBox.shrink();

        final name = guest['name']?.toString() ?? guest['username']?.toString() ?? 'N/A';
        final email = guest['email']?.toString() ?? '';
        final phone = guest['phone']?.toString() ?? guest['mobile']?.toString() ?? '';
        final active = GuestProvider.isActive(guest['is_active']);
        final guestId = guest['id'];

        final registeredDate = guest['created_at']?.toString() ?? guest['registered_at']?.toString();
        final lastLogin = guest['last_login_at']?.toString() ?? guest['last_login']?.toString();
        final lastIp = guest['last_login_ip']?.toString() ?? guest['last_ip']?.toString();
        final verified = guest['email_verified_at'] != null || guest['is_verified'] == true;

        final business = guest['business'] is Map ? Map<String, dynamic>.from(guest['business']) : null;
        final moduleType = guest['module_type']?.toString() ?? guest['business_module']?.toString() ?? '';

        final bookings = guest['bookings'] is List
            ? List<Map<String, dynamic>>.from(
                (guest['bookings'] as List).whereType<Map>().map((e) => Map<String, dynamic>.from(e)))
            : <Map<String, dynamic>>[];

        final testimonials = guest['testimonials'] is List
            ? List<Map<String, dynamic>>.from(
                (guest['testimonials'] as List).whereType<Map>().map((e) => Map<String, dynamic>.from(e)))
            : <Map<String, dynamic>>[];

        final isToggling = provider.isToggling;
        final currentGuestId = guestId is int ? guestId : (guestId is String ? int.tryParse(guestId) : null);

        return Scaffold(
          backgroundColor: Colors.transparent,
          appBar: AppBar(
            backgroundColor: Colors.transparent,
            elevation: 0,
            title: Text(name),
            leading: IconButton(
              icon: const Icon(Icons.arrow_back),
              onPressed: () => Navigator.pop(context),
            ),
          ),
          body: RefreshIndicator(
            onRefresh: () => provider.loadGuestDetail(widget.guestId),
            child: ListView(
              padding: const EdgeInsets.all(16),
              children: [
                _buildProfileHeader(name, email, phone, active, isToggling, currentGuestId, provider),
                const SizedBox(height: 16),
                _buildBusinessBindingCard(moduleType, business, provider),
                const SizedBox(height: 16),
                _buildAccountInfoCard(registeredDate, lastLogin, lastIp, verified),
                if (bookings.isNotEmpty) ...[
                  const SizedBox(height: 16),
                  _buildBookingsSection(bookings),
                ],
                if (testimonials.isNotEmpty) ...[
                  const SizedBox(height: 16),
                  _buildReviewsSection(testimonials),
                ],
              ],
            ),
          ),
        );
      },
    );
  }

  Widget _buildProfileHeader(
    String name,
    String email,
    String phone,
    bool active,
    bool isToggling,
    int? currentGuestId,
    GuestProvider provider,
  ) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            CircleAvatar(
              radius: 36,
              backgroundColor: MistralColors.blue.withOpacity(0.2),
              child: Text(
                name.isNotEmpty ? name[0].toUpperCase() : '?',
                style: const TextStyle(fontSize: 28, fontWeight: FontWeight.bold, color: MistralColors.blue),
              ),
            ),
            const SizedBox(height: 12),
            Text(name, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: Colors.white)),
            if (email.isNotEmpty)
              Text(email, style: const TextStyle(color: MistralColors.muted, fontSize: 14)),
            if (phone.isNotEmpty)
              Text(phone, style: const TextStyle(color: MistralColors.muted, fontSize: 14)),
            const SizedBox(height: 12),
            Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Text(
                  active ? 'Active' : 'Inactive',
                  style: TextStyle(
                    color: active ? MistralColors.green : MistralColors.red,
                    fontWeight: FontWeight.w600,
                  ),
                ),
                const SizedBox(width: 12),
                if (currentGuestId != null)
                  isToggling
                      ? const SizedBox(
                          width: 24,
                          height: 24,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        )
                      : Switch(
                          value: active,
                          onChanged: (_) => provider.toggleGuestStatus(currentGuestId),
                        ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBusinessBindingCard(
    String moduleType,
    Map<String, dynamic>? business,
    GuestProvider provider,
  ) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(Icons.business, size: 18, color: Colors.white.withOpacity(0.7)),
                const SizedBox(width: 8),
                const Text(
                  'Business Binding',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: [
                _badge('Module', moduleType.isNotEmpty ? _capitalize(moduleType) : 'N/A', _moduleColor(moduleType)),
                if (business != null) ...[
                  if (business['business_model'] != null)
                    _badge('Model', business['business_model'].toString(), MistralColors.green),
                  if (business['outlet_name'] != null)
                    _badge('Outlet', business['outlet_name'].toString(), MistralColors.steel950),
                ],
              ],
            ),
            if (business != null && business['vendor_name'] != null) ...[
              const SizedBox(height: 8),
              Row(
                children: [
                  Icon(Icons.storefront, size: 16, color: Colors.white.withOpacity(0.5)),
                  const SizedBox(width: 6),
                  Flexible(
                    child: Text(
                      '${business['vendor_name']} > ${moduleType.isNotEmpty ? _capitalize(moduleType) : 'N/A'} > ${business['outlet_name'] ?? 'N/A'}',
                      style: TextStyle(color: MistralColors.ink.withOpacity(0.6), fontSize: 12),
                      overflow: TextOverflow.ellipsis,
                      maxLines: 2,
                    ),
                  ),
                ],
              ),
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildAccountInfoCard(
    String? registeredDate,
    String? lastLogin,
    String? lastIp,
    bool verified,
  ) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(Icons.account_circle, size: 18, color: Colors.white.withOpacity(0.7)),
                const SizedBox(width: 8),
                const Text(
                  'Account Info',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            if (registeredDate != null)
              _infoRow('Registered', _formatDate(registeredDate)),
            if (lastLogin != null)
              _infoRow('Last Login', _formatDate(lastLogin)),
            if (lastIp != null && lastIp.isNotEmpty)
              _infoRow('Last IP', lastIp),
            _infoRow('Verified', verified ? 'Yes' : 'No'),
          ],
        ),
      ),
    );
  }

  Widget _buildBookingsSection(List<Map<String, dynamic>> bookings) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(Icons.book_online, size: 18, color: Colors.white.withOpacity(0.7)),
                const SizedBox(width: 8),
                const Text(
                  'Bookings',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            ListView.separated(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: bookings.length,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (_, i) {
                final b = bookings[i];
                final bookingNo = b['booking_number']?.toString() ?? b['id']?.toString() ?? 'N/A';
                final checkIn = b['check_in']?.toString();
                final checkOut = b['check_out']?.toString();
                final amount = b['total_amount']?.toString() ?? b['grand_total']?.toString();
                final status = b['status']?.toString() ?? '';

                return Padding(
                  padding: const EdgeInsets.symmetric(vertical: 8),
                  child: Row(
                    children: [
                      Container(
                        width: 4,
                        height: 44,
                        decoration: BoxDecoration(
                          color: _bookingStatusColor(status),
                          borderRadius: BorderRadius.circular(2),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              'Booking #$bookingNo',
                              style: const TextStyle(
                                color: Colors.white,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                            const SizedBox(height: 2),
                            Text(
                              '${checkIn ?? '--'}  \u2192  ${checkOut ?? '--'}',
                              style: const TextStyle(color: MistralColors.muted, fontSize: 12),
                            ),
                          ],
                        ),
                      ),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          if (amount != null)
                            Text(
                              '\u20B9$amount',
                              style: const TextStyle(
                                color: Colors.white,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                            margin: const EdgeInsets.only(top: 4),
                            decoration: BoxDecoration(
                              color: _bookingStatusColor(status).withOpacity(0.15),
                              borderRadius: BorderRadius.circular(4),
                            ),
                            child: Text(
                              _capitalize(status.replaceAll('_', ' ')),
                              style: TextStyle(
                                color: _bookingStatusColor(status),
                                fontSize: 10,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                );
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildReviewsSection(List<Map<String, dynamic>> testimonials) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Icon(Icons.reviews, size: 18, color: Colors.white.withOpacity(0.7)),
                const SizedBox(width: 8),
                const Text(
                  'Reviews',
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 16,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),
            ListView.separated(
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              itemCount: testimonials.length,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (_, i) {
                final t = testimonials[i];
                final rating = t['rating']?.toString() ?? t['stars']?.toString();
                final comment = t['comment']?.toString() ?? t['review']?.toString() ?? '';
                final date = t['created_at']?.toString();

                return Padding(
                  padding: const EdgeInsets.symmetric(vertical: 8),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        children: [
                          if (rating != null && (double.tryParse(rating) ?? 0) > 0) ...[
                            const Icon(Icons.star, size: 16, color: MistralColors.yellow),
                            const SizedBox(width: 4),
                            Text(
                              rating,
                              style: const TextStyle(
                                color: MistralColors.yellow,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                            const SizedBox(width: 8),
                          ],
                          if (date != null)
                            Text(
                              _formatDate(date),
                              style: TextStyle(color: MistralColors.ink.withOpacity(0.5), fontSize: 12),
                            ),
                        ],
                      ),
                      if (comment.isNotEmpty) ...[
                        const SizedBox(height: 4),
                        Text(
                          comment,
                          style: const TextStyle(color: MistralColors.muted, fontSize: 14),
                        ),
                      ],
                    ],
                  ),
                );
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _infoRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        children: [
          Expanded(
            flex: 3,
            child: Text(
              label,
              style: TextStyle(color: MistralColors.ink.withOpacity(0.6), fontSize: 13),
            ),
          ),
          Expanded(
            flex: 5,
            child: Text(
              value,
              style: const TextStyle(color: MistralColors.ink, fontSize: 13),
              overflow: TextOverflow.ellipsis,
            ),
          ),
        ],
      ),
    );
  }

  Widget _badge(String label, String value, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
      decoration: BoxDecoration(
        color: color.withOpacity(0.12),
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: color.withOpacity(0.3)),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Text(
            '$label: ',
            style: TextStyle(color: MistralColors.ink.withOpacity(0.6), fontSize: 11),
          ),
          Text(
            value,
            style: TextStyle(color: color, fontSize: 11, fontWeight: FontWeight.bold),
          ),
        ],
      ),
    );
  }

  String _capitalize(String s) {
    if (s.isEmpty) return s;
    return s[0].toUpperCase() + s.substring(1);
  }

  String _formatDate(String? raw) {
    if (raw == null || raw.isEmpty) return 'N/A';
    try {
      final dt = DateTime.tryParse(raw);
      if (dt != null) {
        final m = dt.month.toString().padLeft(2, '0');
        final d = dt.day.toString().padLeft(2, '0');
        return '$m/$d/${dt.year}';
      }
    } catch (_) {}
    return raw;
  }
}

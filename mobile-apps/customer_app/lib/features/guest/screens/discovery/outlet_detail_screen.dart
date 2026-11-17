import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../providers/discovery_provider.dart';

class OutletDetailScreen extends StatefulWidget {
  final int outletId;

  const OutletDetailScreen({super.key, required this.outletId});

  @override
  State<OutletDetailScreen> createState() => _OutletDetailScreenState();
}

class _OutletDetailScreenState extends State<OutletDetailScreen> {
  List<Map<String, dynamic>> _rooms = [];
  bool _loadingRooms = false;
  Map<String, dynamic>? _reviewsData;
  bool _loadingReviews = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<DiscoveryProvider>().fetchOutletDetail(widget.outletId);
      _fetchRooms();
      _fetchReviews();
    });
  }

  @override
  void didUpdateWidget(OutletDetailScreen oldWidget) {
    super.didUpdateWidget(oldWidget);
    if (oldWidget.outletId != widget.outletId) {
      context.read<DiscoveryProvider>().fetchOutletDetail(widget.outletId);
      _fetchRooms();
      _fetchReviews();
    }
  }

  Future<void> _fetchReviews() async {
    setState(() => _loadingReviews = true);
    try {
      final res = await context.read<DiscoveryProvider>().fetchOutletReviews(widget.outletId);
      if (mounted) setState(() => _reviewsData = res);
    } catch (_) {}
    if (mounted) setState(() => _loadingReviews = false);
  }

  Future<void> _fetchRooms() async {
    setState(() => _loadingRooms = true);
    try {
      final api = context.read<DiscoveryProvider>();
      await api.fetchOutletDetail(widget.outletId);
      final outlet = api.selectedOutlet;
      if (outlet != null) {
        final rooms = outlet['rooms'] as List<dynamic>? ??
            outlet['room_types'] as List<dynamic>? ??
            [];
        _rooms = rooms.cast<Map<String, dynamic>>();
      }
    } catch (_) {}
    if (mounted) setState(() => _loadingRooms = false);
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final theme = Theme.of(context);
    final outlet = provider.selectedOutlet;

    if (provider.isLoading && outlet == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Outlet Details')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }

    if (provider.error != null && outlet == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Outlet Details')),
        body: Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: Colors.red),
              const SizedBox(height: 12),
              Text(provider.error!, textAlign: TextAlign.center),
              const SizedBox(height: 12),
              ElevatedButton(
                onPressed: () => provider.fetchOutletDetail(widget.outletId),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    if (outlet == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Outlet Details')),
        body: const Center(child: Text('No outlet data found')),
      );
    }

    final name = outlet['name']?.toString() ?? 'Outlet';
    final address = outlet['address']?.toString() ?? '';
    final phone = outlet['phone']?.toString() ?? outlet['mobile']?.toString() ?? '';
    final email = outlet['email']?.toString() ?? '';
    final image = outlet['image']?.toString() ??
        outlet['photo']?.toString() ??
        outlet['cover']?.toString();
    final description = outlet['description']?.toString() ?? '';
    final moduleCode = outlet['module']?.toString() ??
        outlet['module_code']?.toString() ?? '';
    final isHotel = moduleCode == 'hotel' || moduleCode == 'resort';

    return Scaffold(
      body: CustomScrollView(
        slivers: [
          SliverAppBar(
            expandedHeight: 220,
            pinned: true,
            title: Text(name),
            actions: [
              IconButton(
                icon: Icon(
                  provider.isSaved(outletId: widget.outletId) ? Icons.bookmark : Icons.bookmark_border,
                  color: provider.isSaved(outletId: widget.outletId) ? Colors.orange : Colors.white,
                ),
                tooltip: 'Save to Wishlist',
                onPressed: () async {
                  final auth = context.read<AuthProvider>();
                  if (!auth.isAuthenticated) {
                    context.push('/login');
                    return;
                  }
                  final isSaved = await provider.toggleWishlist(outletId: widget.outletId);
                  if (mounted) {
                    ScaffoldMessenger.of(context).showSnackBar(
                      SnackBar(
                        content: Text(isSaved ? 'Added to Saved' : 'Removed from Saved'),
                        duration: const Duration(seconds: 1),
                      ),
                    );
                  }
                },
              ),
            ],
            flexibleSpace: FlexibleSpaceBar(
              background: image != null && image.isNotEmpty
                  ? Stack(
                      fit: StackFit.expand,
                      children: [
                        Image.network(image, fit: BoxFit.cover,
                            errorBuilder: (_, __, ___) =>
                                _coverPlaceholder(moduleCode, theme)),
                        const DecoratedBox(
                          decoration: BoxDecoration(
                            gradient: LinearGradient(
                              begin: Alignment.topCenter,
                              end: Alignment.bottomCenter,
                              colors: [Colors.transparent, Colors.black54],
                            ),
                          ),
                        ),
                      ],
                    )
                  : _coverPlaceholder(moduleCode, theme),
            ),
          ),
          SliverToBoxAdapter(
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(name,
                      style: theme.textTheme.headlineSmall
                          ?.copyWith(fontWeight: FontWeight.bold)),
                  const SizedBox(height: 12),
                  if (address.isNotEmpty)
                    _infoRow(Icons.location_on, address, theme),
                  if (phone.isNotEmpty)
                    _infoRow(Icons.phone, phone, theme),
                  if (email.isNotEmpty)
                    _infoRow(Icons.email, email, theme),
                  if (description.isNotEmpty) ...[
                    const SizedBox(height: 16),
                    Text(description, style: theme.textTheme.bodyLarge),
                  ],
                  if (isHotel && _rooms.isNotEmpty) ...[
                    const SizedBox(height: 24),
                    Text('Rooms & Prices',
                        style: theme.textTheme.titleLarge
                            ?.copyWith(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 12),
                    ..._rooms.map((room) => _buildRoomCard(room, theme)),
                  ],
                  if (isHotel && _rooms.isEmpty && !_loadingRooms) ...[
                    const SizedBox(height: 24),
                    Text('Rooms & Prices',
                        style: theme.textTheme.titleLarge
                            ?.copyWith(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 12),
                    Card(
                      child: Padding(
                        padding: const EdgeInsets.all(24),
                        child: Center(
                          child: Text(
                            'Room information not available',
                            style: TextStyle(
                                color: theme.colorScheme.onSurfaceVariant),
                          ),
                        ),
                      ),
                    ),
                  ],
                  if (_loadingRooms) ...[
                    const SizedBox(height: 24),
                    const Center(child: CircularProgressIndicator()),
                  ],
                  const SizedBox(height: 24),
                  _buildReviewsSection(theme),
                  const SizedBox(height: 32),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildReviewsSection(ThemeData theme) {
    final summary = _reviewsData?['summary'] as Map<String, dynamic>?;
    final total = (summary?['total'] as num?)?.toInt() ?? 0;
    final avg = (summary?['average'] as num?)?.toDouble() ?? 0.0;
    final dynamic rawReviews = _reviewsData?['reviews'];
    final reviewsList = (rawReviews is Map && rawReviews['data'] is List)
        ? (rawReviews['data'] as List).cast<Map<String, dynamic>>()
        : (rawReviews is List ? rawReviews.cast<Map<String, dynamic>>() : <Map<String, dynamic>>[]);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Text(
              'Guest Reviews & Ratings',
              style: theme.textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold),
            ),
            if (total > 0)
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                decoration: BoxDecoration(
                  color: Colors.green.shade800,
                  borderRadius: BorderRadius.circular(6),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Icon(Icons.star, size: 14, color: Colors.white),
                    const SizedBox(width: 4),
                    Text(
                      '$avg',
                      style: const TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 13),
                    ),
                  ],
                ),
              ),
          ],
        ),
        const SizedBox(height: 12),
        if (_loadingReviews)
          const Center(child: Padding(padding: EdgeInsets.all(16), child: CircularProgressIndicator()))
        else if (total == 0)
          Card(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Row(
                children: [
                  Icon(Icons.rate_review_outlined, color: Colors.grey.shade500, size: 32),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text('No reviews yet', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                        const SizedBox(height: 4),
                        Text(
                          'Verified reviews from completed stays will be published here.',
                          style: TextStyle(color: Colors.grey.shade600, fontSize: 12),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          )
        else ...[
          // Rating summary card
          Card(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Row(
                children: [
                  Column(
                    children: [
                      Text(
                        '$avg',
                        style: const TextStyle(fontSize: 32, fontWeight: FontWeight.bold, color: Colors.green),
                      ),
                      Row(
                        children: List.generate(5, (i) {
                          return Icon(
                            i < avg.round() ? Icons.star : Icons.star_border,
                            color: Colors.amber.shade700,
                            size: 16,
                          );
                        }),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '$total ${total == 1 ? 'review' : 'reviews'}',
                        style: TextStyle(fontSize: 11, color: Colors.grey.shade600),
                      ),
                    ],
                  ),
                  const SizedBox(width: 24),
                  Expanded(
                    child: Column(
                      children: [5, 4, 3, 2, 1].map((stars) {
                        final starCount = (summary?['stars'] is Map)
                            ? ((summary!['stars'][stars.toString()] ?? summary['stars'][stars]) as num?)?.toInt() ?? 0
                            : 0;
                        final pct = total > 0 ? (starCount / total) : 0.0;
                        return Padding(
                          padding: const EdgeInsets.symmetric(vertical: 2),
                          child: Row(
                            children: [
                              Text('$stars', style: const TextStyle(fontSize: 11)),
                              const SizedBox(width: 4),
                              const Icon(Icons.star, size: 10, color: Colors.amber),
                              const SizedBox(width: 6),
                              Expanded(
                                child: ClipRRect(
                                  borderRadius: BorderRadius.circular(4),
                                  child: LinearProgressIndicator(
                                    value: pct,
                                    backgroundColor: Colors.grey.shade200,
                                    color: Colors.amber.shade700,
                                    minHeight: 6,
                                  ),
                                ),
                              ),
                              const SizedBox(width: 6),
                              Text('$starCount', style: TextStyle(fontSize: 11, color: Colors.grey.shade600)),
                            ],
                          ),
                        );
                      }).toList(),
                    ),
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 12),
          // Individual reviews list
          ...reviewsList.map((rev) {
            final user = rev['user'] is Map ? rev['user'] as Map<String, dynamic> : <String, dynamic>{};
            final firstName = user['firstname']?.toString() ?? 'Guest';
            final lastName = user['lastname']?.toString() ?? '';
            final authorName = '$firstName ${lastName.isNotEmpty ? '${lastName[0]}.' : ''}'.trim();
            final ratingVal = (rev['rating'] as num?)?.toInt() ?? 5;
            final comment = rev['comment']?.toString() ?? '';
            final createdAt = rev['created_at']?.toString() ?? '';
            final response = rev['response']?.toString();

            return Card(
              margin: const EdgeInsets.only(bottom: 10),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              child: Padding(
                padding: const EdgeInsets.all(14),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Row(
                          children: [
                            CircleAvatar(
                              radius: 14,
                              backgroundColor: theme.colorScheme.primary.withValues(alpha: 0.1),
                              child: Text(
                                authorName.isNotEmpty ? authorName[0].toUpperCase() : 'G',
                                style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: theme.colorScheme.primary),
                              ),
                            ),
                            const SizedBox(width: 8),
                            Text(authorName, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                            const SizedBox(width: 6),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1),
                              decoration: BoxDecoration(
                                color: Colors.green.shade50,
                                borderRadius: BorderRadius.circular(4),
                              ),
                              child: Text(
                                'Verified Stay',
                                style: TextStyle(fontSize: 9, fontWeight: FontWeight.bold, color: Colors.green.shade800),
                              ),
                            ),
                          ],
                        ),
                        Row(
                          children: List.generate(5, (i) {
                            return Icon(
                              i < ratingVal ? Icons.star : Icons.star_border,
                              color: Colors.amber.shade700,
                              size: 14,
                            );
                          }),
                        ),
                      ],
                    ),
                    if (comment.isNotEmpty) ...[
                      const SizedBox(height: 8),
                      Text(comment, style: const TextStyle(fontSize: 13)),
                    ],
                    if (createdAt.isNotEmpty) ...[
                      const SizedBox(height: 6),
                      Text(
                        createdAt.split('T').first,
                        style: TextStyle(fontSize: 10, color: Colors.grey.shade500),
                      ),
                    ],
                    if (response != null && response.isNotEmpty) ...[
                      const SizedBox(height: 10),
                      Container(
                        padding: const EdgeInsets.all(10),
                        decoration: BoxDecoration(
                          color: Colors.grey.shade100,
                          borderRadius: BorderRadius.circular(8),
                          border: Border.all(color: Colors.grey.shade300),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            const Text(
                              'Response from the property:',
                              style: TextStyle(fontWeight: FontWeight.bold, fontSize: 11),
                            ),
                            const SizedBox(height: 4),
                            Text(response, style: const TextStyle(fontSize: 12)),
                          ],
                        ),
                      ),
                    ],
                  ],
                ),
              ),
            );
          }),
        ],
      ],
    );
  }

  Widget _coverPlaceholder(String moduleCode, ThemeData theme) {
    Color color = theme.colorScheme.primary;
    if (moduleCode == 'restaurant') color = Colors.orange;
    if (moduleCode == 'bar') color = Colors.deepPurple;
    if (moduleCode == 'banquet') color = Colors.pink;
    if (moduleCode == 'resort') color = Colors.teal;
    return Container(
      decoration: BoxDecoration(
        gradient: LinearGradient(
          colors: [color, color.withOpacity(0.6)],
        ),
      ),
    );
  }

  Widget _infoRow(IconData icon, String text, ThemeData theme) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        children: [
          Icon(icon, size: 18, color: theme.colorScheme.primary),
          const SizedBox(width: 10),
          Expanded(
            child: Text(text, style: theme.textTheme.bodyMedium),
          ),
        ],
      ),
    );
  }

  /// Book Now goes to the REAL booking-request flow
  /// (POST /api/booking-request/send) with this room's real id/fare and
  /// the outlet's real owner id. Booking requests need a signed-in,
  /// verified guest: send logged-out users to /login and unverified
  /// users to /verify instead of letting the request fail server-side.
  void _bookRoom(Map<String, dynamic> room) {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) {
      context.push('/login');
      return;
    }
    if (auth.needsVerification) {
      context.push('/verify');
      return;
    }
    final provider = context.read<DiscoveryProvider>();
    final outlet = provider.selectedOutlet;
    final ownerId = (outlet?['owner_id'] as num?)?.toInt() ?? 0;
    final roomTypeId = (room['id'] as num?)?.toInt() ?? 0;
    if (ownerId <= 0 || roomTypeId <= 0) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('This room cannot be booked yet. Please try another.')),
      );
      return;
    }
    final filters = provider.lastSearchFilters;
    final fare = room['fare'] ?? room['price'] ?? room['rate'] ?? 0;
    final name = room['name']?.toString() ?? room['title']?.toString() ?? 'Room';
    final maxAdult = room['max_adult'] ?? room['max_guest'] ?? 2;
    final maxChild = room['max_child'] ?? 0;
    final q = {
      'owner_id': '$ownerId',
      'room_type_id': '$roomTypeId',
      'room_type_name': name,
      'fare': '$fare',
      'max_adult': '$maxAdult',
      'max_child': '$maxChild',
      'check_in': (filters['check_in']?.toString() ?? ''),
      'checkout': (filters['checkout']?.toString() ?? ''),
      'adults': '${filters['adults'] ?? 2}',
      'children': '${filters['children'] ?? 0}',
      'rooms': '${filters['rooms'] ?? 1}',
    };
    final query = q.entries.map((e) => '${e.key}=${Uri.encodeComponent(e.value)}').join('&');
    context.push('/guest/booking-request?$query');
  }

  Widget _buildRoomCard(Map<String, dynamic> room, ThemeData theme) {
    final name = room['name']?.toString() ??
        room['title']?.toString() ??
        'Room';
    final price = room['price'] ?? room['fare'] ?? room['rate'] ?? 0;
    final priceDisplay = _formatPrice(price);
    final image = room['image']?.toString() ??
        room['photo']?.toString();
    final maxAdult = room['max_adult'] ?? room['max_guest'] ?? 2;
    final maxChild = room['max_child'] ?? 0;
    final amenities = room['amenities'] as List<dynamic>? ?? [];
    final description = room['description']?.toString() ?? '';

    return Card(
      elevation: 0,
      margin: const EdgeInsets.only(bottom: 12),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(14),
        side: BorderSide(color: theme.colorScheme.outlineVariant),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          if (image != null && image.isNotEmpty)
            ClipRRect(
              borderRadius:
                  const BorderRadius.vertical(top: Radius.circular(14)),
              child: Image.network(
                image,
                height: 180,
                width: double.infinity,
                fit: BoxFit.cover,
                errorBuilder: (_, __, ___) => _roomPlaceholder(theme),
              ),
            ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Expanded(
                      child: Text(
                        name,
                        style: const TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.end,
                      children: [
                        Text(
                          priceDisplay,
                          style: TextStyle(
                            fontSize: 20,
                            fontWeight: FontWeight.bold,
                            color: theme.colorScheme.primary,
                          ),
                        ),
                        Text(
                          'per night',
                          style: TextStyle(
                            fontSize: 11,
                            color: theme.colorScheme.onSurfaceVariant,
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
                if (description.isNotEmpty) ...[
                  const SizedBox(height: 8),
                  Text(
                    description,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      color: theme.colorScheme.onSurfaceVariant,
                      fontSize: 13,
                    ),
                  ),
                ],
                const SizedBox(height: 10),
                Row(
                  children: [
                    _infoChip(Icons.person, '$maxAdult adults', theme),
                    if (maxChild.toString() != '0') ...[
                      const SizedBox(width: 8),
                      _infoChip(Icons.child_care, '$maxChild children', theme),
                    ],
                  ],
                ),
                if (amenities.isNotEmpty) ...[
                  const SizedBox(height: 10),
                  Wrap(
                    spacing: 6,
                    runSpacing: 6,
                    children: amenities.map((a) {
                      final text =
                          a is Map ? (a['name']?.toString() ?? '') : a.toString();
                      if (text.isEmpty) return const SizedBox.shrink();
                      return Container(
                        padding: const EdgeInsets.symmetric(
                            horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: theme.colorScheme.surfaceContainerHighest,
                          borderRadius: BorderRadius.circular(8),
                        ),
                        child: Text(
                          text,
                          style: const TextStyle(fontSize: 11),
                        ),
                      );
                    }).toList(),
                  ),
                ],
                const SizedBox(height: 14),
                SizedBox(
                  width: double.infinity,
                  height: 46,
                  child: FilledButton.icon(
                    onPressed: () => _bookRoom(room),
                    icon: const Icon(Icons.book_online),
                    label: const Text('Book Now'),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _roomPlaceholder(ThemeData theme) {
    return Container(
      height: 180,
      decoration: BoxDecoration(
        color: theme.colorScheme.primaryContainer.withOpacity(0.3),
        borderRadius:
            const BorderRadius.vertical(top: Radius.circular(14)),
      ),
      child: Center(
        child: Icon(Icons.hotel, size: 48,
            color: theme.colorScheme.primary.withOpacity(0.4)),
      ),
    );
  }

  Widget _infoChip(IconData icon, String label, ThemeData theme) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: theme.colorScheme.primaryContainer.withOpacity(0.4),
        borderRadius: BorderRadius.circular(20),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 14, color: theme.colorScheme.onPrimaryContainer),
          const SizedBox(width: 4),
          Text(label,
              style: TextStyle(
                  fontSize: 12,
                  color: theme.colorScheme.onPrimaryContainer)),
        ],
      ),
    );
  }

  String _formatPrice(dynamic price) {
    if (price == null) return 'N/A';
    final num p = price is num ? price : num.tryParse(price.toString()) ?? 0;
    return '\u20B9${p.toStringAsFixed(0)}';
  }
}

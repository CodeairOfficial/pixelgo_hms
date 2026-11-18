import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../providers/discovery_provider.dart';
import '../../providers/booking_lookup_provider.dart';
import 'location_picker_screen.dart';
import '../../banquet_venues_screen.dart';

/// Marketplace home, built to the binding spec in the marketplace R&D doc
/// §3.2 (user quality bar 2026-11-11): zero AI slop. Every block names its
/// real data source; blocks with no real source do not render.
///
/// Top to bottom: compact header (wordmark + city + bell) / state-aware
/// search pill / five vertical tabs / upcoming trip card (only when a
/// booking exists) / continue rail (only when something was viewed) /
/// vendors in this city / book-by-occasion tiles (only verticals with a
/// real outlet here). No hero carousel, no gradients, no ratings (the
/// vendors list hardcodes 4.0 server-side — it is never shown), no fake
/// urgency, no offers/top-rated/trust strip (no backend endpoint yet).
class HomeFeedScreen extends StatefulWidget {
  const HomeFeedScreen({super.key});

  @override
  State<HomeFeedScreen> createState() => _HomeFeedScreenState();
}

class _HomeFeedScreenState extends State<HomeFeedScreen> {
  static const _moduleMeta = [
    {'code': 'hotel', 'label': 'Hotels', 'icon': Icons.hotel_outlined},
    {'code': 'resort', 'label': 'Resorts', 'icon': Icons.pool_outlined},
    {'code': 'restaurant', 'label': 'Restaurants', 'icon': Icons.restaurant_outlined},
    {'code': 'banquet', 'label': 'Banquets', 'icon': Icons.celebration_outlined},
    {'code': 'bar', 'label': 'Bars', 'icon': Icons.local_bar_outlined},
  ];

  static const _occasions = [
    {'module': 'resort', 'label': 'Weekend Getaway', 'icon': Icons.pool_outlined},
    {'module': 'restaurant', 'label': 'Family Dinner', 'icon': Icons.restaurant_outlined},
    {'module': 'banquet', 'label': 'Wedding', 'icon': Icons.celebration_outlined},
    {'module': 'bar', 'label': 'Night Out', 'icon': Icons.local_bar_outlined},
  ];

  int _unreadCount = 0;
  bool _occasionsRequested = false;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) => _loadBell());
  }

  Future<void> _loadBell() async {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) return;
    try {
      final res = await ApiClient().get('/push-notifications');
      final raw = res is Map ? res['notifications'] : null;
      List<dynamic> list = [];
      if (raw is Map && raw['data'] is List) {
        list = List<dynamic>.from(raw['data']);
      } else if (raw is List) {
        list = raw;
      }
      if (!mounted) return;
      setState(() {
        _unreadCount = list.where((n) => n is Map && n['user_read'] != 1).length;
      });
    } catch (_) {}
  }

  String _pillText(DiscoveryProvider provider) {
    final filters = provider.lastSearchFilters;
    final city = provider.selectedCity;
    if (city.isEmpty) return 'Where are you going?';
    final checkIn = filters['check_in']?.toString();
    final guests = filters['adults'];
    final parts = <String>[city];
    if (checkIn != null && checkIn.isNotEmpty) {
      final date = DateTime.tryParse(checkIn);
      if (date != null) parts.add(DateFormat('EEE d MMM').format(date));
    }
    if (guests != null) parts.add('$guests guest${guests == 1 ? '' : 's'}');
    return parts.join(' · ');
  }

  void _openSearchSheet() {
    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(12)),
      ),
      builder: (_) => _SearchSheet(
        onSearch: () {
          Navigator.of(context).pop();
          context.push('/guest/search');
        },
      ),
    );
  }

  void _changeLocation() async {
    await Navigator.of(context).push(
      MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
    );
    if (mounted) setState(() {});
  }

  void _openNotifications() {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) {
      context.push('/login');
      return;
    }
    context.push('/guest/notifications');
  }

  int _outletCountFor(Map<String, dynamic> vendor, String module) {
    final modules = vendor['modules'] as List<dynamic>? ?? [];
    for (final mod in modules) {
      if (mod is Map && (mod['module'] == module || mod['slug'] == module)) {
        return (mod['outlets_count'] as num?)?.toInt() ?? 0;
      }
    }
    return 0;
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();

    if (!_occasionsRequested && provider.vendors.isNotEmpty) {
      _occasionsRequested = true;
      WidgetsBinding.instance.addPostFrameCallback((_) {
        if (mounted) context.read<DiscoveryProvider>().fetchOccasionOutlets();
      });
    }

    return Scaffold(
      backgroundColor: MistralColors.bg,
      body: SafeArea(
        child: CustomScrollView(
          slivers: [
            SliverToBoxAdapter(child: _buildHeader(provider)),
            SliverToBoxAdapter(child: _buildSearchPill(provider)),
            SliverToBoxAdapter(child: _buildBookChooserEntry()),
            SliverToBoxAdapter(child: _buildVerticalTabs(provider)),
            if (provider.upcomingBooking != null)
              SliverToBoxAdapter(child: _buildUpcomingTrip(provider)),
            if (provider.hasExistingState && provider.lastViewedVendorSlug != null)
              SliverToBoxAdapter(child: _buildContinue(provider)),
            if (provider.isLoading && provider.vendors.isEmpty)
              const SliverToBoxAdapter(child: _HomeSkeleton())
            else if (provider.error != null && provider.vendors.isEmpty)
              SliverToBoxAdapter(child: _buildError(provider))
            else ...[
              if (provider.selectedCity.isEmpty)
                SliverToBoxAdapter(child: _buildPickCity())
              else ...[
                SliverToBoxAdapter(child: _buildVendorsRail(provider)),
                SliverToBoxAdapter(child: _buildOccasions(provider)),
                const SliverToBoxAdapter(child: SizedBox(height: 24)),
              ],
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildHeader(DiscoveryProvider provider) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 8, 20, 8),
      child: Row(
        children: [
          const PixelGoWordmark(),
          const Spacer(),
          TextButton.icon(
            onPressed: _changeLocation,
            icon: const Icon(Icons.location_on_outlined, size: 18, color: MistralColors.ink),
            label: Text(
              provider.selectedCity.isEmpty ? 'Pick a city' : provider.selectedCity,
              style: MistralType.bodyStrong,
            ),
            style: TextButton.styleFrom(padding: const EdgeInsets.symmetric(horizontal: 8)),
          ),
          Stack(
            children: [
              IconButton(
                icon: const Icon(Icons.notifications_outlined, color: MistralColors.ink),
                onPressed: _openNotifications,
              ),
              if (_unreadCount > 0)
                Positioned(
                  right: 10,
                  top: 10,
                  child: Container(
                    width: 8,
                    height: 8,
                    decoration: const BoxDecoration(color: MistralColors.orange, shape: BoxShape.circle),
                  ),
                ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildSearchPill(DiscoveryProvider provider) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 8, 20, 8),
      child: Material(
        color: MistralColors.steel950,
        borderRadius: BorderRadius.circular(999),
        child: InkWell(
          borderRadius: BorderRadius.circular(999),
          onTap: _openSearchSheet,
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            child: Row(
              children: [
                const Icon(Icons.search, color: MistralColors.orange, size: 22),
                const SizedBox(width: 10),
                Expanded(
                  child: Text(
                    _pillText(provider),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: MistralType.bodyStrong.copyWith(color: Colors.white),
                  ),
                ),
                const Icon(Icons.tune_outlined, color: MistralColors.muted, size: 20),
              ],
            ),
          ),
        ),
      ),
    );
  }

  // S4-05: entry point for the "What to book" chooser (hotel / resort /
  // banquet). The banquet card is the only in-app path to banquet venues.
  Widget _buildBookChooserEntry() {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 12, 20, 0),
      child: Material(
        color: MistralColors.surface,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: const BorderSide(color: MistralColors.line),
        ),
        clipBehavior: Clip.antiAlias,
        child: InkWell(
          onTap: () => context.push('/guest/book'),
          child: const Padding(
            padding: EdgeInsets.symmetric(horizontal: 16, vertical: 14),
            child: Row(
              children: [
                Icon(Icons.celebration_outlined, color: MistralColors.orange),
                SizedBox(width: 12),
                Expanded(
                  child: Text(
                    'What to book? Hotels, resorts & banquets',
                    style: TextStyle(fontWeight: FontWeight.w600),
                  ),
                ),
                Icon(Icons.chevron_right, color: MistralColors.muted),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildVerticalTabs(DiscoveryProvider provider) {
    final active = provider.activeModule;
    return SizedBox(
      height: 52,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 16),
        itemCount: _moduleMeta.length,
        itemBuilder: (context, index) {
          final meta = _moduleMeta[index];
          final code = meta['code'] as String;
          final isActive = active == code;
          return Padding(
            padding: const EdgeInsets.symmetric(horizontal: 4),
            child: InkWell(
              borderRadius: BorderRadius.circular(6),
              onTap: () {
                context.read<DiscoveryProvider>().setModuleFilter(code);
              },
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                decoration: BoxDecoration(
                  border: Border(
                    bottom: BorderSide(
                      color: isActive ? MistralColors.orange : Colors.transparent,
                      width: 2,
                    ),
                  ),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Icon(meta['icon'] as IconData,
                        size: 18, color: isActive ? MistralColors.ink : MistralColors.muted),
                    const SizedBox(width: 8),
                    Text(
                      meta['label'] as String,
                      style: isActive
                          ? MistralType.bodyStrong
                          : MistralType.body.copyWith(color: MistralColors.muted),
                    ),
                  ],
                ),
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildUpcomingTrip(DiscoveryProvider provider) {
    final booking = provider.upcomingBooking!;
    final name = booking['hotel_name']?.toString() ??
        booking['property_name']?.toString() ??
        booking['outlet_name']?.toString() ??
        'Your stay';
    final checkInRaw = booking['check_in']?.toString() ?? booking['checkin_date']?.toString() ?? '';
    final checkIn = DateTime.tryParse(checkInRaw);
    final days = checkIn?.difference(DateTime.now()).inDays;
    final when = checkIn == null
        ? ''
        : days != null && days <= 0
            ? 'Check-in ${DateFormat('EEE d MMM').format(checkIn)}'
            : 'Check-in in $days day${days == 1 ? '' : 's'} · ${DateFormat('EEE d MMM').format(checkIn)}';
    final image = booking['image']?.toString() ?? booking['photo']?.toString();

    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 16, 20, 4),
      child: Material(
        color: MistralColors.surface,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: const BorderSide(color: MistralColors.line),
        ),
        clipBehavior: Clip.antiAlias,
        child: InkWell(
          onTap: () {
            // S4-03: the upcoming trip IS the stay — make it active and
            // open My Stay instead of the account bookings list.
            context.read<BookingLookupProvider>().setActiveBooking(
                  Map<String, dynamic>.from(booking),
                );
            context.push('/guest/my-stay');
          },
          child: Padding(
            padding: const EdgeInsets.all(12),
            child: Row(
              children: [
                ClipRRect(
                  borderRadius: BorderRadius.circular(8),
                  child: image != null && image.isNotEmpty
                      ? Image.network(image, width: 56, height: 56, fit: BoxFit.cover,
                          errorBuilder: (_, _, _) => _tripPlaceholder())
                      : _tripPlaceholder(),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(name,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: MistralType.card),
                      const SizedBox(height: 4),
                      Text(when, style: MistralType.caption),
                    ],
                  ),
                ),
                const Text('Manage', style: MistralType.action),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _tripPlaceholder() {
    return Container(
      width: 56,
      height: 56,
      color: MistralColors.bgSoft,
      child: const Icon(Icons.hotel_outlined, color: MistralColors.muted),
    );
  }

  Widget _buildContinue(DiscoveryProvider provider) {
    final name = provider.lastViewedVendorName ?? '';
    final slug = provider.lastViewedVendorSlug ?? '';
    if (slug.isEmpty) return const SizedBox.shrink();
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 16, 20, 0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Continue where you left off', style: MistralType.section),
          const SizedBox(height: 12),
          Material(
            color: MistralColors.surface,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(12),
              side: const BorderSide(color: MistralColors.line),
            ),
            clipBehavior: Clip.antiAlias,
            child: InkWell(
              onTap: () => context.push('/discover/vendor/$slug'),
              child: Padding(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                child: Row(
                  children: [
                    const Icon(Icons.history, size: 20, color: MistralColors.ink),
                    const SizedBox(width: 10),
                    Expanded(
                      child: Text(name.isEmpty ? slug : name,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: MistralType.bodyStrong),
                    ),
                    const Icon(Icons.chevron_right, size: 20, color: MistralColors.muted),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildVendorsRail(DiscoveryProvider provider) {
    final vendors = provider.vendors;
    final city = provider.selectedCity;
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(20, 24, 20, 12),
          child: Text(
            'Places in $city',
            style: MistralType.section,
          ),
        ),
        if (vendors.isEmpty)
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 20),
            child: Container(
              width: double.infinity,
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: MistralColors.surface,
                border: Border.all(color: MistralColors.line),
                borderRadius: BorderRadius.circular(12),
              ),
              child: const Column(
                children: [
                  Icon(Icons.search_off_outlined, size: 32, color: MistralColors.muted),
                  SizedBox(height: 8),
                  Text('No places listed here yet', style: MistralType.bodyStrong),
                  SizedBox(height: 4),
                  Text('Try another city or vertical.', style: MistralType.caption),
                ],
              ),
            ),
          )
        else
          SizedBox(
            height: 272,
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 16),
              itemCount: vendors.length,
              itemBuilder: (context, index) => _buildVendorCard(vendors[index]),
            ),
          ),
      ],
    );
  }

  Widget _buildVendorCard(Map<String, dynamic> vendor) {
    final name = vendor['title']?.toString() ??
        vendor['name']?.toString() ??
        vendor['owner_name']?.toString() ??
        'Vendor';
    final slug = vendor['slug']?.toString() ?? '';
    final logo = vendor['logo']?.toString();
    final totalOutlets = vendor['total_outlets']?.toString() ?? '';
    final activeModules = _moduleMeta.where((m) => _outletCountFor(vendor, m['code'] as String) > 0).toList();

    return GestureDetector(
      onTap: () {
        if (slug.isNotEmpty) context.push('/discover/vendor/$slug');
      },
      child: Container(
        width: 180,
        margin: const EdgeInsets.only(right: 12),
        decoration: BoxDecoration(
          color: MistralColors.surface,
          borderRadius: BorderRadius.circular(12),
          border: Border.all(color: MistralColors.line),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (logo != null && logo.isNotEmpty)
              ClipRRect(
                borderRadius: const BorderRadius.vertical(top: Radius.circular(12)),
                child: Image.network(logo, height: 96, width: double.infinity, fit: BoxFit.cover,
                    errorBuilder: (_, _, _) => const SizedBox.shrink()),
              ),
            Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(name,
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                      style: MistralType.card),
                  const SizedBox(height: 4),
                  if (totalOutlets.isNotEmpty)
                    Text('$totalOutlets outlets', style: MistralType.caption),
                  if (activeModules.isNotEmpty) ...[
                    const SizedBox(height: 8),
                    Wrap(
                      spacing: 4,
                      runSpacing: 4,
                      children: activeModules.map((m) {
                        final count = _outletCountFor(vendor, m['code'] as String);
                        return Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                          decoration: BoxDecoration(
                            color: MistralColors.bgSoft,
                            borderRadius: BorderRadius.circular(999),
                          ),
                          child: Text(
                            '${m['label']} · $count',
                            style: MistralType.chip,
                          ),
                        );
                      }).toList(),
                    ),
                  ],
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildOccasions(DiscoveryProvider provider) {
    final tiles = _occasions.where((o) => provider.occasionOutlets.containsKey(o['module'])).toList();
    if (tiles.isEmpty) return const SizedBox.shrink();
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        const Padding(
          padding: EdgeInsets.fromLTRB(20, 24, 20, 12),
          child: Text('Book by occasion', style: MistralType.section),
        ),
        Padding(
          padding: const EdgeInsets.symmetric(horizontal: 20),
          child: GridView.builder(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 2,
              mainAxisSpacing: 12,
              crossAxisSpacing: 12,
              childAspectRatio: 1.5,
            ),
            itemCount: tiles.length,
            itemBuilder: (context, index) {
              final tile = tiles[index];
              final outlet = provider.occasionOutlets[tile['module']]!;
              final outletName = outlet['name']?.toString() ?? '';
              return Material(
                color: MistralColors.surface,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12),
                  side: const BorderSide(color: MistralColors.line),
                ),
                clipBehavior: Clip.antiAlias,
                child: InkWell(
                  onTap: () {
                    // S4-06: the Wedding tile is the banquet flow — venues,
                    // not a generic search of banquet outlets.
                    if (tile['module'] == 'banquet') {
                      Navigator.of(context).push(
                        MaterialPageRoute(builder: (_) => const BanquetVenuesScreen()),
                      );
                      return;
                    }
                    context.read<DiscoveryProvider>().setModuleFilter(tile['module'] as String);
                    context.push('/guest/search');
                  },
                  child: Padding(
                    padding: const EdgeInsets.all(12),
                    child: Row(
                      children: [
                        Icon(tile['icon'] as IconData, size: 22, color: MistralColors.ink),
                        const SizedBox(width: 8),
                        Expanded(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(tile['label'] as String, style: MistralType.bodyStrong),
                              if (outletName.isNotEmpty)
                                Text(outletName,
                                    maxLines: 2,
                                    overflow: TextOverflow.ellipsis,
                                    style: MistralType.caption),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              );
            },
          ),
        ),
      ],
    );
  }

  Widget _buildPickCity() {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 24, 20, 12),
      child: Container(
        width: double.infinity,
        padding: const EdgeInsets.all(20),
        decoration: BoxDecoration(
          color: MistralColors.surface,
          border: Border.all(color: MistralColors.line),
          borderRadius: BorderRadius.circular(12),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('Pick a city to start', style: MistralType.section),
            const SizedBox(height: 8),
            const Text('Places, restaurants, banquets and bars are listed by city.',
                style: MistralType.body),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _changeLocation,
                child: const Text('CHOOSE CITY'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildError(DiscoveryProvider provider) {
    return Padding(
      padding: const EdgeInsets.all(24),
      child: Column(
        children: [
          const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
          const SizedBox(height: 16),
          Text((provider.error ?? 'Something went wrong').replaceFirst('Exception: ', ''),
              textAlign: TextAlign.center, style: MistralType.body),
          const SizedBox(height: 16),
          SizedBox(
            width: double.infinity,
            child: ElevatedButton(
              onPressed: () => provider.fetchVendors(),
              child: const Text('RETRY'),
            ),
          ),
        ],
      ),
    );
  }
}

class _HomeSkeleton extends StatelessWidget {
  const _HomeSkeleton();

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 24, 20, 0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(height: 20, width: 160, color: MistralColors.bgTert),
          const SizedBox(height: 12),
          SizedBox(
            height: 272,
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              itemCount: 3,
              itemBuilder: (_, _) => Container(
                width: 180,
                margin: const EdgeInsets.only(right: 12),
                decoration: BoxDecoration(
                  color: MistralColors.bgSoft,
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}

/// Search sheet: city, dates, guests/rooms, vertical. Progressive
/// disclosure (Airbnb pattern): the home pill is one tap, the sheet holds
/// the fields. Values persist to DiscoveryProvider.lastSearchFilters.
class _SearchSheet extends StatefulWidget {
  final VoidCallback onSearch;
  const _SearchSheet({required this.onSearch});

  @override
  State<_SearchSheet> createState() => _SearchSheetState();
}

class _SearchSheetState extends State<_SearchSheet> {
  DateTime? _checkIn;
  DateTime? _checkOut;
  int _adults = 2;
  int _children = 0;
  int _rooms = 1;

  @override
  void initState() {
    super.initState();
    final filters = context.read<DiscoveryProvider>().lastSearchFilters;
    _checkIn = _parseDate(filters['check_in']?.toString());
    _checkOut = _parseDate(filters['checkout']?.toString());
    _adults = (filters['adults'] as num?)?.toInt() ?? 2;
    _children = (filters['children'] as num?)?.toInt() ?? 0;
    _rooms = (filters['rooms'] as num?)?.toInt() ?? 1;
  }

  DateTime? _parseDate(String? raw) {
    if (raw == null || raw.isEmpty) return null;
    return DateTime.tryParse(raw);
  }

  Future<void> _pickDate(bool isCheckIn) async {
    final now = DateTime.now();
    final picked = await showDatePicker(
      context: context,
      initialDate: (isCheckIn ? _checkIn : _checkOut) ?? now.add(const Duration(days: 1)),
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
    );
    if (picked == null) return;
    setState(() {
      if (isCheckIn) {
        _checkIn = picked;
        if (_checkOut != null && !_checkOut!.isAfter(picked)) {
          _checkOut = picked.add(const Duration(days: 1));
        }
      } else {
        _checkOut = picked;
      }
    });
  }

  Widget _stepper(String label, int value, VoidCallback onMinus, VoidCallback onPlus) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: MistralType.bodyStrong),
        Row(
          children: [
            IconButton(
              icon: const Icon(Icons.remove_circle_outline),
              onPressed: value > 0 ? onMinus : null,
            ),
            SizedBox(width: 28, child: Center(child: Text('$value', style: MistralType.bodyStrong))),
            IconButton(
              icon: const Icon(Icons.add_circle_outline),
              onPressed: onPlus,
            ),
          ],
        ),
      ],
    );
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final dateFmt = DateFormat('EEE d MMM');
    return SafeArea(
      child: Padding(
        padding: EdgeInsets.only(
          left: 20,
          right: 20,
          top: 12,
          bottom: MediaQuery.of(context).viewInsets.bottom + 20,
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Center(
              child: Container(width: 40, height: 4, decoration: BoxDecoration(
                color: MistralColors.line, borderRadius: BorderRadius.circular(2))),
            ),
            const SizedBox(height: 16),
            const Text('Search', style: MistralType.screen),
            const SizedBox(height: 16),
            ListTile(
              contentPadding: EdgeInsets.zero,
              leading: const Icon(Icons.location_on_outlined, color: MistralColors.ink),
              title: Text(provider.selectedCity.isEmpty ? 'Pick a city' : provider.selectedCity,
                  style: MistralType.bodyStrong),
              trailing: const Icon(Icons.chevron_right, color: MistralColors.muted),
              onTap: () async {
                await Navigator.of(context).push(
                  MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
                );
              },
            ),
            const Divider(),
            ListTile(
              contentPadding: EdgeInsets.zero,
              leading: const Icon(Icons.calendar_today_outlined, color: MistralColors.ink),
              title: Text(_checkIn == null ? 'Check-in date' : 'Check-in · ${dateFmt.format(_checkIn!)}',
                  style: MistralType.bodyStrong),
              trailing: const Icon(Icons.chevron_right, color: MistralColors.muted),
              onTap: () => _pickDate(true),
            ),
            ListTile(
              contentPadding: EdgeInsets.zero,
              leading: const Icon(Icons.calendar_today_outlined, color: MistralColors.ink),
              title: Text(_checkOut == null ? 'Check-out date' : 'Check-out · ${dateFmt.format(_checkOut!)}',
                  style: MistralType.bodyStrong),
              trailing: const Icon(Icons.chevron_right, color: MistralColors.muted),
              onTap: () => _pickDate(false),
            ),
            const Divider(),
            _stepper('Adults', _adults, () => setState(() => _adults = (_adults - 1).clamp(1, 10)),
                () => setState(() => _adults = (_adults + 1).clamp(1, 10))),
            _stepper('Children', _children, () => setState(() => _children = (_children - 1).clamp(0, 10)),
                () => setState(() => _children = (_children + 1).clamp(0, 10))),
            _stepper('Rooms', _rooms, () => setState(() => _rooms = (_rooms - 1).clamp(1, 10)),
                () => setState(() => _rooms = (_rooms + 1).clamp(1, 10))),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: () {
                  provider.saveSearchFilters(
                    adults: _adults,
                    children: _children,
                    rooms: _rooms,
                    checkIn: _checkIn == null ? null : DateFormat('yyyy-MM-dd').format(_checkIn!),
                    checkOut: _checkOut == null ? null : DateFormat('yyyy-MM-dd').format(_checkOut!),
                  );
                  widget.onSearch();
                },
                child: const Text('SEARCH'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

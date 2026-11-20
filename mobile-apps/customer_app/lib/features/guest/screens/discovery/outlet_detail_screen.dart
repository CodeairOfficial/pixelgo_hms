import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:go_router/go_router.dart';
import 'package:provider/provider.dart';
import '../../../auth/providers/auth_provider.dart';
import '../../providers/discovery_provider.dart';
import '../banquet_booking_screen.dart';
import '../resort_packages_screen.dart';

class OutletDetailScreen extends StatefulWidget {
  final int outletId;

  const OutletDetailScreen({super.key, required this.outletId});

  @override
  State<OutletDetailScreen> createState() => _OutletDetailScreenState();
}

class _OutletDetailScreenState extends State<OutletDetailScreen> {
  List<Map<String, dynamic>> _rooms = [];
  bool _loadingRooms = false;
  String? _roomsError;
  Map<String, dynamic>? _reviewsData;
  bool _loadingReviews = false;
  String? _reviewsError;

  // Phase 5: Dining & Bar State
  List<Map<String, dynamic>> _menuCategories = [];
  List<Map<String, dynamic>> _menuItems = [];
  bool _loadingMenu = false;
  String? _menuError;
  int? _selectedMenuCategoryId;
  final Map<int, int> _diningCart = {}; // itemId -> qty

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
      setState(() {
        _rooms = [];
        _menuCategories = [];
        _menuItems = [];
        _diningCart.clear();
        _reviewsData = null;
        _roomsError = null;
        _menuError = null;
        _reviewsError = null;
      });
      context.read<DiscoveryProvider>().fetchOutletDetail(widget.outletId);
      _fetchRooms();
      _fetchReviews();
    }
  }

  Future<void> _fetchReviews() async {
    setState(() {
      _loadingReviews = true;
      _reviewsError = null;
    });
    try {
      final res = await context.read<DiscoveryProvider>().fetchOutletReviews(widget.outletId);
      if (mounted) setState(() => _reviewsData = res);
    } catch (e) {
      if (mounted) setState(() => _reviewsError = e.toString().replaceFirst('Exception: ', ''));
    }
    if (mounted) setState(() => _loadingReviews = false);
  }

  Future<void> _fetchRooms() async {
    setState(() {
      _loadingRooms = true;
      _roomsError = null;
    });
    try {
      final api = context.read<DiscoveryProvider>();
      await api.fetchOutletDetail(widget.outletId);
      final outlet = api.selectedOutlet;
      if (outlet != null) {
        final rooms = outlet['rooms'] as List<dynamic>? ??
            outlet['room_types'] as List<dynamic>? ??
            [];
        _rooms = rooms.cast<Map<String, dynamic>>();

        final mod = (outlet['module'] ?? outlet['module_code'] ?? '').toString();
        if (mod == 'restaurant' || mod == 'bar') {
          _fetchDiningMenu(mod);
        }
      }
    } catch (e) {
      if (mounted) setState(() => _roomsError = e.toString().replaceFirst('Exception: ', ''));
    }
    if (mounted) setState(() => _loadingRooms = false);
  }

  Future<void> _fetchDiningMenu(String module) async {
    setState(() {
      _loadingMenu = true;
      _menuError = null;
    });
    try {
      final provider = context.read<DiscoveryProvider>();
      final res = module == 'bar'
          ? await provider.fetchBarMenu(widget.outletId)
          : await provider.fetchRestaurantMenu(widget.outletId);
      final cats = (res['categories'] as List<dynamic>? ?? []).cast<Map<String, dynamic>>();
      final items = (res['items'] as List<dynamic>? ?? []).cast<Map<String, dynamic>>();
      if (mounted) {
        setState(() {
          _menuCategories = cats;
          _menuItems = items;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _menuError = e.toString().replaceFirst('Exception: ', ''));
    }
    if (mounted) setState(() => _loadingMenu = false);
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
              const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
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
    final propertyAmenities = (outlet['amenities'] as List<dynamic>? ?? []).cast<dynamic>();
    final propertyFacilities = (outlet['facilities'] as List<dynamic>? ?? []).cast<dynamic>();
    final extraServices = (outlet['extra_services'] as List<dynamic>? ?? outlet['premium_services'] as List<dynamic>? ?? []).cast<dynamic>();
    final isHotel = moduleCode == 'hotel' || moduleCode == 'resort';
    final isDiningOrBar = moduleCode == 'restaurant' || moduleCode == 'bar';
    final isBanquet = moduleCode == 'banquet';
    final isResort = moduleCode == 'resort';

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
                  color: provider.isSaved(outletId: widget.outletId) ? MistralColors.orange : Colors.white,
                ),
                tooltip: 'Save to Wishlist',
                onPressed: () async {
                  final auth = context.read<AuthProvider>();
                  if (!auth.isAuthenticated) {
                    context.push('/login');
                    return;
                  }
                  try {
                    final isSaved = await provider.toggleWishlist(outletId: widget.outletId);
                    if (mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(
                        SnackBar(
                          content: Text(isSaved ? 'Added to Saved' : 'Removed from Saved'),
                          duration: const Duration(seconds: 1),
                        ),
                      );
                    }
                  } catch (_) {
                    if (mounted) {
                      ScaffoldMessenger.of(context).showSnackBar(
                        const SnackBar(content: Text('Could not save — try again')),
                      );
                    }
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
                              colors: [Colors.transparent, MistralColors.muted],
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
                  if (isHotel && (propertyAmenities.isNotEmpty || propertyFacilities.isNotEmpty)) ...[
                    const SizedBox(height: 12),
                    Card(
                      elevation: 0,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                        side: const BorderSide(color: MistralColors.line),
                      ),
                      clipBehavior: Clip.antiAlias,
                      child: ExpansionTile(
                        leading: const Icon(Icons.room_service_outlined, color: MistralColors.steel950),
                        title: Text(
                          'Amenities & Facilities (${propertyAmenities.length + propertyFacilities.length})',
                          style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
                        ),
                        childrenPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
                        children: [
                          Wrap(
                            spacing: 8,
                            runSpacing: 8,
                            children: [
                              ...propertyAmenities.map((a) {
                                final t = a is Map ? (a['name']?.toString() ?? a['title']?.toString() ?? '') : a.toString();
                                if (t.isEmpty) return const SizedBox.shrink();
                                return Chip(
                                  avatar: Icon(_getAmenityIcon(t), size: 16, color: theme.colorScheme.primary),
                                  label: Text(t, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w500)),
                                  backgroundColor: theme.colorScheme.primaryContainer.withOpacity(0.35),
                                  side: BorderSide(color: theme.colorScheme.primary.withOpacity(0.2)),
                                );
                              }),
                              ...propertyFacilities.map((f) {
                                final t = f is Map ? (f['name']?.toString() ?? f['title']?.toString() ?? '') : f.toString();
                                if (t.isEmpty) return const SizedBox.shrink();
                                return Chip(
                                  avatar: const Icon(Icons.star_outline, size: 16, color: MistralColors.orangeDeep),
                                  label: Text(t, style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w500)),
                                  backgroundColor: MistralColors.orangeLight.withOpacity(0.25),
                                  side: const BorderSide(color: MistralColors.orangeLight),
                                );
                              }),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ],
                  if (isHotel && extraServices.isNotEmpty) ...[
                    const SizedBox(height: 8),
                    Card(
                      elevation: 0,
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                        side: const BorderSide(color: MistralColors.line),
                      ),
                      clipBehavior: Clip.antiAlias,
                      child: ExpansionTile(
                        leading: const Icon(Icons.workspace_premium, color: MistralColors.orangeDeep),
                        title: Text(
                          'Premium Services & Add-ons (${extraServices.length})',
                          style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
                        ),
                        subtitle: const Text('Available to add during room reservation', style: TextStyle(fontSize: 12, color: MistralColors.muted)),
                        childrenPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
                        children: extraServices.map((svc) {
                          if (svc is! Map) return const SizedBox.shrink();
                          final sName = svc['name']?.toString() ?? 'Service';
                          final sCost = (svc['cost'] as num?)?.toDouble() ?? 0.0;
                          return Padding(
                            padding: const EdgeInsets.only(bottom: 8),
                            child: Row(
                              children: [
                                const Icon(Icons.add_circle_outline, color: MistralColors.orangeDeep, size: 16),
                                const SizedBox(width: 8),
                                Expanded(child: Text(sName, style: const TextStyle(fontSize: 13))),
                                Text('₹${sCost.toStringAsFixed(0)}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                              ],
                            ),
                          );
                        }).toList(),
                      ),
                    ),
                  ],
                  if (isHotel && _rooms.isNotEmpty) ...[
                    const SizedBox(height: 24),
                    Text('Rooms & Prices',
                        style: theme.textTheme.titleLarge
                            ?.copyWith(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 12),
                    ..._rooms.map((room) => _buildRoomCard(room, theme)),
                  ],
                  if (isHotel && _roomsError != null && !_loadingRooms) ...[
                    const SizedBox(height: 24),
                    Text('Rooms & Prices',
                        style: theme.textTheme.titleLarge
                            ?.copyWith(fontWeight: FontWeight.bold)),
                    const SizedBox(height: 12),
                    Card(
                      child: Padding(
                        padding: const EdgeInsets.all(16),
                        child: Row(
                          children: [
                            Expanded(child: Text('Could not load rooms: $_roomsError')),
                            TextButton(onPressed: _fetchRooms, child: const Text('Retry')),
                          ],
                        ),
                      ),
                    ),
                  ],
                  if (isHotel && _rooms.isEmpty && _roomsError == null && !_loadingRooms) ...[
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
                  // Phase 5: Dining & Bar Section
                  if (isDiningOrBar) ...[
                    const SizedBox(height: 20),
                    _buildTableReservationBanner(theme, moduleCode),
                    const SizedBox(height: 24),
                    _buildDiningMenuSection(theme, moduleCode),
                  ],
                  // Banquet Section
                  if (isBanquet) ...[
                    const SizedBox(height: 20),
                    _buildBanquetSection(theme, outlet),
                  ],
                  // Resort Packages Section
                  if (isResort) ...[
                    const SizedBox(height: 20),
                    _buildResortSection(theme, outlet, name),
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
      bottomNavigationBar: _diningCart.isNotEmpty
          ? _buildDiningCartBar(theme, moduleCode)
          : null,
    );
  }

  Widget _buildBanquetSection(ThemeData theme, Map<String, dynamic> outlet) {
    final primary = theme.colorScheme.primary;
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(14),
        side: BorderSide(color: primary.withValues(alpha: 0.2)),
      ),
      color: MistralColors.bgSoft,
      child: Padding(
        padding: const EdgeInsets.all(18),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: BoxDecoration(
                    color: primary.withValues(alpha: 0.12),
                    shape: BoxShape.circle,
                  ),
                  child: Icon(Icons.celebration, color: primary, size: 26),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Banquet & Event Booking',
                        style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                      ),
                      const SizedBox(height: 3),
                      Text(
                        'Weddings, corporate meets, parties & celebrations',
                        style: TextStyle(fontSize: 12, color: MistralColors.ink2),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (_) => BanquetBookingScreen(venue: outlet),
                    ),
                  );
                },
                icon: const Icon(Icons.event_available, size: 18),
                label: const Text('Reserve Event / Banquet Date'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: primary,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 13),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildResortSection(ThemeData theme, Map<String, dynamic> outlet, String name) {
    final rawOwnerId = outlet['owner_id'] ?? outlet['user_id'] ?? widget.outletId;
    final ownerId = rawOwnerId is int ? rawOwnerId : (int.tryParse(rawOwnerId.toString()) ?? widget.outletId);

    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(14),
        side: const BorderSide(color: Color(0x3310B981)),
      ),
      color: const Color(0xFFF0FDF4),
      child: Padding(
        padding: const EdgeInsets.all(18),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  padding: const EdgeInsets.all(12),
                  decoration: const BoxDecoration(
                    color: Color(0xFFD1FAE5),
                    shape: BoxShape.circle,
                  ),
                  child: const Icon(Icons.holiday_village, color: Color(0xFF059669), size: 26),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      const Text(
                        'Day Outing & Stay Packages',
                        style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16, color: Color(0xFF065F46)),
                      ),
                      const SizedBox(height: 3),
                      const Text(
                        'All-inclusive day picnics, adventure & luxury stays',
                        style: TextStyle(fontSize: 12, color: Color(0xFF047857)),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (_) => ResortPackagesScreen(
                        ownerId: ownerId,
                        resortName: name,
                      ),
                    ),
                  );
                },
                icon: const Icon(Icons.explore, size: 18),
                label: const Text('Explore Resort Packages'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF059669),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 13),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildTableReservationBanner(ThemeData theme, String moduleCode) {
    final isBar = moduleCode == 'bar';
    return Card(
      elevation: 1,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: BorderSide(color: isBar ? MistralColors.sky : MistralColors.bgSoft),
      ),
      color: isBar ? MistralColors.sky : MistralColors.bgSoft,
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          children: [
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: isBar ? MistralColors.sky : MistralColors.bgSoft,
                shape: BoxShape.circle,
              ),
              child: Icon(
                isBar ? Icons.local_bar : Icons.restaurant,
                color: isBar ? MistralColors.blue : MistralColors.orangeDeep,
                size: 24,
              ),
            ),
            const SizedBox(width: 14),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    isBar ? 'Reserve Lounge / Bar Table' : 'Reserve a Dining Table',
                    style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                  ),
                  const SizedBox(height: 2),
                  Text(
                    'Instant confirmation with zero advance fee',
                    style: TextStyle(fontSize: 12, color: MistralColors.ink2),
                  ),
                ],
              ),
            ),
            ElevatedButton(
              onPressed: () => _openTableReservationSheet(isBar),
              style: ElevatedButton.styleFrom(
                backgroundColor: isBar ? MistralColors.blue : MistralColors.orange,
                foregroundColor: isBar ? Colors.white : Colors.black,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
              ),
              child: const Text('Book Table', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold)),
            ),
          ],
        ),
      ),
    );
  }

  // S4-24/S4-31: table reservation. Slots come from the server
  // (GET /api/public/restaurants|bars/{id}/slots?date=...&type=...);
  // when the venue has no configured slots the guest picks a time
  // instead of being shown invented slot times. Bar reservations collect
  // date of birth + age confirmation (server age gate, 21+). Login is
  // required before reserving. A missing reservation number is an error,
  // never "CONFIRMED".
  void _openTableReservationSheet(bool isBar) {
    if (!context.read<AuthProvider>().isAuthenticated) {
      context.push('/login');
      return;
    }
    int guests = 2;
    DateTime selectedDate = DateTime.now();
    final nameCtrl = TextEditingController();
    final phoneCtrl = TextEditingController();
    final notesCtrl = TextEditingController();

    final user = context.read<AuthProvider>().user;
    if (user != null) {
      final fname = user['firstname']?.toString() ?? '';
      final lname = user['lastname']?.toString() ?? '';
      final fullName = '$fname $lname'.trim();
      if (fullName.isNotEmpty) nameCtrl.text = fullName;
      final mobile = user['mobile']?.toString() ?? '';
      if (mobile.isNotEmpty) phoneCtrl.text = mobile;
    }

    List<Map<String, dynamic>> slots = [];
    bool slotsLoading = true;
    String? slotsError;
    int? selectedSlotId;
    String? selectedSlotStart;
    TimeOfDay customTime = const TimeOfDay(hour: 19, minute: 30);
    DateTime? dob;
    var ageConfirmed = false;
    bool submitting = false;

    String dateStr(DateTime d) =>
        '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) {
          Future<void> loadSlots() async {
            setModalState(() {
              slotsLoading = true;
              slotsError = null;
              selectedSlotId = null;
              selectedSlotStart = null;
            });
            try {
              final fetched = await context.read<DiscoveryProvider>().fetchOutletSlots(
                    outletId: widget.outletId,
                    date: dateStr(selectedDate),
                    type: isBar ? 'bar' : 'restaurant',
                  );
              setModalState(() {
                slots = fetched;
                slotsLoading = false;
              });
            } catch (e) {
              setModalState(() {
                slots = [];
                slotsLoading = false;
                slotsError = e.toString().replaceFirst('Exception: ', '');
              });
            }
          }

          // First load, once the sheet is built.
          WidgetsBinding.instance.addPostFrameCallback((_) {
            if (slotsLoading && slotsError == null && slots.isEmpty) loadSlots();
          });

          return Padding(
            padding: EdgeInsets.only(
              top: 20,
              left: 20,
              right: 20,
              bottom: MediaQuery.of(context).viewInsets.bottom + 20,
            ),
            child: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        isBar ? 'Bar Table Reservation' : 'Dining Table Reservation',
                        style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                      ),
                      IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(ctx)),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Number of Guests', style: TextStyle(fontWeight: FontWeight.w600)),
                      Row(
                        children: [
                          IconButton(
                            icon: const Icon(Icons.remove_circle_outline),
                            onPressed: guests > 1 ? () => setModalState(() => guests--) : null,
                          ),
                          Text('$guests Guests', style: const TextStyle(fontWeight: FontWeight.bold)),
                          IconButton(
                            icon: const Icon(Icons.add_circle_outline),
                            onPressed: () => setModalState(() => guests++),
                          ),
                        ],
                      ),
                    ],
                  ),
                  const Divider(height: 20),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Reservation Date', style: TextStyle(fontWeight: FontWeight.w600)),
                      TextButton.icon(
                        icon: const Icon(Icons.calendar_today, size: 16),
                        label: Text('${selectedDate.day}/${selectedDate.month}/${selectedDate.year}'),
                        onPressed: () async {
                          final picked = await showDatePicker(
                            context: context,
                            initialDate: selectedDate,
                            firstDate: DateTime.now(),
                            lastDate: DateTime.now().add(const Duration(days: 60)),
                          );
                          if (picked != null) {
                            setModalState(() => selectedDate = picked);
                            loadSlots();
                          }
                        },
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  const Text('Time Slot', style: TextStyle(fontWeight: FontWeight.w600)),
                  const SizedBox(height: 8),
                  if (slotsLoading)
                    const Padding(
                      padding: EdgeInsets.symmetric(vertical: 12),
                      child: Center(child: CircularProgressIndicator()),
                    )
                  else if (slotsError != null)
                    Card(
                      child: Padding(
                        padding: const EdgeInsets.all(12),
                        child: Row(
                          children: [
                            Expanded(child: Text('Could not load time slots: $slotsError')),
                            TextButton(onPressed: loadSlots, child: const Text('Retry')),
                          ],
                        ),
                      ),
                    )
                  else if (slots.isEmpty)
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text(
                          'This venue has no time slots configured for this date — pick a time and the venue will confirm.',
                          style: TextStyle(color: MistralColors.muted),
                        ),
                        const SizedBox(height: 8),
                        OutlinedButton.icon(
                          icon: const Icon(Icons.access_time),
                          label: Text(customTime.format(context)),
                          onPressed: () async {
                            final picked = await showTimePicker(context: context, initialTime: customTime);
                            if (picked != null) setModalState(() => customTime = picked);
                          },
                        ),
                      ],
                    )
                  else
                    Wrap(
                      spacing: 8,
                      runSpacing: 8,
                      children: slots.map((s) {
                        final id = (s['id'] as num?)?.toInt();
                        final isFull = s['is_full'] == true;
                        final remaining = s['seats_remaining'];
                        final label = s['label']?.toString() ??
                            (s['slot_start']?.toString() ?? '').substring(0, 5);
                        final sel = selectedSlotId == id;
                        return ChoiceChip(
                          label: Text(isFull
                              ? '$label (full)'
                              : remaining != null
                                  ? '$label · $remaining left'
                                  : label),
                          selected: sel,
                          selectedColor: isBar ? MistralColors.blue : MistralColors.orange,
                          labelStyle: TextStyle(
                            color: sel ? (isBar ? Colors.white : Colors.black) : MistralColors.ink2,
                            fontWeight: sel ? FontWeight.bold : FontWeight.normal,
                          ),
                          onSelected: isFull
                              ? null
                              : (selected) {
                                  if (selected) {
                                    setModalState(() {
                                      selectedSlotId = id;
                                      selectedSlotStart = s['slot_start']?.toString();
                                    });
                                  }
                                },
                        );
                      }).toList(),
                    ),
                  if (isBar) ...[
                    const SizedBox(height: 16),
                    const Text(
                      'Bar reservations are for guests 21 and older — please confirm your date of birth.',
                      style: TextStyle(fontWeight: FontWeight.w600),
                    ),
                    const SizedBox(height: 8),
                    Row(
                      children: [
                        Expanded(
                          child: Text(dob == null
                              ? 'Date of birth: not set'
                              : 'Date of birth: ${dob!.day}/${dob!.month}/${dob!.year}'),
                        ),
                        TextButton(
                          onPressed: () async {
                            final picked = await showDatePicker(
                              context: context,
                              initialDate: DateTime.now().subtract(const Duration(days: 365 * 25)),
                              firstDate: DateTime(1900),
                              lastDate: DateTime.now(),
                            );
                            if (picked != null) setModalState(() => dob = picked);
                          },
                          child: const Text('Pick date'),
                        ),
                      ],
                    ),
                    CheckboxListTile(
                      contentPadding: EdgeInsets.zero,
                      title: const Text('I confirm I am 21 or older'),
                      value: ageConfirmed,
                      onChanged: (v) => setModalState(() => ageConfirmed = v ?? false),
                    ),
                  ],
                  const SizedBox(height: 16),
                  TextField(
                    controller: nameCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Guest Full Name *',
                      prefixIcon: Icon(Icons.person_outline),
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: phoneCtrl,
                    keyboardType: TextInputType.phone,
                    decoration: const InputDecoration(
                      labelText: 'Contact Phone Number *',
                      prefixIcon: Icon(Icons.phone_outlined),
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: notesCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Special Requests / Seating Preference (Optional)',
                      prefixIcon: Icon(Icons.note_alt_outlined),
                      border: OutlineInputBorder(),
                    ),
                  ),
                  const SizedBox(height: 20),
                  SizedBox(
                    width: double.infinity,
                    height: 48,
                    child: ElevatedButton(
                      onPressed: submitting
                          ? null
                          : () async {
                              if (nameCtrl.text.trim().isEmpty || phoneCtrl.text.trim().isEmpty) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  const SnackBar(content: Text('Please fill name and phone number')),
                                );
                                return;
                              }
                              if (isBar && (dob == null || !ageConfirmed)) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  const SnackBar(content: Text('Bar reservations need your date of birth and age confirmation.')),
                                );
                                return;
                              }
                              String timeSlot;
                              if (slots.isNotEmpty) {
                                if (selectedSlotId == null) {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    const SnackBar(content: Text('Please pick a time slot')),
                                  );
                                  return;
                                }
                                timeSlot = (selectedSlotStart ?? '').length >= 5
                                    ? selectedSlotStart!.substring(0, 5)
                                    : '19:30';
                              } else {
                                timeSlot =
                                    '${customTime.hour.toString().padLeft(2, '0')}:${customTime.minute.toString().padLeft(2, '0')}';
                              }
                              setModalState(() => submitting = true);
                              try {
                                final res = await context.read<DiscoveryProvider>().bookDiningTable(
                                  outletId: widget.outletId,
                                  guestName: nameCtrl.text.trim(),
                                  guestPhone: phoneCtrl.text.trim(),
                                  guestsCount: guests,
                                  reservationDate: dateStr(selectedDate),
                                  timeSlot: timeSlot,
                                  specialRequests: notesCtrl.text.trim(),
                                  reservationType: isBar ? 'bar' : 'restaurant',
                                  outletSlotId: selectedSlotId,
                                  dateOfBirth: dob == null ? null : dateStr(dob!),
                                  ageConfirmed: isBar ? ageConfirmed : null,
                                );
                                final resData = res['reservation'] as Map<String, dynamic>? ?? {};
                                final resNumber = resData['reservation_number']?.toString();
                                if (resNumber == null || resNumber.isEmpty) {
                                  throw Exception('Reservation was saved but no reservation number came back. Please check My Bookings.');
                                }
                                if (mounted) {
                                  Navigator.pop(ctx);
                                  _showReservationVoucher(resNumber, timeSlot, dateStr(selectedDate), guests);
                                }
                              } catch (e) {
                                setModalState(() => submitting = false);
                                if (mounted) {
                                  ScaffoldMessenger.of(context).showSnackBar(
                                    SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
                                  );
                                }
                              }
                            },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: isBar ? MistralColors.blue : MistralColors.orange,
                        foregroundColor: isBar ? Colors.white : Colors.black,
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                      ),
                      child: submitting
                          ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                          : const Text('CONFIRM RESERVATION', style: TextStyle(fontWeight: FontWeight.bold)),
                    ),
                  ),
                  const SizedBox(height: 8),
                ],
              ),
            ),
          );
        },
      ),
    );
  }


  void _showReservationVoucher(String resNum, String slot, String date, int guests) {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.check_circle, color: MistralColors.green, size: 54),
            const SizedBox(height: 12),
            const Text('Table Reserved!', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 6),
            Text('Booking #$resNum', style: const TextStyle(fontWeight: FontWeight.bold, color: MistralColors.muted)),
            const SizedBox(height: 16),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(color: MistralColors.bgSoft, borderRadius: BorderRadius.circular(8)),
              child: Column(
                children: [
                  Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                    const Text('Date & Time'),
                    Text('$date · $slot', style: const TextStyle(fontWeight: FontWeight.bold)),
                  ]),
                  const SizedBox(height: 6),
                  Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                    const Text('Party Size'),
                    Text('$guests Guests', style: const TextStyle(fontWeight: FontWeight.bold)),
                  ]),
                ],
              ),
            ),
          ],
        ),
        actions: [
          ElevatedButton(onPressed: () => Navigator.pop(ctx), child: const Text('Done')),
        ],
      ),
    );
  }

  Widget _buildDiningMenuSection(ThemeData theme, String moduleCode) {
    if (_loadingMenu) {
      return const Center(child: Padding(padding: EdgeInsets.all(16), child: CircularProgressIndicator()));
    }
    if (_menuError != null) {
      return Card(
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Row(
            children: [
              Expanded(child: Text('Could not load menu: $_menuError')),
              TextButton(
                onPressed: () => _fetchDiningMenu(moduleCode),
                child: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    final filteredItems = _selectedMenuCategoryId == null
        ? _menuItems
        : _menuItems.where((i) => (i['category_id'] as num?)?.toInt() == _selectedMenuCategoryId).toList();

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          moduleCode == 'bar' ? 'Drinks & Cocktails Menu' : 'Food Menu',
          style: theme.textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold),
        ),
        const SizedBox(height: 12),
        if (_menuCategories.isNotEmpty) ...[
          SizedBox(
            height: 38,
            child: ListView(
              scrollDirection: Axis.horizontal,
              children: [
                Padding(
                  padding: const EdgeInsets.only(right: 8),
                  child: ChoiceChip(
                    label: const Text('All Items'),
                    selected: _selectedMenuCategoryId == null,
                    onSelected: (sel) {
                      if (sel) setState(() => _selectedMenuCategoryId = null);
                    },
                  ),
                ),
                ..._menuCategories.map((c) {
                  final catId = (c['id'] as num?)?.toInt();
                  final sel = _selectedMenuCategoryId == catId;
                  return Padding(
                    padding: const EdgeInsets.only(right: 8),
                    child: ChoiceChip(
                      label: Text(c['name']?.toString() ?? 'Category'),
                      selected: sel,
                      onSelected: (selected) {
                        setState(() => _selectedMenuCategoryId = selected ? catId : null);
                      },
                    ),
                  );
                }),
              ],
            ),
          ),
          const SizedBox(height: 12),
        ],
        if (filteredItems.isEmpty)
          const Padding(
            padding: EdgeInsets.all(16),
            child: Center(child: Text('No menu items available in this category.')),
          )
        else
          ...filteredItems.map((item) {
            final id = (item['id'] as num?)?.toInt() ?? 0;
            final name = item['name']?.toString() ?? 'Item';
            final desc = item['description']?.toString() ?? '';
            final price = item['price'] ?? 0;
            final qty = _diningCart[id] ?? 0;

            return Card(
              margin: const EdgeInsets.only(bottom: 10),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              child: Padding(
                padding: const EdgeInsets.all(12),
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(name, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.bold)),
                          if (desc.isNotEmpty) ...[
                            const SizedBox(height: 4),
                            Text(desc, style: TextStyle(fontSize: 12, color: MistralColors.muted), maxLines: 2),
                          ],
                          const SizedBox(height: 6),
                          Text('₹$price', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                        ],
                      ),
                    ),
                    const SizedBox(width: 12),
                    qty == 0
                        ? OutlinedButton(
                            onPressed: () {
                              setState(() => _diningCart[id] = 1);
                            },
                            style: OutlinedButton.styleFrom(
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(6)),
                              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
                            ),
                            child: const Text('ADD'),
                          )
                        : Container(
                            decoration: BoxDecoration(
                              color: MistralColors.mint,
                              borderRadius: BorderRadius.circular(6),
                              border: Border.all(color: MistralColors.mint),
                            ),
                            child: Row(
                              children: [
                                IconButton(
                                  icon: const Icon(Icons.remove, size: 16),
                                  onPressed: () {
                                    setState(() {
                                      if (qty > 1) {
                                        _diningCart[id] = qty - 1;
                                      } else {
                                        _diningCart.remove(id);
                                      }
                                    });
                                  },
                                ),
                                Text('$qty', style: const TextStyle(fontWeight: FontWeight.bold)),
                                IconButton(
                                  icon: const Icon(Icons.add, size: 16),
                                  onPressed: () {
                                    setState(() => _diningCart[id] = qty + 1);
                                  },
                                ),
                              ],
                            ),
                          ),
                  ],
                ),
              ),
            );
          }),
      ],
    );
  }

  Widget _buildDiningCartBar(ThemeData theme, String moduleCode) {
    int totalItems = 0;
    num totalPrice = 0;
    for (final entry in _diningCart.entries) {
      totalItems += entry.value;
      final item = _menuItems.firstWhere((i) => (i['id'] as num?)?.toInt() == entry.key, orElse: () => {});
      final p = (item['price'] as num?)?.toDouble() ?? 0.0;
      totalPrice += p * entry.value;
    }

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: MistralColors.ink2,
        boxShadow: [BoxShadow(color: MistralColors.ink.withValues(alpha: 0.2), blurRadius: 6, offset: const Offset(0, -2))],
      ),
      child: SafeArea(
        child: Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  '$totalItems ${totalItems == 1 ? 'item' : 'items'} · ₹${totalPrice.toStringAsFixed(0)}',
                  style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 15),
                ),
                const Text('Sent directly to kitchen', style: TextStyle(color: MistralColors.muted, fontSize: 11)),
              ],
            ),
            ElevatedButton(
              onPressed: () => _openFoodCheckoutSheet(moduleCode),
              style: ElevatedButton.styleFrom(
                backgroundColor: MistralColors.green,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 10),
              ),
              child: const Text('Place Order', style: TextStyle(fontWeight: FontWeight.bold)),
            ),
          ],
        ),
      ),
    );
  }

  // S4-16/S4-31: food checkout. Bar orders go to the bar endpoint
  // (the restaurant endpoint rejects bar items); when the cart holds an
  // alcoholic item the sheet collects date of birth + age confirmation
  // for the server age gate. Login is required before ordering.
  void _openFoodCheckoutSheet(String moduleCode) {
    if (!context.read<AuthProvider>().isAuthenticated) {
      context.push('/login');
      return;
    }
    final isBar = moduleCode == 'bar';
    String mode = 'dine_in';
    final nameCtrl = TextEditingController();
    final phoneCtrl = TextEditingController();
    final tableCtrl = TextEditingController();

    final user = context.read<AuthProvider>().user;
    if (user != null) {
      final fname = user['firstname']?.toString() ?? '';
      final lname = user['lastname']?.toString() ?? '';
      final fullName = '$fname $lname'.trim();
      if (fullName.isNotEmpty) nameCtrl.text = fullName;
      final mobile = user['mobile']?.toString() ?? '';
      if (mobile.isNotEmpty) phoneCtrl.text = mobile;
    }

    // S4-16: the bar menu marks alcoholic items with is_alcohol.
    bool cartHasAlcohol() {
      if (!isBar) return false;
      for (final entry in _diningCart.entries) {
        final item = _menuItems.firstWhere(
          (i) => (i['id'] as num?)?.toInt() == entry.key,
          orElse: () => const {},
        );
        if (item is Map && item['is_alcohol'] == true) return true;
      }
      return false;
    }

    DateTime? dob;
    var ageConfirmed = false;
    bool placing = false;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => StatefulBuilder(
        builder: (context, setModalState) => Padding(
          padding: EdgeInsets.only(
            top: 20,
            left: 20,
            right: 20,
            bottom: MediaQuery.of(context).viewInsets.bottom + 20,
          ),
          child: SingleChildScrollView(
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(isBar ? 'Confirm Bar Order' : 'Confirm Dining Order', style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                Row(
                  children: [
                    ChoiceChip(
                      label: const Text('Dine-In'),
                      selected: mode == 'dine_in',
                      onSelected: (sel) {
                        if (sel) setModalState(() => mode = 'dine_in');
                      },
                    ),
                    const SizedBox(width: 8),
                    ChoiceChip(
                      label: const Text('Room Service'),
                      selected: mode == 'room_service',
                      onSelected: (sel) {
                        if (sel) setModalState(() => mode = 'room_service');
                      },
                    ),
                    const SizedBox(width: 8),
                    ChoiceChip(
                      label: const Text('Takeaway'),
                      selected: mode == 'takeaway',
                      onSelected: (sel) {
                        if (sel) setModalState(() => mode = 'takeaway');
                      },
                    ),
                  ],
                ),
                const SizedBox(height: 14),
                TextField(
                  controller: nameCtrl,
                  decoration: const InputDecoration(labelText: 'Guest Full Name *', border: OutlineInputBorder()),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: phoneCtrl,
                  keyboardType: TextInputType.phone,
                  decoration: const InputDecoration(labelText: 'Mobile Number *', border: OutlineInputBorder()),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: tableCtrl,
                  decoration: InputDecoration(
                    labelText: mode == 'room_service' ? 'Room Number' : 'Table Number (Optional)',
                    border: const OutlineInputBorder(),
                  ),
                ),
                if (cartHasAlcohol()) ...[
                  const SizedBox(height: 16),
                  const Text(
                    'Your order includes alcohol. The bar serves guests 21 and older — please confirm your date of birth.',
                    style: TextStyle(fontWeight: FontWeight.w600),
                  ),
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Expanded(
                        child: Text(dob == null
                            ? 'Date of birth: not set'
                            : 'Date of birth: ${dob!.day}/${dob!.month}/${dob!.year}'),
                      ),
                      TextButton(
                        onPressed: () async {
                          final picked = await showDatePicker(
                            context: context,
                            initialDate: DateTime.now().subtract(const Duration(days: 365 * 25)),
                            firstDate: DateTime(1900),
                            lastDate: DateTime.now(),
                          );
                          if (picked != null) setModalState(() => dob = picked);
                        },
                        child: const Text('Pick date'),
                      ),
                    ],
                  ),
                  CheckboxListTile(
                    contentPadding: EdgeInsets.zero,
                    title: const Text('I confirm I am 21 or older'),
                    value: ageConfirmed,
                    onChanged: (v) => setModalState(() => ageConfirmed = v ?? false),
                  ),
                ],
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: ElevatedButton(
                    onPressed: placing
                        ? null
                        : () async {
                            if (nameCtrl.text.trim().isEmpty || phoneCtrl.text.trim().isEmpty) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(content: Text('Please enter name and phone')),
                              );
                              return;
                            }
                            if (cartHasAlcohol() && (dob == null || !ageConfirmed)) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(content: Text('Alcohol orders need your date of birth and age confirmation.')),
                              );
                              return;
                            }
                            setModalState(() => placing = true);
                            try {
                              final items = _diningCart.entries.map((e) => {'item_id': e.key, 'qty': e.value}).toList();
                              final provider = context.read<DiscoveryProvider>();
                              final dobStr = dob == null
                                  ? null
                                  : '${dob!.year}-${dob!.month.toString().padLeft(2, '0')}-${dob!.day.toString().padLeft(2, '0')}';
                              if (isBar) {
                                await provider.placeBarOrder(
                                  outletId: widget.outletId,
                                  items: items,
                                  guestName: nameCtrl.text.trim(),
                                  guestMobile: phoneCtrl.text.trim(),
                                  mode: mode,
                                  roomNo: mode == 'room_service' ? tableCtrl.text.trim() : null,
                                  dateOfBirth: dobStr,
                                  ageConfirmed: cartHasAlcohol() ? ageConfirmed : null,
                                );
                              } else {
                                await provider.placeRestaurantOrder(
                                  outletId: widget.outletId,
                                  items: items,
                                  guestName: nameCtrl.text.trim(),
                                  guestMobile: phoneCtrl.text.trim(),
                                  mode: mode,
                                  roomNo: mode == 'room_service' ? tableCtrl.text.trim() : null,
                                );
                              }
                              if (mounted) {
                                Navigator.pop(ctx);
                                setState(() => _diningCart.clear());
                                ScaffoldMessenger.of(context).showSnackBar(
                                  const SnackBar(
                                    content: Text('Order placed successfully! Sent to kitchen display (KDS).'),
                                    backgroundColor: MistralColors.green,
                                  ),
                                );
                              }
                            } catch (e) {
                              setModalState(() => placing = false);
                              if (mounted) {
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(content: Text(e.toString().replaceFirst('Exception: ', ''))),
                                );
                              }
                            }
                          },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: MistralColors.green,
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                    ),
                    child: placing
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Text('Submit Order', style: TextStyle(fontWeight: FontWeight.bold)),
                  ),
                ),
                const SizedBox(height: 8),
              ],
            ),
          ),
        ),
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
                  color: MistralColors.greenDeep,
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
        else if (_reviewsError != null)
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Row(
                children: [
                  Expanded(child: Text('Could not load reviews: $_reviewsError')),
                  TextButton(onPressed: _fetchReviews, child: const Text('Retry')),
                ],
              ),
            ),
          )
        else if (total == 0)
          Card(
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
            child: Padding(
              padding: const EdgeInsets.all(20),
              child: Row(
                children: [
                  Icon(Icons.rate_review_outlined, color: MistralColors.bgSoft, size: 32),
                  const SizedBox(width: 14),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        const Text('No reviews yet', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 14)),
                        const SizedBox(height: 4),
                        Text(
                          'Verified reviews from completed stays will be published here.',
                          style: TextStyle(color: MistralColors.muted, fontSize: 12),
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
                        style: const TextStyle(fontSize: 32, fontWeight: FontWeight.bold, color: MistralColors.green),
                      ),
                      Row(
                        children: List.generate(5, (i) {
                          return Icon(
                            i < avg.round() ? Icons.star : Icons.star_border,
                            color: MistralColors.yellow,
                            size: 16,
                          );
                        }),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        '$total ${total == 1 ? 'review' : 'reviews'}',
                        style: TextStyle(fontSize: 11, color: MistralColors.muted),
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
                              const Icon(Icons.star, size: 10, color: MistralColors.yellow),
                              const SizedBox(width: 6),
                              Expanded(
                                child: ClipRRect(
                                  borderRadius: BorderRadius.circular(4),
                                  child: LinearProgressIndicator(
                                    value: pct,
                                    backgroundColor: MistralColors.bgTert,
                                    color: MistralColors.yellow,
                                    minHeight: 6,
                                  ),
                                ),
                              ),
                              const SizedBox(width: 6),
                              Text('$starCount', style: TextStyle(fontSize: 11, color: MistralColors.muted)),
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
            // S4-27: no invented reviewer name — fall back to the
            // username, else show no author at all.
            final firstName = user['firstname']?.toString() ?? '';
            final lastName = user['lastname']?.toString() ?? '';
            final authorName = ('$firstName ${lastName.isNotEmpty ? '${lastName[0]}.' : ''}'.trim().isNotEmpty
                    ? '$firstName ${lastName.isNotEmpty ? '${lastName[0]}.' : ''}'.trim()
                    : (user['username']?.toString() ?? ''));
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
                                authorName.isNotEmpty ? authorName[0].toUpperCase() : '?',
                                style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold, color: theme.colorScheme.primary),
                              ),
                            ),
                            if (authorName.isNotEmpty) ...[
                              const SizedBox(width: 8),
                              Text(authorName, style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13)),
                            ],
                            const SizedBox(width: 6),
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1),
                              decoration: BoxDecoration(
                                color: MistralColors.mint,
                                borderRadius: BorderRadius.circular(4),
                              ),
                              child: Text(
                                'Verified Stay',
                                style: TextStyle(fontSize: 9, fontWeight: FontWeight.bold, color: MistralColors.greenDeep),
                              ),
                            ),
                          ],
                        ),
                        Row(
                          children: List.generate(5, (i) {
                            return Icon(
                              i < ratingVal ? Icons.star : Icons.star_border,
                              color: MistralColors.yellow,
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
                        style: TextStyle(fontSize: 10, color: MistralColors.bgSoft),
                      ),
                    ],
                    if (response != null && response.isNotEmpty) ...[
                      const SizedBox(height: 10),
                      Container(
                        padding: const EdgeInsets.all(10),
                        decoration: BoxDecoration(
                          color: MistralColors.bgSoft,
                          borderRadius: BorderRadius.circular(8),
                          border: Border.all(color: MistralColors.line),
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
    if (moduleCode == 'restaurant') color = MistralColors.orange;
    if (moduleCode == 'bar') color = MistralColors.blue;
    if (moduleCode == 'banquet') color = Colors.pink;
    if (moduleCode == 'resort') color = MistralColors.green;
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
    final facilities = room['facilities'] as List<dynamic>? ?? [];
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
                if (amenities.isNotEmpty || facilities.isNotEmpty) ...[
                  const SizedBox(height: 10),
                  SizedBox(
                    height: 28,
                    child: ListView(
                      scrollDirection: Axis.horizontal,
                      children: [
                        ...amenities.map((a) {
                          final text = a is Map ? (a['name']?.toString() ?? '') : a.toString();
                          if (text.isEmpty) return const SizedBox.shrink();
                          return Container(
                            margin: const EdgeInsets.only(right: 6),
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: theme.colorScheme.surfaceContainerHighest,
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Text(text, style: const TextStyle(fontSize: 11)),
                          );
                        }),
                        ...facilities.map((f) {
                          final text = f is Map ? (f['name']?.toString() ?? '') : f.toString();
                          if (text.isEmpty) return const SizedBox.shrink();
                          return Container(
                            margin: const EdgeInsets.only(right: 6),
                            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                            decoration: BoxDecoration(
                              color: MistralColors.orangeLight.withOpacity(0.2),
                              border: Border.all(color: MistralColors.orangeLight.withOpacity(0.5)),
                              borderRadius: BorderRadius.circular(6),
                            ),
                            child: Text(
                              text,
                              style: const TextStyle(fontSize: 11, color: MistralColors.orangeDeep, fontWeight: FontWeight.w500),
                            ),
                          );
                        }),
                      ],
                    ),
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

  IconData _getAmenityIcon(String name) {
    final lower = name.toLowerCase();
    if (lower.contains('wifi') || lower.contains('wi-fi') || lower.contains('internet')) return Icons.wifi;
    if (lower.contains('pool') || lower.contains('swimming')) return Icons.pool;
    if (lower.contains('ac') || lower.contains('air')) return Icons.ac_unit;
    if (lower.contains('park')) return Icons.local_parking;
    if (lower.contains('gym') || lower.contains('fitness')) return Icons.fitness_center;
    if (lower.contains('food') || lower.contains('rest') || lower.contains('din')) return Icons.restaurant;
    if (lower.contains('bar') || lower.contains('drink')) return Icons.local_bar;
    if (lower.contains('spa') || lower.contains('massage')) return Icons.spa;
    if (lower.contains('tv')) return Icons.tv;
    if (lower.contains('elev') || lower.contains('lift')) return Icons.elevator;
    if (lower.contains('power') || lower.contains('backup')) return Icons.bolt;
    return Icons.check_circle_outline;
  }
}

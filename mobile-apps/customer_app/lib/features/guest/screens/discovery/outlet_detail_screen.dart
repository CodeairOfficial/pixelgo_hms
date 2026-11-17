import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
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

  // Phase 5: Dining & Bar State
  List<Map<String, dynamic>> _menuCategories = [];
  List<Map<String, dynamic>> _menuItems = [];
  bool _loadingMenu = false;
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

        final mod = (outlet['module'] ?? outlet['module_code'] ?? '').toString();
        if (mod == 'restaurant' || mod == 'bar') {
          _fetchDiningMenu(mod);
        }
      }
    } catch (_) {}
    if (mounted) setState(() => _loadingRooms = false);
  }

  Future<void> _fetchDiningMenu(String module) async {
    setState(() => _loadingMenu = true);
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
    } catch (_) {}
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
                  color: provider.isSaved(outletId: widget.outletId) ? MistralColors.orange : Colors.white,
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
                  // Phase 5: Dining & Bar Section
                  if (!isHotel) ...[
                    const SizedBox(height: 20),
                    _buildTableReservationBanner(theme, moduleCode),
                    const SizedBox(height: 24),
                    _buildDiningMenuSection(theme, moduleCode),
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
          ? _buildDiningCartBar(theme)
          : null,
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
                backgroundColor: isBar ? MistralColors.blue : MistralColors.orangeDeep,
                foregroundColor: Colors.white,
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

  void _openTableReservationSheet(bool isBar) {
    int guests = 2;
    String selectedSlot = '19:30';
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

    final slots = ['12:30', '13:00', '13:30', '19:00', '19:30', '20:00', '20:30', '21:00'];
    bool submitting = false;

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
                // Guests count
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
                // Date picker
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
                        }
                      },
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                const Text('Time Slot', style: TextStyle(fontWeight: FontWeight.w600)),
                const SizedBox(height: 8),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: slots.map((s) {
                    final sel = selectedSlot == s;
                    return ChoiceChip(
                      label: Text(s),
                      selected: sel,
                      selectedColor: isBar ? MistralColors.blue : MistralColors.orangeDeep,
                      labelStyle: TextStyle(
                        color: sel ? Colors.white : MistralColors.ink2,
                        fontWeight: sel ? FontWeight.bold : FontWeight.normal,
                      ),
                      onSelected: (selected) {
                        if (selected) setModalState(() => selectedSlot = s);
                      },
                    );
                  }).toList(),
                ),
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
                            setModalState(() => submitting = true);
                            try {
                              final inStr = '${selectedDate.year}-${selectedDate.month.toString().padLeft(2, '0')}-${selectedDate.day.toString().padLeft(2, '0')}';
                              final res = await context.read<DiscoveryProvider>().bookDiningTable(
                                outletId: widget.outletId,
                                guestName: nameCtrl.text.trim(),
                                guestPhone: phoneCtrl.text.trim(),
                                guestsCount: guests,
                                reservationDate: inStr,
                                timeSlot: selectedSlot,
                                specialRequests: notesCtrl.text.trim(),
                                reservationType: isBar ? 'bar' : 'restaurant',
                              );
                              final resData = res['reservation'] as Map<String, dynamic>? ?? {};
                              final resNumber = resData['reservation_number']?.toString() ?? 'CONFIRMED';
                              if (mounted) {
                                Navigator.pop(ctx);
                                _showReservationVoucher(resNumber, selectedSlot, inStr, guests);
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
                      backgroundColor: isBar ? MistralColors.blue : MistralColors.orangeDeep,
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                    ),
                    child: submitting
                        ? const SizedBox(width: 20, height: 20, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                        : const Text('CONFIRM RESERVATION', style: TextStyle(fontWeight: FontWeight.bold)),
                  ),
                ),
              ],
            ),
          ),
        ),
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

  Widget _buildDiningCartBar(ThemeData theme) {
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
              onPressed: _openFoodCheckoutSheet,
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

  void _openFoodCheckoutSheet() {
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
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text('Confirm Dining Order', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
              const SizedBox(height: 12),
              // Order mode chips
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
                          setModalState(() => placing = true);
                          try {
                            final items = _diningCart.entries.map((e) => {'item_id': e.key, 'qty': e.value}).toList();
                            await context.read<DiscoveryProvider>().placeRestaurantOrder(
                              outletId: widget.outletId,
                              items: items,
                              guestName: nameCtrl.text.trim(),
                              guestMobile: phoneCtrl.text.trim(),
                              mode: mode,
                              roomNo: mode == 'room_service' ? tableCtrl.text.trim() : null,
                            );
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
                      : const Text('SUBMIT ORDER TO KITCHEN', style: TextStyle(fontWeight: FontWeight.bold)),
                ),
              ),
            ],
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
                      style: const TextStyle(color: MistralColors.ink, fontWeight: FontWeight.bold, fontSize: 13),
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

import 'dart:async';
import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import '../providers/discovery_provider.dart';
import '../../auth/providers/auth_provider.dart';
import '../../../shared/widgets/offline_banner.dart';
import 'discovery/location_picker_screen.dart';

/// Instant multi-vendor marketplace search screen backed by GET /api/public/search.
/// Eliminates the old N+1 loop and brings date filtering, real availability,
/// true starting price, and verified ratings with instant search updates.
class GuestSearchScreen extends StatefulWidget {
  const GuestSearchScreen({super.key});

  @override
  State<GuestSearchScreen> createState() => _GuestSearchScreenState();
}

class _GuestSearchScreenState extends State<GuestSearchScreen> {
  static const _verticals = [
    {'code': '', 'label': 'All'},
    {'code': 'hotel', 'label': 'Hotels'},
    {'code': 'resort', 'label': 'Resorts'},
    {'code': 'restaurant', 'label': 'Dining'},
    {'code': 'banquet', 'label': 'Banquets'},
    {'code': 'bar', 'label': 'Bars'},
  ];

  final _searchCtrl = TextEditingController();
  final _dateFmt = DateFormat('yyyy-MM-dd');
  final _displayDateFmt = DateFormat('dd MMM');
  Timer? _searchDebounce;

  DateTime? _checkIn;
  DateTime? _checkOut;
  int _guests = 2;
  int _rooms = 1;
  String _selectedVertical = '';
  String _sortBy = '';

  @override
  void initState() {
    super.initState();
    final provider = context.read<DiscoveryProvider>();
    final filters = provider.lastSearchFilters;
    if (filters['check_in'] != null && filters['check_in'].toString().isNotEmpty) {
      _checkIn = DateTime.tryParse(filters['check_in'].toString());
    }
    if (filters['checkout'] != null && filters['checkout'].toString().isNotEmpty) {
      _checkOut = DateTime.tryParse(filters['checkout'].toString());
    }
    _guests = (filters['adults'] as num?)?.toInt() ?? 2;
    _rooms = (filters['rooms'] as num?)?.toInt() ?? 1;
    _selectedVertical = provider.activeModule;

    WidgetsBinding.instance.addPostFrameCallback((_) => _executeSearch());
  }

  @override
  void dispose() {
    _searchCtrl.dispose();
    _searchDebounce?.cancel();
    super.dispose();
  }

  void _onSearchChanged(String query) {
    _searchDebounce?.cancel();
    _searchDebounce = Timer(const Duration(milliseconds: 400), () {
      _executeSearch();
    });
  }

  Future<void> _executeSearch() async {
    final provider = context.read<DiscoveryProvider>();
    final queryText = _searchCtrl.text.trim();
    if (provider.selectedCity.isEmpty && queryText.isEmpty) return;

    final inStr = _checkIn != null ? _dateFmt.format(_checkIn!) : null;
    final outStr = _checkOut != null ? _dateFmt.format(_checkOut!) : null;

    provider.saveSearchFilters(
      adults: _guests,
      rooms: _rooms,
      checkIn: inStr,
      checkOut: outStr,
    );

    // S4-17: the typed query is sent to the server (search param) —
    // the box was decorative before, the text never left the screen.
    await provider.searchMarketplace(
      city: provider.selectedCity.isNotEmpty ? provider.selectedCity : null,
      query: _searchCtrl.text,
      vertical: _selectedVertical.isEmpty ? null : _selectedVertical,
      checkIn: inStr,
      checkOut: outStr,
      guests: _guests,
      rooms: _rooms,
      sort: _sortBy.isEmpty ? null : _sortBy,
    );
  }

  Future<void> _pickDates() async {
    final now = DateTime.now();
    final initialRange = (_checkIn != null && _checkOut != null)
        ? DateTimeRange(start: _checkIn!, end: _checkOut!)
        : DateTimeRange(start: now, end: now.add(const Duration(days: 1)));

    final picked = await showDateRangePicker(
      context: context,
      firstDate: now,
      lastDate: now.add(const Duration(days: 365)),
      initialDateRange: initialRange,
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: const ColorScheme.light(
              primary: MistralColors.steel950,
              onPrimary: Colors.white,
              surface: MistralColors.surface,
              onSurface: MistralColors.steel950,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null) {
      setState(() {
        _checkIn = picked.start;
        _checkOut = picked.end;
      });
      _executeSearch();
    }
  }

  void _openOutlet(int outletId) {
    if (outletId <= 0) return;
    context.push('/discover/outlet/$outletId');
  }

  /// A4: create a price alert from this search result. The target is
  /// 10% below the current starting price; the guest is notified when
  /// the price drops to or below it.
  Future<void> _createPriceAlert(int outletId, double currentPrice) async {
    if (!context.read<AuthProvider>().isAuthenticated) {
      context.push('/login');
      return;
    }
    final target = (currentPrice * 0.9).roundToDouble();
    try {
      final provider = context.read<DiscoveryProvider>();
      await provider.createPriceAlert(
        outletId: outletId,
        targetPrice: target,
        city: provider.selectedCity,
        checkIn: _checkIn != null ? _dateFmt.format(_checkIn!) : null,
        checkOut: _checkOut != null ? _dateFmt.format(_checkOut!) : null,
      );
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
            content: Text(
                'Price alert set — we will notify you if it drops to ₹${target.toStringAsFixed(0)} or below.')),
      );
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
            content: Text(
                'Could not set the price alert: ${e.toString().replaceFirst('Exception: ', '')}')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<DiscoveryProvider>();
    final results = provider.marketplaceResults;

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        title: GestureDetector(
          onTap: () async {
            await Navigator.of(context).push(
              MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
            );
            if (mounted) _executeSearch();
          },
          child: Row(
            mainAxisSize: MainAxisSize.min,
            children: [
              const Icon(Icons.location_on, size: 18, color: MistralColors.steel950),
              const SizedBox(width: 4),
              Flexible(
                child: Text(
                  provider.selectedCity.isEmpty ? 'Select City' : provider.selectedCity,
                  style: const TextStyle(fontWeight: FontWeight.bold),
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              const Icon(Icons.arrow_drop_down, size: 20),
            ],
          ),
        ),
        actions: [
          // A6: map view with prices on pins.
          Semantics(
            button: true,
            label: 'Show results on a map',
            child: IconButton(
              icon: const Icon(Icons.map),
              tooltip: 'Map view',
              onPressed: () {
                final inStr =
                    _checkIn != null ? _dateFmt.format(_checkIn!) : '';
                final outStr =
                    _checkOut != null ? _dateFmt.format(_checkOut!) : '';
                context.push(
                    '/discover/map?city=${Uri.encodeComponent(provider.selectedCity)}&check_in=$inStr&check_out=$outStr&guests=$_guests');
              },
            ),
          ),
          IconButton(
            icon: const Icon(Icons.tune),
            tooltip: 'Sort options',
            onPressed: _showSortBottomSheet,
          ),
        ],
      ),
      body: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _buildSearchBar(),
          if (provider.selectedCity.isEmpty && _searchCtrl.text.trim().isEmpty)
            Expanded(child: _buildNoCity())
          else ...[
            if (_searchCtrl.text.trim().isNotEmpty)
              Padding(
                padding: const EdgeInsets.fromLTRB(16, 6, 16, 0),
                child: InputChip(
                  label: Text('Searching for "${_searchCtrl.text.trim()}"'),
                  onDeleted: () {
                    _searchCtrl.clear();
                    _executeSearch();
                  },
                ),
              ),
            _buildFilterBar(),
            _buildVerticalChips(),
            // A6: honest offline banner when showing cached results.
            if (provider.showingCachedResults)
              OfflineBanner(savedAt: provider.cachedResultsSavedAt),
            if (provider.isSearchingMarketplace)
              const LinearProgressIndicator(
                color: MistralColors.steel950,
                backgroundColor: MistralColors.bgSoft,
              ),
            Expanded(
              child: provider.marketplaceError != null
                  ? _buildError(provider.marketplaceError!)
                  : results.isEmpty && !provider.isSearchingMarketplace
                      ? _buildEmpty(provider)
                      : _buildResultsList(results),
            ),
          ],
        ],
      ),
    );
  }

  Widget _buildSearchBar() {
    return Container(
      padding: const EdgeInsets.fromLTRB(16, 8, 16, 4),
      color: MistralColors.surface,
      child: TextField(
        controller: _searchCtrl,
        onChanged: _onSearchChanged,
        decoration: InputDecoration(
          hintText: 'Search by property name or landmark...',
          prefixIcon: const Icon(Icons.search, size: 20),
          suffixIcon: _searchCtrl.text.isNotEmpty
              ? IconButton(
                  icon: const Icon(Icons.clear, size: 18),
                  onPressed: () {
                    _searchCtrl.clear();
                    _executeSearch();
                  },
                )
              : null,
          contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(8),
            borderSide: const BorderSide(color: MistralColors.line),
          ),
          filled: true,
          fillColor: MistralColors.bgSoft,
        ),
      ),
    );
  }

  Widget _buildFilterBar() {
    final dateLabel = (_checkIn != null && _checkOut != null)
        ? '${_displayDateFmt.format(_checkIn!)} - ${_displayDateFmt.format(_checkOut!)}'
        : 'Select Dates';

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      color: MistralColors.surface,
      child: Row(
        children: [
          Expanded(
            child: InkWell(
              onTap: _pickDates,
              borderRadius: BorderRadius.circular(8),
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                decoration: BoxDecoration(
                  border: Border.all(color: MistralColors.line),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.calendar_today, size: 16, color: MistralColors.steel950),
                    const SizedBox(width: 8),
                    Text(dateLabel, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                  ],
                ),
              ),
            ),
          ),
          const SizedBox(width: 8),
          InkWell(
            onTap: _showGuestRoomsDialog,
            borderRadius: BorderRadius.circular(8),
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
              decoration: BoxDecoration(
                border: Border.all(color: MistralColors.line),
                borderRadius: BorderRadius.circular(8),
              ),
              child: Row(
                children: [
                  const Icon(Icons.people_outline, size: 16, color: MistralColors.steel950),
                  const SizedBox(width: 4),
                  Text('$_guests G', style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                ],
              ),
            ),
          ),
          const SizedBox(width: 8),
          InkWell(
            onTap: _showSortBottomSheet,
            borderRadius: BorderRadius.circular(8),
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
              decoration: BoxDecoration(
                border: Border.all(color: _sortBy.isNotEmpty ? MistralColors.orange : MistralColors.line),
                borderRadius: BorderRadius.circular(8),
                color: _sortBy.isNotEmpty ? MistralColors.orangeLight.withOpacity(0.2) : null,
              ),
              child: Row(
                children: [
                  Icon(Icons.sort, size: 16, color: _sortBy.isNotEmpty ? MistralColors.orangeDeep : MistralColors.steel950),
                  const SizedBox(width: 4),
                  Text(_sortLabel, style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: _sortBy.isNotEmpty ? MistralColors.orangeDeep : MistralColors.steel950)),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  String get _sortLabel {
    switch (_sortBy) {
      case 'price_low': return 'Price ↑';
      case 'price_high': return 'Price ↓';
      case 'rating': return 'Rating';
      default: return 'Sort';
    }
  }

  Widget _buildVerticalChips() {
    return Container(
      height: 44,
      padding: const EdgeInsets.symmetric(horizontal: 12),
      child: ListView.separated(
        scrollDirection: Axis.horizontal,
        itemCount: _verticals.length,
        separatorBuilder: (_, __) => const SizedBox(width: 8),
        itemBuilder: (context, index) {
          final v = _verticals[index];
          final isSelected = _selectedVertical == v['code'];
          return ChoiceChip(
            label: Text(v['label']!),
            selected: isSelected,
            selectedColor: MistralColors.steel950,
            backgroundColor: MistralColors.bgSoft,
            labelStyle: TextStyle(
              color: isSelected ? Colors.white : MistralColors.steel950,
              fontSize: 12,
              fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
            ),
            onSelected: (selected) {
              setState(() {
                _selectedVertical = selected ? v['code']! : '';
              });
              context.read<DiscoveryProvider>().setModuleFilter(_selectedVertical);
              _executeSearch();
            },
          );
        },
      ),
    );
  }

  // S4-40: results carry _vendor_slug/_vendor_name from the server, so
  // a city served by one vendor renders one row per vendor (tap opens the
  // vendor page) instead of N near-identical outlet rows. Falls back to
  // the flat outlet list when rows carry no vendor slug.
  Widget _buildResultsList(List<Map<String, dynamic>> results) {
    return ListView.builder(
      padding: const EdgeInsets.all(16),
      itemCount: results.length,
      itemBuilder: (context, index) {
        final item = results[index];
        final outletId = (item['id'] as num?)?.toInt() ?? 0;
        final name = item['name']?.toString() ?? 'Property';
        final branchName = item['branch_name']?.toString() ?? '';
        final vertical = (item['module']?.toString() ?? 'hotel').toUpperCase();
        final address = item['address']?.toString() ?? '';
        final startingPrice = item['starting_price'] ?? 0;
        final rating = item['rating'];
        final reviewsCount = (item['reviews_count'] as num?)?.toInt() ?? 0;
        final availableRooms = (item['total_available_rooms'] as num?)?.toInt() ?? 0;
        final vendorSlug = item['_vendor_slug']?.toString() ?? item['vendor_slug']?.toString() ?? '';
        final vendorName = item['_vendor_name']?.toString() ?? item['vendor_name']?.toString() ?? '';

        return Card(
          margin: const EdgeInsets.only(bottom: 14),
          elevation: 1,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
            side: const BorderSide(color: MistralColors.line),
          ),
          clipBehavior: Clip.antiAlias,
          child: InkWell(
            onTap: () => _openOutlet(outletId),
            child: Padding(
              padding: const EdgeInsets.all(14),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                              decoration: BoxDecoration(
                                color: MistralColors.bgSoft,
                                borderRadius: BorderRadius.circular(4),
                              ),
                              child: Text(
                                vertical,
                                style: const TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: MistralColors.ink2),
                              ),
                            ),
                            const SizedBox(height: 6),
                            Text(
                              name,
                              style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                            ),
                            if (branchName.isNotEmpty && branchName != name)
                              Text(branchName, style: TextStyle(fontSize: 12, color: MistralColors.muted)),
                            if (vendorSlug.isNotEmpty && vendorName.isNotEmpty) ...[
                              const SizedBox(height: 4),
                              GestureDetector(
                                onTap: () => context.push('/discover/vendor/$vendorSlug'),
                                child: Text(
                                  'by $vendorName',
                                  style: const TextStyle(
                                    fontSize: 12,
                                    color: MistralColors.orange,
                                    fontWeight: FontWeight.w600,
                                  ),
                                ),
                              ),
                            ],
                          ],
                        ),
                      ),
                      const SizedBox(width: 8),
                      // Rating badge
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                        decoration: BoxDecoration(
                          color: reviewsCount > 0 ? MistralColors.greenDeep : MistralColors.ink2,
                          borderRadius: BorderRadius.circular(6),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.star, size: 12, color: Colors.white),
                            const SizedBox(width: 3),
                            Text(
                              reviewsCount > 0 ? '$rating' : 'New',
                              style: const TextStyle(color: Colors.white, fontSize: 11, fontWeight: FontWeight.bold),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                  if (address.isNotEmpty) ...[
                    const SizedBox(height: 6),
                    Row(
                      children: [
                        Icon(Icons.location_on_outlined, size: 14, color: MistralColors.muted),
                        const SizedBox(width: 4),
                        Expanded(
                          child: Text(
                            address,
                            style: TextStyle(fontSize: 12, color: MistralColors.muted),
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                          ),
                        ),
                      ],
                    ),
                  ],
                  const Divider(height: 20),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            startingPrice > 0 ? '₹$startingPrice' : 'Price on request',
                            style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: MistralColors.steel950),
                          ),
                          Text(
                            startingPrice > 0 ? 'per night + taxes' : 'view options',
                            style: TextStyle(fontSize: 11, color: MistralColors.muted),
                          ),
                        ],
                      ),
                      Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          // Wishlist toggle
                          Consumer<DiscoveryProvider>(
                            builder: (context, provider, _) {
                              final saved = provider.isSaved(outletId: outletId);
                              return IconButton(
                                icon: Icon(
                                  saved ? Icons.favorite : Icons.favorite_border,
                                  size: 20,
                                  color: saved ? MistralColors.red : MistralColors.ink2,
                                ),
                                tooltip: saved ? 'Remove from Wishlist' : 'Save to Wishlist',
                                constraints: const BoxConstraints(minWidth: 40, minHeight: 48),
                                onPressed: () async {
                                  final auth = context.read<AuthProvider>();
                                  if (!auth.isAuthenticated) {
                                    context.push('/login');
                                    return;
                                  }
                                  try {
                                    await provider.toggleWishlist(outletId: outletId);
                                  } catch (e) {
                                    if (context.mounted) {
                                      ScaffoldMessenger.of(context).showSnackBar(
                                        SnackBar(content: Text('Could not update wishlist: $e')),
                                      );
                                    }
                                  }
                                },
                              );
                            },
                          ),
                          // A4: price alert, created from this search.
                          Semantics(
                            button: true,
                            label: 'Alert me when the price drops for $name',
                            child: IconButton(
                              icon: const Icon(Icons.notifications_none, size: 20),
                              tooltip: 'Price alert',
                              constraints: const BoxConstraints(
                                  minWidth: 48, minHeight: 48),
                              onPressed: startingPrice > 0
                                  ? () => _createPriceAlert(
                                      outletId, (startingPrice as num).toDouble())
                                  : null,
                            ),
                          ),
                          ElevatedButton(
                            onPressed: () => _openOutlet(outletId),
                            style: ElevatedButton.styleFrom(
                              backgroundColor: MistralColors.steel950,
                              foregroundColor: Colors.white,
                              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
                              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                            ),
                            child: Text(
                              availableRooms > 0 ? 'Book ($availableRooms left)' : 'View Details',
                              style: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold),
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ),
        );
      },
    );
  }

  Widget _buildNoCity() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.location_city_outlined, size: 48, color: MistralColors.muted),
            const SizedBox(height: 16),
            const Text('Pick a city first', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            const SizedBox(height: 8),
            const Text('Marketplace properties are filtered by city.', style: TextStyle(fontSize: 13, color: MistralColors.muted)),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: () async {
                await Navigator.of(context).push(
                  MaterialPageRoute(builder: (_) => const LocationPickerScreen()),
                );
                if (mounted) _executeSearch();
              },
              child: const Text('CHOOSE CITY'),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildEmpty(DiscoveryProvider provider) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.search_off_outlined, size: 48, color: MistralColors.muted),
            const SizedBox(height: 16),
            Text(
              'No properties found in ${provider.selectedCity}',
              textAlign: TextAlign.center,
              style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
            ),
            const SizedBox(height: 8),
            const Text('Try adjusting your dates or vertical filter.', style: TextStyle(fontSize: 13, color: MistralColors.muted)),
          ],
        ),
      ),
    );
  }

  Widget _buildError(String error) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, size: 48, color: MistralColors.red),
            const SizedBox(height: 16),
            Text(error, textAlign: TextAlign.center, style: const TextStyle(fontSize: 14)),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: _executeSearch,
              child: const Text('RETRY'),
            ),
          ],
        ),
      ),
    );
  }

  void _showSortBottomSheet() {
    showModalBottomSheet(
      context: context,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(16))),
      builder: (ctx) => SafeArea(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Padding(
              padding: EdgeInsets.fromLTRB(16, 16, 16, 8),
              child: Text('Sort Properties', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
            ),
            ListTile(
              leading: const Icon(Icons.recommend),
              title: const Text('Recommended'),
              trailing: _sortBy.isEmpty ? const Icon(Icons.check, color: MistralColors.green) : null,
              onTap: () {
                setState(() => _sortBy = '');
                Navigator.pop(ctx);
                _executeSearch();
              },
            ),
            ListTile(
              leading: const Icon(Icons.arrow_upward),
              title: const Text('Price: Low to High'),
              trailing: _sortBy == 'price_low' ? const Icon(Icons.check, color: MistralColors.green) : null,
              onTap: () {
                setState(() => _sortBy = 'price_low');
                Navigator.pop(ctx);
                _executeSearch();
              },
            ),
            ListTile(
              leading: const Icon(Icons.arrow_downward),
              title: const Text('Price: High to Low'),
              trailing: _sortBy == 'price_high' ? const Icon(Icons.check, color: MistralColors.green) : null,
              onTap: () {
                setState(() => _sortBy = 'price_high');
                Navigator.pop(ctx);
                _executeSearch();
              },
            ),
            ListTile(
              leading: const Icon(Icons.star),
              title: const Text('Guest Rating'),
              trailing: _sortBy == 'rating' ? const Icon(Icons.check, color: MistralColors.green) : null,
              onTap: () {
                setState(() => _sortBy = 'rating');
                Navigator.pop(ctx);
                _executeSearch();
              },
            ),
          ],
        ),
      ),
    );
  }

  void _showGuestRoomsDialog() {
    int tempGuests = _guests;
    int tempRooms = _rooms;

    showDialog(
      context: context,
      builder: (ctx) => StatefulBuilder(
        builder: (context, setDlgState) => AlertDialog(
          title: const Text('Guests & Rooms'),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Guests'),
                  Row(
                    children: [
                      IconButton(
                        icon: const Icon(Icons.remove_circle_outline),
                        onPressed: tempGuests > 1 ? () => setDlgState(() => tempGuests--) : null,
                      ),
                      Text('$tempGuests', style: const TextStyle(fontWeight: FontWeight.bold)),
                      IconButton(
                        icon: const Icon(Icons.add_circle_outline),
                        onPressed: () => setDlgState(() => tempGuests++),
                      ),
                    ],
                  ),
                ],
              ),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Rooms'),
                  Row(
                    children: [
                      IconButton(
                        icon: const Icon(Icons.remove_circle_outline),
                        onPressed: tempRooms > 1 ? () => setDlgState(() => tempRooms--) : null,
                      ),
                      Text('$tempRooms', style: const TextStyle(fontWeight: FontWeight.bold)),
                      IconButton(
                        icon: const Icon(Icons.add_circle_outline),
                        onPressed: () => setDlgState(() => tempRooms++),
                      ),
                    ],
                  ),
                ],
              ),
            ],
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(ctx),
              child: const Text('Cancel'),
            ),
            ElevatedButton(
              onPressed: () {
                setState(() {
                  _guests = tempGuests;
                  _rooms = tempRooms;
                });
                Navigator.pop(ctx);
                _executeSearch();
              },
              child: const Text('Apply'),
            ),
          ],
        ),
      ),
    );
  }
}

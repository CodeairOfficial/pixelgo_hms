import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/services/razorpay_service.dart';

class BarPosScreen extends StatefulWidget {
  const BarPosScreen({super.key});

  @override
  State<BarPosScreen> createState() => _BarPosScreenState();
}

class _BarPosScreenState extends State<BarPosScreen> with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _items = [];
  List<Map<String, dynamic>> _tables = [];
  List<Map<String, dynamic>> _bookings = [];
  String? _selectedTable;
  final Map<int, int> _cart = {}; // itemId -> quantity
  // Sprint 6.1 — pour size selected for each cart line (peg-level POS).
  // null means "no pour size" (e.g. cocktails / bottled beer sold whole).
  final Map<int, int?> _pourByItem = {};

  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _fetchPosData();
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  List<Map<String, dynamic>> _asMapList(dynamic raw) {
    if (raw is List) {
      return raw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
    }
    if (raw is Map) {
      return raw.values.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
    }
    return <Map<String, dynamic>>[];
  }

  Future<void> _fetchPosData() async {
    try {
      final response = await _api.get('/features/bar/pos');
      if (!mounted) return;
      setState(() {
        _items = _asMapList(response is Map ? response['items'] : null);
        _tables = _asMapList(response is Map ? response['tables'] : null);
        _bookings = _asMapList(response is Map ? response['bookings'] : null);
        _isLoading = false;
        _loadError = null;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isLoading = false;
        _loadError = e.toString();
      });
    }
  }

  void _addToCart(dynamic itemId) async {
    if (itemId is! int) return;

    // First add of an item that has multiple pour sizes — ask the cashier
    // which pour to record. Subsequent + on the same row just increments.
    final existing = _cart[itemId];
    if (existing == null) {
      final pour = await _pickPourSize(itemId);
      _pourByItem[itemId] = pour; // null = no pour selected / not applicable
    }
    setState(() {
      _cart[itemId] = (_cart[itemId] ?? 0) + 1;
    });
  }

  /// If the item has `pour_sizes` configured, show a small picker. Returns
  /// the chosen ml or null when the item doesn't track pours.
  Future<int?> _pickPourSize(int itemId) async {
    final item = _items.firstWhere(
      (i) => i['id'] == itemId,
      orElse: () => <String, dynamic>{},
    );
    final rawPours = item['pour_sizes'];
    List<int> sizes = [];
    if (rawPours is List) {
      sizes = rawPours
          .map((e) => e is num ? e.toInt() : int.tryParse(e?.toString() ?? ''))
          .whereType<int>()
          .toList();
    }
    if (sizes.isEmpty) return null;
    if (sizes.length == 1) return sizes.first;

    return await showDialog<int>(
      context: context,
      builder: (ctx) {
        return AlertDialog(
          backgroundColor: MistralColors.surface,
          title: Text(
            'Pour size for ${item['name'] ?? 'item'}',
            style: const TextStyle(color: MistralColors.ink),
          ),
          content: Column(
            mainAxisSize: MainAxisSize.min,
            children: sizes
                .map((s) => ListTile(
                      title: Text('$s ml',
                          style: const TextStyle(color: MistralColors.ink)),
                      onTap: () => Navigator.pop(ctx, s),
                    ))
                .toList(),
          ),
          actions: [
            TextButton(
              onPressed: () => Navigator.pop(ctx, null),
              child: const Text('Cancel'),
            ),
          ],
        );
      },
    );
  }

  void _removeFromCart(int itemId) {
    setState(() {
      final qty = _cart[itemId] ?? 0;
      if (qty > 1) {
        _cart[itemId] = qty - 1;
      } else {
        _cart.remove(itemId);
      }
    });
  }

  Future<void> _checkout() async {
    if (_cart.isEmpty) return;

    final result = await showDialog<Map<String, dynamic>>(
      context: context,
      builder: (ctx) {
        String guestType = 'new'; // 'new' or 'hotel_guest'
        String paymentMethod = 'cash';
        int? selectedBookingId;
        return StatefulBuilder(builder: (context, setStateSB) {
          return AlertDialog(
            title: const Text('Complete Order'),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text('Total: ₹${_totalAmount.toStringAsFixed(2)}',
                      style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                  const SizedBox(height: 16),
                  DropdownButtonFormField<String>(
                    initialValue: guestType,
                    items: const [
                      DropdownMenuItem(value: 'new', child: Text('Walk-in / new guest')),
                      DropdownMenuItem(value: 'hotel_guest', child: Text('Hotel guest (charge to room)')),
                    ],
                    onChanged: (val) => setStateSB(() {
                      guestType = val ?? 'new';
                      // Reset choices when switching context.
                      selectedBookingId = null;
                      if (guestType == 'hotel_guest') paymentMethod = 'cash';
                    }),
                    decoration: const InputDecoration(labelText: 'Guest type'),
                  ),
                  if (guestType == 'hotel_guest') ...[
                    const SizedBox(height: 12),
                    DropdownButtonFormField<int>(
                      initialValue: selectedBookingId,
                      items: _bookings.map<DropdownMenuItem<int>>((b) {
                        final id = b['id'];
                        final name = b['user']?['firstname']?.toString()
                            ?? b['guest']?['name']?.toString()
                            ?? 'Booking';
                        String room = '';
                        if (b['active_booked_rooms'] is List &&
                            (b['active_booked_rooms'] as List).isNotEmpty) {
                          final firstRoom = b['active_booked_rooms'][0];
                          if (firstRoom is Map && firstRoom['room'] is Map) {
                            room = (firstRoom['room']['room_number']?.toString()) ?? '';
                          }
                        }
                        return DropdownMenuItem<int>(
                          value: id is int ? id : int.tryParse(id?.toString() ?? ''),
                          child: Text('$name${room.isNotEmpty ? ' • Room $room' : ''}'),
                        );
                      }).where((d) => d.value != null).toList(),
                      onChanged: (v) => setStateSB(() => selectedBookingId = v),
                      decoration: const InputDecoration(labelText: 'Booking'),
                    ),
                  ] else ...[
                    const SizedBox(height: 12),
                    DropdownButtonFormField<String>(
                      initialValue: paymentMethod,
                      items: const [
                        DropdownMenuItem(value: 'razorpay', child: Text('Razorpay (UPI/Card online)')),
                        DropdownMenuItem(value: 'cash', child: Text('Cash')),
                        DropdownMenuItem(value: 'online', child: Text('Online (manual reference)')),
                      ],
                      onChanged: (val) => setStateSB(() => paymentMethod = val ?? paymentMethod),
                      decoration: const InputDecoration(labelText: 'Payment Method'),
                    ),
                  ],
                ],
              ),
            ),
            actions: [
              TextButton(onPressed: () => Navigator.pop(ctx), child: const Text('Cancel')),
              ElevatedButton(
                onPressed: () {
                  if (guestType == 'hotel_guest' && selectedBookingId == null) return;
                  Navigator.pop(ctx, {
                    'guest_type': guestType,
                    'method': paymentMethod,
                    'booking_id': selectedBookingId,
                  });
                },
                child: const Text('Confirm'),
              ),
            ],
          );
        });
      },
    );

    if (result == null) return;

    try {
      final guestType = result['guest_type'] as String;
      final method = result['method'] as String;
      final orderData = <String, dynamic>{
        'table_no': _selectedTable,
        'guest_type': guestType,
        'payment_method': guestType == 'new' ? method : null,
        'booking_id': result['booking_id'],
        // Backend (Api/Owner/Bar/BarOrderController) validates items.*.id.
        // Previously this screen sent item_id, which failed validation.
        // Sprint 6.1 — pour_ml piggybacks per line when the cashier selected
        // a pour size; backend stores pour_ml + pour_total_ml on the row
        // and decrements stock_ml when configured.
        'items': _cart.entries
            .map((e) => {
                  'id': e.key,
                  'quantity': e.value,
                  if (_pourByItem[e.key] != null) 'pour_ml': _pourByItem[e.key],
                })
            .toList(),
      };

      final res = await _api.post('/features/bar/pos/order', orderData);
      if (!mounted) return;

      final orderId = res is Map ? res['order_id'] : null;
      final razorpayPayload = res is Map && res['razorpay'] is Map
          ? Map<String, dynamic>.from(res['razorpay'])
          : null;

      if (guestType == 'new' && method == 'razorpay' && orderId != null && razorpayPayload != null) {
        await _launchRazorpayForBarOrder(orderId, razorpayPayload);
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Order placed successfully!')),
        );
      }

      setState(() {
        _cart.clear();
        _pourByItem.clear();
        _selectedTable = null;
      });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
      }
    }
  }

  /// Launch native Razorpay and post the signature back to verify endpoint.
  Future<void> _launchRazorpayForBarOrder(dynamic orderId, Map<String, dynamic> rp) async {
    final result = await RazorpayService.launchOnce(
      key: rp['key']?.toString() ?? '',
      orderId: rp['order_id']?.toString() ?? '',
      amountInPaise: (rp['amount_paise'] is int)
          ? rp['amount_paise'] as int
          : int.tryParse(rp['amount_paise']?.toString() ?? '') ??
              (((rp['amount'] as num?) ?? _totalAmount) * 100).toInt(),
      currency: rp['currency']?.toString() ?? 'INR',
      name: 'Bar Order',
      description: rp['description']?.toString() ?? 'Bar order #$orderId',
      notes: {'bar_order_id': orderId.toString()},
    );

    if (!mounted) return;
    switch (result.status) {
      case RazorpayResultStatus.success:
        try {
          await _api.post('/features/bar/orders/razorpay/verify/$orderId', {
            'razorpay_order_id': result.orderId,
            'razorpay_payment_id': result.paymentId,
            'razorpay_signature': result.signature,
          });
          if (!mounted) return;
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Payment verified — order paid'),
              backgroundColor: MistralColors.green,
            ),
          );
        } catch (e) {
          if (!mounted) return;
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(content: Text('Verification failed: $e')),
          );
        }
        break;
      case RazorpayResultStatus.failure:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Payment failed: ${result.errorMessage ?? "cancelled"}'),
            backgroundColor: MistralColors.red,
          ),
        );
        break;
      case RazorpayResultStatus.externalWallet:
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('External wallet selected: ${result.walletName ?? ""}')),
        );
        break;
    }
  }

  double get _totalAmount {
    double total = 0;
    for (final entry in _cart.entries) {
      final item = _items.firstWhere(
        (i) => i['id'] == entry.key,
        orElse: () => <String, dynamic>{'price': 0},
      );
      total += (double.tryParse(item['price']?.toString() ?? '0') ?? 0) * entry.value;
    }
    return total;
  }

  int get _cartCount {
    return _cart.values.fold<int>(0, (s, q) => s + q);
  }

  Widget _buildItemsPane() {
    return Container(
      color: MistralColors.surface,
      child: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(12.0),
            child: Container(
              decoration: BoxDecoration(
                color: MistralColors.bgSoft,
                borderRadius: BorderRadius.circular(8),
                border: Border.all(color: MistralColors.line),
              ),
              padding: const EdgeInsets.symmetric(horizontal: 8),
              child: DropdownButtonHideUnderline(
                child: DropdownButton<String?>(
                  isExpanded: true,
                  value: _selectedTable,
                  hint: const Text('Select Table / Walk-in', style: TextStyle(color: MistralColors.muted)),
                  dropdownColor: MistralColors.surface,
                  iconEnabledColor: MistralColors.muted,
                  items: [
                    const DropdownMenuItem<String?>(
                      value: null,
                      child: Text('Walk-in', style: TextStyle(color: MistralColors.ink)),
                    ),
                    ..._tables.map((t) {
                      final name = t['name']?.toString() ?? '';
                      return DropdownMenuItem<String?>(
                        value: name,
                        child: Text(
                          '$name ${t['is_occupied'] == 1 ? "(Occupied)" : ""}',
                          style: const TextStyle(color: MistralColors.ink),
                        ),
                      );
                    }),
                  ],
                  onChanged: (val) => setState(() => _selectedTable = val),
                ),
              ),
            ),
          ),
          Expanded(
            child: _items.isEmpty
                ? const Center(
                    child: Padding(
                      padding: EdgeInsets.all(24),
                      child: Text(
                        'No bar items yet.\nAdd items from Bar Operations → Inventory.',
                        textAlign: TextAlign.center,
                        style: TextStyle(color: MistralColors.muted),
                      ),
                    ),
                  )
                : GridView.builder(
                    padding: const EdgeInsets.all(12),
                    gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
                      maxCrossAxisExtent: 170,
                      childAspectRatio: 0.85,
                      crossAxisSpacing: 10,
                      mainAxisSpacing: 10,
                    ),
                    itemCount: _items.length,
                    itemBuilder: (context, index) {
                      final item = _items[index];
                      return Material(
                        color: MistralColors.line,
                        borderRadius: BorderRadius.circular(10),
                        child: InkWell(
                          borderRadius: BorderRadius.circular(10),
                          onTap: () => _addToCart(item['id']),
                          child: Padding(
                            padding: const EdgeInsets.all(8.0),
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                const Icon(Icons.local_bar, size: 36, color: MistralColors.orange),
                                const SizedBox(height: 6),
                                Text(
                                  item['name']?.toString() ?? '',
                                  textAlign: TextAlign.center,
                                  maxLines: 2,
                                  overflow: TextOverflow.ellipsis,
                                  style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 12, color: MistralColors.ink),
                                ),
                                Text('₹${item['price'] ?? 0}', style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
                                if (item['stock_qty'] ?? item['stock'] != null)
                                  Text(
                                    'Stock: ${item['stock_qty'] ?? item['stock']}',
                                    style: const TextStyle(fontSize: 10, color: MistralColors.muted),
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
      ),
    );
  }

  Widget _buildCartPane() {
    return Container(
      color: MistralColors.surface,
      child: Column(
        children: [
          const Padding(
            padding: EdgeInsets.all(12.0),
            child: Text('Bar Order', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: MistralColors.ink)),
          ),
          Divider(height: 1, color: MistralColors.line),
          Expanded(
            child: _cart.isEmpty
                ? const Center(child: Text('Cart is empty', style: TextStyle(color: MistralColors.muted)))
                : ListView.builder(
                    itemCount: _cart.length,
                    itemBuilder: (context, index) {
                      final itemId = _cart.keys.elementAt(index);
                      final qty = _cart[itemId]!;
                      final item = _items.firstWhere(
                        (i) => i['id'] == itemId,
                        orElse: () => <String, dynamic>{'name': 'Unknown', 'price': 0},
                      );
                      final pour = _pourByItem[itemId];
                      return ListTile(
                        dense: true,
                        title: Text(item['name']?.toString() ?? 'Unknown', style: const TextStyle(color: MistralColors.ink)),
                        subtitle: Text(
                          '₹${item['price'] ?? 0} × $qty'
                          '${pour != null ? '  •  ${pour}ml peg' : ''}',
                          style: const TextStyle(color: MistralColors.muted),
                        ),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(
                              icon: const Icon(Icons.remove_circle_outline, color: MistralColors.muted),
                              onPressed: () => _removeFromCart(itemId),
                            ),
                            Text(qty.toString(), style: const TextStyle(color: MistralColors.ink)),
                            IconButton(
                              icon: const Icon(Icons.add_circle_outline, color: MistralColors.muted),
                              onPressed: () => _addToCart(itemId),
                            ),
                          ],
                        ),
                      );
                    },
                  ),
          ),
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Total:', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: MistralColors.ink)),
                    Text(
                      '₹${_totalAmount.toStringAsFixed(2)}',
                      style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: MistralColors.green),
                    ),
                  ],
                ),
                const SizedBox(height: 12),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    minimumSize: const Size(double.infinity, 48),
                    backgroundColor: _cart.isEmpty ? MistralColors.muted : MistralColors.green,
                    foregroundColor: Colors.white,
                  ),
                  onPressed: _cart.isEmpty ? null : _checkout,
                  child: const Text('Place Order', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                ),
                if (_selectedTable == null && _cart.isNotEmpty)
                  const Padding(
                    padding: EdgeInsets.only(top: 8.0),
                    child: Text(
                      'No table selected — will be marked as walk-in',
                      style: TextStyle(fontSize: 11, color: MistralColors.orange),
                    ),
                  ),
              ],
            ),
          )
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());
    if (_loadError != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
              const SizedBox(height: 12),
              const Text(
                'Failed to load Bar POS',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(_loadError!, textAlign: TextAlign.center, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: () {
                  setState(() => _isLoading = true);
                  _fetchPosData();
                },
                icon: const Icon(Icons.refresh),
                label: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    final screenWidth = MediaQuery.of(context).size.width;
    final isWide = screenWidth >= 900;

    if (isWide) {
      return Row(
        children: [
          Expanded(flex: 2, child: _buildItemsPane()),
          SizedBox(width: 360, child: _buildCartPane()),
        ],
      );
    }

    return Column(
      children: [
        Container(
          color: MistralColors.surface,
          child: TabBar(
            controller: _tabController,
            indicatorColor: MistralColors.orange,
            labelColor: MistralColors.ink,
            unselectedLabelColor: MistralColors.muted,
            tabs: [
              const Tab(icon: Icon(Icons.local_bar), text: 'Items'),
              Tab(
                icon: Stack(
                  clipBehavior: Clip.none,
                  children: [
                    const Icon(Icons.shopping_cart),
                    if (_cartCount > 0)
                      Positioned(
                        right: -8,
                        top: -6,
                        child: Container(
                          padding: const EdgeInsets.symmetric(horizontal: 5, vertical: 1),
                          decoration: BoxDecoration(
                            color: MistralColors.red,
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: Text(
                            '$_cartCount',
                            style: const TextStyle(color: MistralColors.ink, fontSize: 10, fontWeight: FontWeight.bold),
                          ),
                        ),
                      ),
                  ],
                ),
                text: 'Cart',
              ),
            ],
          ),
        ),
        Expanded(
          child: TabBarView(
            controller: _tabController,
            children: [_buildItemsPane(), _buildCartPane()],
          ),
        ),
      ],
    );
  }
}

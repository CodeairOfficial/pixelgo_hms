import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:provider/provider.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/providers/scope_provider.dart';
import 'package:shared_core/core/services/razorpay_service.dart';

class RestaurantPosScreen extends StatefulWidget {
  const RestaurantPosScreen({super.key});

  @override
  State<RestaurantPosScreen> createState() => _RestaurantPosScreenState();
}

class _RestaurantPosScreenState extends State<RestaurantPosScreen> with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _categories = [];
  List<Map<String, dynamic>> _items = [];
  List<Map<String, dynamic>> _tables = [];
  List<Map<String, dynamic>> _bookings = [];
  int? _selectedCategoryId;
  String _query = '';

  String _mode = 'dine_in';
  String _guestType = 'new';
  int? _selectedTableId;
  int? _selectedBookingId;
  bool _chargeToRoom = true;
  String _paymentMethod = 'cash';
  bool _payNow = true;
  final _paymentRefCtrl = TextEditingController();
  final _guestNameCtrl = TextEditingController();

  final Map<String, _CartLine> _cart = {};

  late TabController _tabController;

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _fetchPosData();
    // B1: let the scope switcher save this cart as a draft (held order)
    // instead of blocking the switch with no way forward.
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (!mounted) return;
      context.read<ScopeProvider>().onDraftPosCart = _placeCartAsDraft;
    });
  }

  @override
  void dispose() {
    try {
      final scope = context.read<ScopeProvider>();
      if (scope.onDraftPosCart == _placeCartAsDraft) scope.onDraftPosCart = null;
      scope.setOpenPosOrder(null);
      scope.setPosCartActive(false);
    } catch (_) {}
    _tabController.dispose();
    _guestNameCtrl.dispose();
    _paymentRefCtrl.dispose();
    super.dispose();
  }

  /// B1: mirror the cart / open-order state into the ScopeProvider so a
  /// scope switch can be blocked while this POS order is open.
  void _syncPosScopeState() {
    try {
      context.read<ScopeProvider>().setPosCartActive(_cart.isNotEmpty);
    } catch (_) {}
  }

  /// B1: place the in-progress cart as a held (draft) order so a scope
  /// switch can proceed. Returns false when the cart cannot be placed
  /// yet (e.g. no table picked) — the switch then stays blocked.
  Future<bool> _placeCartAsDraft() async {
    if (_cart.isEmpty) return false;
    final payload = _orderPayloadOrNull();
    if (payload == null) return false;
    try {
      final res = await _api.post('/restaurant/pos/order', payload);
      final orderId = (res is Map) ? res['order_id'] : null;
      if (orderId == null) return false;
      await _api.post('/restaurant/order/status/$orderId', {'status': 'hold'});
      if (!mounted) return true;
      setState(() => _cart.clear());
      _syncPosScopeState();
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Order #$orderId saved as draft')),
      );
      return true;
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      }
      return false;
    }
  }

  /// Shared order payload for the checkout sheet and the draft path.
  /// Returns null (with a snackbar) when the order cannot be placed yet.
  Map<String, dynamic>? _orderPayloadOrNull() {
    if (_mode == 'dine_in' && _selectedTableId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select table')));
      return null;
    }
    if (_guestType == 'new' && _guestNameCtrl.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Guest name is required')));
      return null;
    }
    if (_guestType == 'hotel_guest' && _selectedBookingId == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select booking')));
      return null;
    }
    return <String, dynamic>{
      'mode': _mode,
      'guest_type': _guestType,
      'table_id': _mode == 'dine_in' ? _selectedTableId : null,
      'booking_id': _guestType == 'hotel_guest' ? _selectedBookingId : null,
      'charge_to_room': _guestType == 'hotel_guest' ? _chargeToRoom : false,
      'guest_name': _guestType == 'new' ? _guestNameCtrl.text.trim() : null,
      'payment_method': _guestType == 'new'
          ? _paymentMethod
          : (_guestType == 'hotel_guest' && !_chargeToRoom ? _paymentMethod : null),
      'items': _cart.values
          .map((line) => {
                'id': line.item['id'],
                'quantity': line.qty,
                if (line.variant != null) 'variant_id': line.variant!['id'],
              })
          .toList(),
    };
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
      final response = await _api.get('/restaurant/pos');
      if (!mounted) return;
      setState(() {
        _categories = _asMapList(response is Map ? response['categories'] : null);
        _items = _asMapList(response is Map ? response['foodItems'] : null);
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

  List<Map<String, dynamic>> get _filteredItems {
    return _items.where((it) {
      final name = it['name']?.toString().toLowerCase() ?? '';
      final qOk = _query.isEmpty || name.contains(_query.toLowerCase());
      final cId = it['category_id'];
      final cOk = _selectedCategoryId == null || cId == _selectedCategoryId;
      return qOk && cOk;
    }).toList();
  }

  void _addLine(Map<String, dynamic> item, {Map<String, dynamic>? variant}) {
    final itemId = item['id'];
    if (itemId == null) return;
    final variantId = variant?['id'] ?? 0;
    final key = '${itemId}_$variantId';
    setState(() {
      final existing = _cart[key];
      if (existing != null) {
        existing.qty += 1;
      } else {
        _cart[key] = _CartLine(item: item, variant: variant, qty: 1);
      }
    });
    _syncPosScopeState();
  }

  Future<void> _addToCart(Map<String, dynamic> item) async {
    final variantsRaw = item['variants'];
    final variants = variantsRaw is List
        ? variantsRaw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList()
        : <Map<String, dynamic>>[];

    if (variants.isEmpty) {
      _addLine(item);
      return;
    }

    final selected = await showDialog<Map<String, dynamic>?>(
      context: context,
      barrierColor: MistralColors.ink.withOpacity(0.65),
      builder: (c) => Dialog(
        backgroundColor: MistralColors.surface,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
          side: BorderSide(color: MistralColors.line),
        ),
        child: Padding(
          padding: const EdgeInsets.fromLTRB(16, 18, 16, 12),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                item['name']?.toString() ?? 'Select Variant',
                style: const TextStyle(color: MistralColors.ink, fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 4),
              const Text(
                'Tap a variant to add it to the order',
                style: TextStyle(color: MistralColors.muted, fontSize: 12),
              ),
              const SizedBox(height: 12),
              ConstrainedBox(
                constraints: const BoxConstraints(maxHeight: 320),
                child: ListView.separated(
                  shrinkWrap: true,
                  itemCount: variants.length,
                  separatorBuilder: (_, __) => const SizedBox(height: 8),
                  itemBuilder: (context, i) {
                    final vm = variants[i];
                    final price = (vm['price'] is num)
                        ? (vm['price'] as num).toDouble()
                        : (double.tryParse(vm['price']?.toString() ?? '0') ?? 0);
                    // Precompute display strings so the inline rendering can never
                    // accidentally show raw interpolation syntax.
                    final variantName = vm['name']?.toString() ?? '';
                    final priceText = '₹' + price.toStringAsFixed(2);
                    return Material(
                      color: MistralColors.bgSoft,
                      borderRadius: BorderRadius.circular(12),
                      child: InkWell(
                        borderRadius: BorderRadius.circular(12),
                        onTap: () => Navigator.pop(c, vm),
                        child: Container(
                          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(12),
                            border: Border.all(color: MistralColors.line),
                          ),
                          child: Row(
                            children: [
                              Container(
                                width: 36,
                                height: 36,
                                decoration: BoxDecoration(
                                  color: MistralColors.orange.withOpacity(0.15),
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: const Icon(Icons.restaurant_menu, color: MistralColors.orange, size: 20),
                              ),
                              const SizedBox(width: 12),
                              Expanded(
                                child: Column(
                                  crossAxisAlignment: CrossAxisAlignment.start,
                                  children: [
                                    Text(
                                      variantName,
                                      style: const TextStyle(color: MistralColors.ink, fontSize: 15, fontWeight: FontWeight.w600),
                                    ),
                                    const SizedBox(height: 2),
                                    Text(
                                      priceText,
                                      style: const TextStyle(color: MistralColors.green, fontSize: 13),
                                    ),
                                  ],
                                ),
                              ),
                              const Icon(Icons.add_circle, color: MistralColors.steel950, size: 28),
                            ],
                          ),
                        ),
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(height: 8),
              Align(
                alignment: Alignment.centerRight,
                child: TextButton(
                  onPressed: () => Navigator.pop(c),
                  child: const Text('Cancel', style: TextStyle(color: MistralColors.muted)),
                ),
              ),
            ],
          ),
        ),
      ),
    );
    if (selected == null) return;
    _addLine(item, variant: selected);
  }

  double get _cartTotal {
    return _cart.values.fold<double>(0, (sum, line) => sum + line.lineTotal);
  }

  int get _cartCount {
    return _cart.values.fold<int>(0, (s, l) => s + l.qty);
  }

  /// After `placeOrder` creates the RestaurantOrder, hand off to Razorpay.
  /// Backend POST `/restaurant/pos/razorpay/initiate` creates a Razorpay Route
  /// order (with vendor commission split when KYC linked); Flutter launches
  /// the native sheet via [RazorpayService] and POSTs the signature back to
  /// `/restaurant/pos/razorpay/verify`.
  Future<void> _launchRazorpayForRestaurantOrder(dynamic orderId) async {
    Map<String, dynamic>? rp;
    try {
      final init = await _api.post('/restaurant/pos/razorpay/initiate', {
        'order_id': orderId,
      });
      rp = init is Map ? Map<String, dynamic>.from(init) : null;
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Razorpay init failed: $e')),
        );
      }
      return;
    }

    if (rp == null || rp['rzp_order_id'] == null || rp['razorpay_key'] == null) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Razorpay payload missing. Cannot launch checkout.')),
        );
      }
      return;
    }

    final amount = (rp['amount'] as num?)?.toDouble() ?? _cartTotal;
    final amountPaise = rp['amount_paise'] is int
        ? rp['amount_paise'] as int
        : (amount * 100).round();

    final result = await RazorpayService.launchOnce(
      key: rp['razorpay_key'].toString(),
      orderId: rp['rzp_order_id'].toString(),
      amountInPaise: amountPaise,
      currency: 'INR',
      name: 'Restaurant Order',
      description: 'Order #$orderId',
      notes: {'restaurant_order_id': orderId.toString()},
    );

    if (!mounted) return;
    switch (result.status) {
      case RazorpayResultStatus.success:
        try {
          await _api.post('/restaurant/pos/razorpay/verify', {
            'order_id': orderId,
            'razorpay_order_id': result.orderId,
            'razorpay_payment_id': result.paymentId,
            'razorpay_signature': result.signature,
          });
          if (!mounted) return;
          setState(() => _cart.clear());
          try {
            context.read<ScopeProvider>().setOpenPosOrder(null);
            context.read<ScopeProvider>().setPosCartActive(false);
          } catch (_) {}
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(
              content: Text('Payment verified — order paid'),
              backgroundColor: MistralColors.green,
            ),
          );
          setState(() => _isLoading = true);
          await _fetchPosData();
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

  Future<void> _checkout() async {
    if (_cart.isEmpty) return;

    InputDecoration darkInput(String label) => InputDecoration(
          isDense: true,
          labelText: label,
          labelStyle: const TextStyle(color: MistralColors.muted, fontSize: 13),
          filled: true,
          fillColor: MistralColors.bgSoft,
          border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(8),
            borderSide: BorderSide(color: MistralColors.line),
          ),
          enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(8),
            borderSide: BorderSide(color: MistralColors.line),
          ),
        );

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: MistralColors.surface,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (c) => StatefulBuilder(
        builder: (c, setModalState) {
          if (_mode == 'room_delivery' && _guestType != 'hotel_guest') {
            _guestType = 'hotel_guest';
          }
          if (_guestType == 'hotel_guest' && _chargeToRoom) {
            _payNow = false;
          }

          Future<void> placeOrder() async {
            final payload = _orderPayloadOrNull();
            if (payload == null) return;

            try {
              final res = await _api.post('/restaurant/pos/order', payload);
              final orderId = (res is Map) ? res['order_id'] : null;

              // Razorpay native checkout — bypass the manual cash/upi/card
              // payment-log path. Backend creates the Razorpay Route order
              // upstream via /restaurant/pos/razorpay/initiate.
              final needsPayment = _payNow &&
                  orderId != null &&
                  (_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom));
              if (needsPayment && _paymentMethod == 'razorpay') {
                if (!mounted) return;
                Navigator.pop(c);
                await _launchRazorpayForRestaurantOrder(orderId);
                return;
              }

              if (needsPayment) {
                await _api.post('/restaurant/order/$orderId/payments', {
                  'method': _paymentMethod,
                  'amount': _cartTotal,
                  'reference': _paymentRefCtrl.text.trim().isEmpty ? null : _paymentRefCtrl.text.trim(),
                });
              }
              if (!mounted) return;
              Navigator.pop(c);
              setState(() => _cart.clear());
              // B1: an unpaid order stays open on this branch — a scope
              // switch must block (or draft) until it is settled.
              try {
                final scope = context.read<ScopeProvider>();
                scope.setPosCartActive(false);
                if (!needsPayment) {
                  final oid = orderId is int ? orderId : int.tryParse(orderId.toString());
                  scope.setOpenPosOrder(oid);
                }
              } catch (_) {}
              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Order placed')));
              setState(() => _isLoading = true);
              await _fetchPosData();
            } catch (e) {
              if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
            }
          }

          return Padding(
            padding: EdgeInsets.only(
              left: 16,
              right: 16,
              top: 16,
              bottom: MediaQuery.of(context).viewInsets.bottom + 16,
            ),
            child: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text('Checkout', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: MistralColors.ink)),
                  const SizedBox(height: 12),
                  DropdownButtonFormField<String>(
                    initialValue: _mode,
                    style: const TextStyle(color: MistralColors.ink),
                    dropdownColor: MistralColors.surface,
                    decoration: darkInput('Mode'),
                    items: const [
                      DropdownMenuItem(value: 'dine_in', child: Text('Dine In', style: TextStyle(color: MistralColors.ink))),
                      DropdownMenuItem(value: 'takeaway', child: Text('Takeaway', style: TextStyle(color: MistralColors.ink))),
                      DropdownMenuItem(value: 'room_delivery', child: Text('Room Delivery', style: TextStyle(color: MistralColors.ink))),
                    ],
                    onChanged: (v) => setModalState(() => _mode = v ?? _mode),
                  ),
                  if (_mode == 'dine_in') ...[
                    const SizedBox(height: 10),
                    DropdownButtonFormField<int>(
                      initialValue: _selectedTableId,
                      style: const TextStyle(color: MistralColors.ink),
                      dropdownColor: MistralColors.surface,
                      decoration: darkInput('Table'),
                      items: _tables
                          .map<DropdownMenuItem<int>?>((t) {
                            final id = t['id'];
                            if (id is! int) return null;
                            return DropdownMenuItem<int>(
                              value: id,
                              child: Text(
                                '${t['name'] ?? ''} ${t['is_occupied'] == 1 ? "(Occupied)" : ""}',
                                style: const TextStyle(color: MistralColors.ink),
                              ),
                            );
                          })
                          .whereType<DropdownMenuItem<int>>()
                          .toList(),
                      onChanged: (v) => setModalState(() => _selectedTableId = v),
                    ),
                  ],
                  const SizedBox(height: 12),
                  SegmentedButton<String>(
                    style: ButtonStyle(
                      foregroundColor: WidgetStateProperty.resolveWith((states) =>
                          states.contains(WidgetState.selected) ? Colors.white : MistralColors.muted),
                      backgroundColor: WidgetStateProperty.resolveWith((states) =>
                          states.contains(WidgetState.selected) ? MistralColors.steel950 : MistralColors.bgSoft),
                      side: WidgetStateProperty.all(BorderSide(color: MistralColors.line)),
                    ),
                    segments: const [
                      ButtonSegment(value: 'new', label: Text('Walk-in')),
                      ButtonSegment(value: 'hotel_guest', label: Text('Hotel Guest')),
                    ],
                    selected: {_guestType},
                    onSelectionChanged: (s) => setModalState(() => _guestType = s.first),
                  ),
                  const SizedBox(height: 12),
                  if (_guestType == 'new')
                    TextField(
                      controller: _guestNameCtrl,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: darkInput('Guest Name'),
                    ),
                  if (_guestType == 'hotel_guest') ...[
                    DropdownButtonFormField<int>(
                      initialValue: _selectedBookingId,
                      style: const TextStyle(color: MistralColors.ink),
                      dropdownColor: MistralColors.surface,
                      decoration: darkInput('Booking'),
                      items: _bookings
                          .map<DropdownMenuItem<int>?>((b) {
                            final id = b['id'];
                            if (id is! int) return null;
                            final rooms = b['active_booked_rooms'] ?? b['activeBookedRooms'];
                            String roomNo = '';
                            if (rooms is List && rooms.isNotEmpty) {
                              final first = rooms.first;
                              if (first is Map) {
                                final room = first['room'];
                                if (room is Map) {
                                  roomNo = room['room_number']?.toString() ?? '';
                                }
                              }
                            }
                            String guestName = '';
                            final guest = b['guest'];
                            if (guest is Map) guestName = guest['name']?.toString() ?? '';
                            if (guestName.isEmpty) {
                              final user = b['user'];
                              if (user is Map) {
                                guestName = '${user['firstname'] ?? ''} ${user['lastname'] ?? ''}'.trim();
                              }
                            }
                            return DropdownMenuItem<int>(
                              value: id,
                              child: Text(
                                '#$id ${roomNo.isNotEmpty ? "Room $roomNo" : ""} ${guestName.isNotEmpty ? "- $guestName" : ""}',
                                style: const TextStyle(color: MistralColors.ink),
                              ),
                            );
                          })
                          .whereType<DropdownMenuItem<int>>()
                          .toList(),
                      onChanged: (v) => setModalState(() => _selectedBookingId = v),
                    ),
                    SwitchListTile(
                      contentPadding: EdgeInsets.zero,
                      value: _chargeToRoom,
                      activeThumbColor: MistralColors.steel950,
                      onChanged: (v) => setModalState(() => _chargeToRoom = v),
                      title: const Text('Charge to room', style: TextStyle(color: MistralColors.ink)),
                    ),
                  ],
                  if (_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom)) ...[
                    const SizedBox(height: 10),
                    DropdownButtonFormField<String>(
                      initialValue: _paymentMethod,
                      style: const TextStyle(color: MistralColors.ink),
                      dropdownColor: MistralColors.surface,
                      decoration: darkInput('Payment Method'),
                      items: const [
                        DropdownMenuItem(value: 'razorpay', child: Text('Razorpay (UPI/Card online)', style: TextStyle(color: MistralColors.ink))),
                        DropdownMenuItem(value: 'cash', child: Text('Cash', style: TextStyle(color: MistralColors.ink))),
                        DropdownMenuItem(value: 'upi', child: Text('UPI (manual)', style: TextStyle(color: MistralColors.ink))),
                        DropdownMenuItem(value: 'card', child: Text('Card (manual)', style: TextStyle(color: MistralColors.ink))),
                      ],
                      onChanged: (v) => setModalState(() => _paymentMethod = v ?? _paymentMethod),
                    ),
                  ],
                  if (_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom))
                    SwitchListTile(
                      contentPadding: EdgeInsets.zero,
                      value: _payNow,
                      activeThumbColor: MistralColors.steel950,
                      onChanged: (v) => setModalState(() => _payNow = v),
                      title: const Text('Pay now', style: TextStyle(color: MistralColors.ink)),
                    ),
                  if ((_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom)) && _payNow)
                    TextField(
                      controller: _paymentRefCtrl,
                      style: const TextStyle(color: MistralColors.ink),
                      decoration: darkInput('Reference (optional)'),
                    ),
                  const SizedBox(height: 12),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text('Total', style: TextStyle(fontWeight: FontWeight.bold, color: MistralColors.ink, fontSize: 16)),
                      Text('₹' + _cartTotal.toStringAsFixed(2),
                          style: const TextStyle(
                              fontWeight: FontWeight.bold, color: MistralColors.green, fontSize: 18)),
                    ],
                  ),
                  const SizedBox(height: 16),
                  SizedBox(
                    width: double.infinity,
                    height: 48,
                    child: ElevatedButton.icon(
                      icon: const Icon(Icons.check_circle, color: Colors.white),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: MistralColors.green,
                        foregroundColor: Colors.white,
                      ),
                      onPressed: placeOrder,
                      label: const Text('Place Order',
                          style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold, fontSize: 16)),
                    ),
                  ),
                ],
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildItemsPane() {
    return Container(
      color: MistralColors.surface,
      child: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(12.0),
            child: Row(
              children: [
                Expanded(
                  child: Container(
                    decoration: BoxDecoration(
                      color: MistralColors.bgSoft,
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: MistralColors.line),
                    ),
                    padding: const EdgeInsets.symmetric(horizontal: 8),
                    child: DropdownButtonHideUnderline(
                      child: DropdownButton<int?>(
                        isExpanded: true,
                        value: _selectedCategoryId,
                        dropdownColor: MistralColors.surface,
                        hint: const Text('All Categories', style: TextStyle(color: MistralColors.muted)),
                        style: const TextStyle(color: MistralColors.ink),
                        iconEnabledColor: MistralColors.muted,
                        items: [
                          const DropdownMenuItem<int?>(
                            value: null,
                            child: Text('All Categories', style: TextStyle(color: MistralColors.ink)),
                          ),
                          ..._categories.map<DropdownMenuItem<int?>>(
                            (c) => DropdownMenuItem<int?>(
                              value: c['id'] is int ? c['id'] as int : null,
                              child: Text(c['name']?.toString() ?? '', style: const TextStyle(color: MistralColors.ink)),
                            ),
                          ),
                        ],
                        onChanged: (val) => setState(() => _selectedCategoryId = val),
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: TextField(
                    style: const TextStyle(color: MistralColors.ink),
                    decoration: InputDecoration(
                      isDense: true,
                      hintText: 'Search items...',
                      hintStyle: const TextStyle(color: MistralColors.muted),
                      prefixIcon: const Icon(Icons.search, color: MistralColors.muted),
                      filled: true,
                      fillColor: MistralColors.bgSoft,
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(8),
                        borderSide: BorderSide(color: MistralColors.line),
                      ),
                      enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(8),
                        borderSide: BorderSide(color: MistralColors.line),
                      ),
                    ),
                    onChanged: (v) => setState(() => _query = v),
                  ),
                ),
              ],
            ),
          ),
          Expanded(
            child: _filteredItems.isEmpty
                ? Center(
                    child: Padding(
                      padding: const EdgeInsets.all(24),
                      child: Text(
                        _items.isEmpty
                            ? 'No menu items yet.\nAdd categories and items from\nManage Restaurant → Items.'
                            : 'No items match your filter.',
                        textAlign: TextAlign.center,
                        style: const TextStyle(color: MistralColors.muted),
                      ),
                    ),
                  )
                : GridView.builder(
                    padding: const EdgeInsets.all(12),
                    gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
                      maxCrossAxisExtent: 160,
                      childAspectRatio: 0.85,
                      crossAxisSpacing: 10,
                      mainAxisSpacing: 10,
                    ),
                    itemCount: _filteredItems.length,
                    itemBuilder: (context, index) {
                      final item = _filteredItems[index];
                      final hasVariants = (item['variants'] is List) && (item['variants'] as List).isNotEmpty;
                      final priceNum = (item['price'] is num)
                          ? (item['price'] as num).toDouble()
                          : (double.tryParse(item['price']?.toString() ?? '0') ?? 0);
                      // For variant items the row price is meaningless — show "Options" instead
                      final priceLabel = hasVariants ? 'Options ▾' : ('₹' + priceNum.toStringAsFixed(2));
                      return Material(
                        color: MistralColors.line,
                        borderRadius: BorderRadius.circular(10),
                        child: InkWell(
                          borderRadius: BorderRadius.circular(10),
                          onTap: () => _addToCart(item),
                          child: Padding(
                            padding: const EdgeInsets.all(8.0),
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                const Icon(Icons.fastfood, size: 36, color: MistralColors.orange),
                                const SizedBox(height: 6),
                                Text(
                                  item['name']?.toString() ?? '',
                                  textAlign: TextAlign.center,
                                  maxLines: 2,
                                  overflow: TextOverflow.ellipsis,
                                  style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 12, color: MistralColors.ink),
                                ),
                                const SizedBox(height: 2),
                                Text(
                                  priceLabel,
                                  style: TextStyle(
                                    fontSize: 12,
                                    color: hasVariants ? MistralColors.orange : MistralColors.muted,
                                    fontWeight: hasVariants ? FontWeight.w600 : FontWeight.normal,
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
      ),
    );
  }

  Widget _buildCartPane({bool showCheckout = true}) {
    return Container(
      color: MistralColors.surface,
      child: Column(
        children: [
          const Padding(
            padding: EdgeInsets.all(12.0),
            child: Text('Current Order', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: MistralColors.ink)),
          ),
          Divider(height: 1, color: MistralColors.line),
          Expanded(
            child: _cart.isEmpty
                ? const Center(child: Text('Cart is empty', style: TextStyle(color: MistralColors.muted)))
                : ListView.builder(
                    itemCount: _cart.length,
                    itemBuilder: (context, index) {
                      final key = _cart.keys.elementAt(index);
                      final line = _cart[key]!;
                      final subtitle = '₹' + line.unitPrice.toStringAsFixed(2) + ' x ' + line.qty.toString();
                      return ListTile(
                        dense: true,
                        title: Text(line.displayName, maxLines: 2, overflow: TextOverflow.ellipsis, style: const TextStyle(color: MistralColors.ink)),
                        subtitle: Text(subtitle, style: const TextStyle(color: MistralColors.muted)),
                        trailing: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            IconButton(
                              icon: const Icon(Icons.remove_circle_outline, color: MistralColors.muted),
                              onPressed: () {
                                setState(() {
                                  if (line.qty > 1) {
                                    line.qty -= 1;
                                  } else {
                                    _cart.remove(key);
                                  }
                                });
                                _syncPosScopeState();
                              },
                            ),
                            Text(line.qty.toString(), style: const TextStyle(color: MistralColors.ink)),
                            IconButton(
                              icon: const Icon(Icons.add_circle_outline, color: MistralColors.muted),
                              onPressed: () {
                                setState(() => line.qty += 1);
                              },
                            ),
                          ],
                        ),
                      );
                    },
                  ),
          ),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16.0, vertical: 8),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Total', style: TextStyle(fontWeight: FontWeight.bold, color: MistralColors.ink)),
                Text('₹' + _cartTotal.toStringAsFixed(2), style: const TextStyle(fontWeight: FontWeight.bold, color: MistralColors.ink)),
              ],
            ),
          ),
          if (showCheckout)
            Padding(
              padding: const EdgeInsets.all(12.0),
              child: ElevatedButton(
                style: ElevatedButton.styleFrom(
                  minimumSize: const Size(double.infinity, 48),
                  backgroundColor: MistralColors.green,
                  foregroundColor: Colors.white,
                ),
                onPressed: _cart.isEmpty ? null : _checkout,
                child: const Text('Checkout', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
              ),
            ),
        ],
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }
    if (_loadError != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, color: MistralColors.red, size: 48),
              const SizedBox(height: 12),
              Text(
                'Failed to load POS data',
                style: const TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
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

    // Use MediaQuery (not LayoutBuilder constraints, which can be inconsistent
    // when nested under glass/clip layers) to pick the layout. Side-by-side
    // requires at least ~900dp of comfortable width.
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

    // Mobile / narrow: tabbed layout — Items tab + Cart tab.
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
              const Tab(icon: Icon(Icons.restaurant_menu), text: 'Items'),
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
            children: [
              _buildItemsPane(),
              _buildCartPane(),
            ],
          ),
        ),
      ],
    );
  }
}

class _CartLine {
  final Map<String, dynamic> item;
  final Map<String, dynamic>? variant;
  int qty;

  _CartLine({required this.item, required this.variant, required this.qty});

  String get displayName {
    final name = item['name']?.toString() ?? '';
    final vName = variant?['name']?.toString();
    return vName == null ? name : '$name - $vName';
  }

  double get unitPrice {
    final v = variant?['price'];
    if (v != null) return double.tryParse(v.toString()) ?? 0;
    return double.tryParse(item['price']?.toString() ?? '0') ?? 0;
  }

  double get lineTotal => unitPrice * qty;
}

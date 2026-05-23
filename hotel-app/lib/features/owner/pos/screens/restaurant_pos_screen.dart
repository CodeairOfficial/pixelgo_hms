import 'package:flutter/material.dart';
import '../../../../core/api/api_client.dart';

class RestaurantPosScreen extends StatefulWidget {
  const RestaurantPosScreen({super.key});

  @override
  State<RestaurantPosScreen> createState() => _RestaurantPosScreenState();
}

class _RestaurantPosScreenState extends State<RestaurantPosScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  List<dynamic> _categories = [];
  List<dynamic> _items = [];
  List<dynamic> _tables = [];
  List<dynamic> _bookings = [];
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

  @override
  void initState() {
    super.initState();
    _fetchPosData();
  }

  @override
  void dispose() {
    _guestNameCtrl.dispose();
    _paymentRefCtrl.dispose();
    super.dispose();
  }

  Future<void> _fetchPosData() async {
    try {
      final response = await _api.get('/restaurant/pos');
      if (mounted) {
        setState(() {
          _categories = response['categories'] ?? [];
          _items = response['foodItems'] ?? [];
          _tables = response['tables'] ?? [];
          _bookings = response['bookings'] ?? [];
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  List<dynamic> get _filteredItems {
    return _items.where((it) {
      final name = it['name']?.toString().toLowerCase() ?? '';
      final qOk = _query.isEmpty || name.contains(_query.toLowerCase());
      final cOk = _selectedCategoryId == null || it['category_id'] == _selectedCategoryId;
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
  }

  Future<void> _addToCart(Map<String, dynamic> item) async {
    final variantsRaw = item['variants'];
    final variants = variantsRaw is List ? variantsRaw.cast<dynamic>() : <dynamic>[];

    if (variants.isEmpty) {
      _addLine(item);
      return;
    }

    final selected = await showDialog<Map<String, dynamic>?>(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(item['name']?.toString() ?? 'Select Variant'),
        content: SizedBox(
          width: 360,
          child: ListView.builder(
            shrinkWrap: true,
            itemCount: variants.length,
            itemBuilder: (context, i) {
              final v = variants[i];
              if (v is! Map) return const SizedBox.shrink();
              final vm = Map<String, dynamic>.from(v);
              return ListTile(
                title: Text(vm['name']?.toString() ?? ''),
                trailing: Text('\$${vm['price'] ?? 0}'),
                onTap: () => Navigator.pop(c, vm),
              );
            },
          ),
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c), child: const Text('Cancel')),
        ],
      ),
    );
    if (selected == null) return;
    _addLine(item, variant: selected);
  }

  double get _cartTotal {
    return _cart.values.fold<double>(0, (sum, line) => sum + line.lineTotal);
  }

  Future<void> _checkout() async {
    if (_cart.isEmpty) return;

    await showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (c) => StatefulBuilder(
        builder: (c, setModalState) {
          final canRoomDelivery = true;
          if (_mode == 'room_delivery' && _guestType != 'hotel_guest') {
            _guestType = 'hotel_guest';
          }
          if (_guestType == 'hotel_guest' && _chargeToRoom) {
            _payNow = false;
          }
          if (!canRoomDelivery && _mode == 'room_delivery') {
            _mode = 'takeaway';
          }

          Future<void> placeOrder() async {
            if (_mode == 'dine_in' && _selectedTableId == null) {
              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select table')));
              return;
            }
            if (_guestType == 'new' && _guestNameCtrl.text.trim().isEmpty) {
              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Guest name is required')));
              return;
            }
            if (_guestType == 'hotel_guest' && _selectedBookingId == null) {
              ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Select booking')));
              return;
            }

            final payload = <String, dynamic>{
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

            try {
              final res = await _api.post('/restaurant/pos/order', payload);
              final orderId = (res is Map) ? res['order_id'] : null;
              if ((_payNow && orderId != null) && (_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom))) {
                await _api.post('/restaurant/order/$orderId/payments', {
                  'method': _paymentMethod,
                  'amount': _cartTotal,
                  'reference': _paymentRefCtrl.text.trim().isEmpty ? null : _paymentRefCtrl.text.trim(),
                });
              }
              if (!mounted) return;
              Navigator.pop(c);
              setState(() => _cart.clear());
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
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Checkout', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                const SizedBox(height: 12),
                DropdownButtonFormField<String>(
                  value: _mode,
                  decoration: const InputDecoration(labelText: 'Mode'),
                  items: const [
                    DropdownMenuItem(value: 'dine_in', child: Text('Dine In')),
                    DropdownMenuItem(value: 'takeaway', child: Text('Takeaway')),
                    DropdownMenuItem(value: 'room_delivery', child: Text('Room Delivery')),
                  ],
                  onChanged: (v) => setModalState(() => _mode = v ?? _mode),
                ),
                if (_mode == 'dine_in')
                  DropdownButtonFormField<int>(
                    value: _selectedTableId,
                    decoration: const InputDecoration(labelText: 'Table'),
                    items: _tables
                        .map<DropdownMenuItem<int>>((t) => DropdownMenuItem<int>(
                              value: t['id'],
                              child: Text('${t['name']} ${t['is_occupied'] == 1 ? "(Occupied)" : ""}'),
                            ))
                        .toList(),
                    onChanged: (v) => setModalState(() => _selectedTableId = v),
                  ),
                const SizedBox(height: 12),
                SegmentedButton<String>(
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
                    decoration: const InputDecoration(labelText: 'Guest Name'),
                  ),
                if (_guestType == 'hotel_guest') ...[
                  DropdownButtonFormField<int>(
                    value: _selectedBookingId,
                    decoration: const InputDecoration(labelText: 'Booking'),
                    items: _bookings
                        .map<DropdownMenuItem<int>>((b) {
                          final rooms = b['active_booked_rooms'] ?? b['activeBookedRooms'];
                          String roomNo = '';
                          if (rooms is List && rooms.isNotEmpty) {
                            roomNo = rooms.first?['room']?['room_number']?.toString() ?? '';
                          }
                          final user = b['user'];
                          final guest = b['guest'];
                          final guestName = guest?['name']?.toString() ??
                              (user != null ? '${user['firstname'] ?? ''} ${user['lastname'] ?? ''}'.trim() : '');
                          return DropdownMenuItem<int>(
                            value: b['id'],
                            child: Text('#${b['id']} ${roomNo.isNotEmpty ? "Room $roomNo" : ""} ${guestName.isNotEmpty ? "- $guestName" : ""}'),
                          );
                        })
                        .toList(),
                    onChanged: (v) => setModalState(() => _selectedBookingId = v),
                  ),
                  SwitchListTile(
                    contentPadding: EdgeInsets.zero,
                    value: _chargeToRoom,
                    onChanged: (v) => setModalState(() => _chargeToRoom = v),
                    title: const Text('Charge to room'),
                  ),
                ],
                if (_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom))
                  DropdownButtonFormField<String>(
                    value: _paymentMethod,
                    decoration: const InputDecoration(labelText: 'Payment Method'),
                    items: const [
                      DropdownMenuItem(value: 'cash', child: Text('Cash')),
                      DropdownMenuItem(value: 'upi', child: Text('UPI')),
                      DropdownMenuItem(value: 'card', child: Text('Card')),
                    ],
                    onChanged: (v) => setModalState(() => _paymentMethod = v ?? _paymentMethod),
                  ),
                if (_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom))
                  SwitchListTile(
                    contentPadding: EdgeInsets.zero,
                    value: _payNow,
                    onChanged: (v) => setModalState(() => _payNow = v),
                    title: const Text('Pay now'),
                  ),
                if ((_guestType == 'new' || (_guestType == 'hotel_guest' && !_chargeToRoom)) && _payNow)
                  TextField(
                    controller: _paymentRefCtrl,
                    decoration: const InputDecoration(labelText: 'Reference (optional)'),
                  ),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Total', style: TextStyle(fontWeight: FontWeight.bold)),
                    Text('\$${_cartTotal.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold)),
                  ],
                ),
                const SizedBox(height: 16),
                SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: ElevatedButton(
                    onPressed: placeOrder,
                    child: const Text('Place Order'),
                  ),
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) return const Center(child: CircularProgressIndicator());

    return Row(
      children: [
        // Left side: Items Grid
        Expanded(
          flex: 2,
          child: Column(
            children: [
              Padding(
                padding: const EdgeInsets.all(16.0),
                child: Row(
                  children: [
                    Expanded(
                      child: DropdownButtonFormField<int>(
                        value: _selectedCategoryId,
                        hint: const Text('All Categories'),
                        items: _categories
                            .map<DropdownMenuItem<int>>(
                              (c) => DropdownMenuItem<int>(
                                value: c['id'],
                                child: Text(c['name']?.toString() ?? ''),
                              ),
                            )
                            .toList(),
                        onChanged: (val) => setState(() => _selectedCategoryId = val),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: TextField(
                        decoration: const InputDecoration(
                          hintText: 'Search items...',
                          prefixIcon: Icon(Icons.search),
                        ),
                        onChanged: (v) => setState(() => _query = v),
                      ),
                    ),
                  ],
                ),
              ),
              Expanded(
                child: GridView.builder(
                  padding: const EdgeInsets.all(16),
                  gridDelegate: const SliverGridDelegateWithMaxCrossAxisExtent(
                    maxCrossAxisExtent: 200,
                    childAspectRatio: 0.8,
                    crossAxisSpacing: 16,
                    mainAxisSpacing: 16,
                  ),
                  itemCount: _filteredItems.length,
                  itemBuilder: (context, index) {
                    final item = _filteredItems[index];
                    final price = item['price'] ?? 0;
                    return Card(
                      child: InkWell(
                        onTap: () => _addToCart(Map<String, dynamic>.from(item as Map)),
                        child: Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            const Icon(Icons.fastfood, size: 48, color: Colors.orange),
                            const SizedBox(height: 8),
                            Text(item['name'], textAlign: TextAlign.center, style: const TextStyle(fontWeight: FontWeight.bold)),
                            Text('\$$price'),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
            ],
          ),
        ),
        // Right side: Cart
        Container(
          width: 350,
          color: Colors.grey.shade50,
          child: Column(
            children: [
              const Padding(
                padding: EdgeInsets.all(16.0),
                child: Text('Current Order', style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              ),
              const Divider(height: 1),
              Expanded(
                child: ListView.builder(
                  itemCount: _cart.length,
                  itemBuilder: (context, index) {
                    final key = _cart.keys.elementAt(index);
                    final line = _cart[key]!;
                    return ListTile(
                      title: Text(line.displayName),
                      subtitle: Text('\$${line.unitPrice.toStringAsFixed(2)} x ${line.qty}'),
                      trailing: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          IconButton(
                            icon: const Icon(Icons.remove_circle_outline),
                            onPressed: () {
                              setState(() {
                                if (line.qty > 1) {
                                  line.qty -= 1;
                                } else {
                                  _cart.remove(key);
                                }
                              });
                            },
                          ),
                          Text(line.qty.toString()),
                          IconButton(
                            icon: const Icon(Icons.add_circle_outline),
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
                padding: const EdgeInsets.symmetric(horizontal: 16.0),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Total', style: TextStyle(fontWeight: FontWeight.bold)),
                    Text('\$${_cartTotal.toStringAsFixed(2)}', style: const TextStyle(fontWeight: FontWeight.bold)),
                  ],
                ),
              ),
              Padding(
                padding: const EdgeInsets.all(16.0),
                child: ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    minimumSize: const Size(double.infinity, 50),
                    padding: const EdgeInsets.all(20),
                    backgroundColor: Colors.green,
                    foregroundColor: Colors.white,
                  ),
                  onPressed: _cart.isEmpty ? null : _checkout,
                  child: const Text('Checkout', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                ),
              )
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

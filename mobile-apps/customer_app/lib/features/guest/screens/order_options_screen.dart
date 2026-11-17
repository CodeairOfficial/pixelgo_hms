import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/widgets/state_widgets.dart';

/// In-stay ordering — guest browses menu of the hotel where they're checked in,
/// builds a cart, and submits with charge-to-room. Reads/writes go to
/// /api/v1/user/in-stay/*. If the user has no active booking the screen
/// shows an empty state inviting them to view bookings.
class OrderOptionsScreen extends StatefulWidget {
  const OrderOptionsScreen({super.key});

  @override
  State<OrderOptionsScreen> createState() => _OrderOptionsScreenState();
}

class _OrderOptionsScreenState extends State<OrderOptionsScreen> {
  final ApiClient _api = ApiClient();

  bool _loading = true;
  String? _error;
  bool _noActiveBooking = false;

  Map<String, dynamic> _booking = const {};
  List<dynamic> _categories = const [];
  List<dynamic> _items = const [];

  final Map<int, int> _cart = {}; // item_id → qty

  @override
  void initState() {
    super.initState();
    _loadMenu();
  }

  Future<void> _loadMenu() async {
    setState(() {
      _loading = true;
      _error = null;
      _noActiveBooking = false;
    });
    try {
      final res = await _api.getRaw('/api/v1/user/in-stay/menu');
      setState(() {
        _booking = (res is Map && res['booking'] is Map<String, dynamic>)
            ? res['booking'] as Map<String, dynamic>
            : <String, dynamic>{};
        _categories = (res is Map && res['categories'] is List)
            ? res['categories'] as List
            : const [];
        _items = (res is Map && res['items'] is List)
            ? res['items'] as List
            : const [];
        _loading = false;
      });
    } on UnauthorizedException {
      if (mounted) setState(() => _loading = false);
    } catch (e) {
      if (!mounted) return;
      final msg = e.toString();
      setState(() {
        if (msg.contains('No active booking')) {
          _noActiveBooking = true;
        } else {
          _error = msg;
        }
        _loading = false;
      });
    }
  }

  double get _cartTotal {
    double total = 0;
    for (final entry in _cart.entries) {
      final item = _items.firstWhere(
        (it) => (it as Map)['id'] == entry.key,
        orElse: () => const {},
      );
      if (item is Map && item['price'] != null) {
        total += (item['price'] as num).toDouble() * entry.value;
      }
    }
    return total;
  }

  int get _cartCount => _cart.values.fold<int>(0, (a, b) => a + b);

  Future<void> _submitOrder() async {
    if (_cart.isEmpty) return;
    final lines = _cart.entries
        .map((e) => {'item_id': e.key, 'qty': e.value})
        .toList();
    try {
      await _api.postRaw('/api/v1/user/in-stay/orders', {'items': lines});
      if (!mounted) return;
      setState(() => _cart.clear());
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Order placed — charged to your room')),
      );
    } on UnauthorizedException {
      // handled globally
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Could not place order: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('In-Stay Orders'),
      ),
      body: _loading
          ? const ListSkeleton(itemCount: 6, itemHeight: 72)
          : _noActiveBooking
              ? const EmptyState(
                  icon: Icons.hotel_outlined,
                  message:
                      'You need an active booking to use in-stay ordering. Check in first or browse the regular menu.',
                )
              : _error != null
                  ? ErrorState(message: _error!, onRetry: _loadMenu)
                  : Column(
                      children: [
                        if (_booking['booking_number'] != null)
                          Container(
                            width: double.infinity,
                            padding: const EdgeInsets.all(12),
                            color: MistralColors.mint,
                            child: Text(
                              'Charging to room — Booking #${_booking['booking_number']}',
                              style: TextStyle(color: MistralColors.greenDeep, fontWeight: FontWeight.w500),
                            ),
                          ),
                        Expanded(child: _buildMenu()),
                      ],
                    ),
      bottomNavigationBar: _cart.isEmpty
          ? null
          : SafeArea(
              child: Container(
                padding: const EdgeInsets.all(12),
                color: Theme.of(context).colorScheme.primaryContainer,
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text('$_cartCount item(s)',
                              style: const TextStyle(fontWeight: FontWeight.bold)),
                          Text('Total: ₹${_cartTotal.toStringAsFixed(2)}'),
                        ],
                      ),
                    ),
                    FilledButton.icon(
                      onPressed: _submitOrder,
                      icon: const Icon(Icons.send),
                      label: const Text('Place Order'),
                    ),
                  ],
                ),
              ),
            ),
    );
  }

  Widget _buildMenu() {
    if (_items.isEmpty) {
      return const EmptyState(
        icon: Icons.restaurant_menu,
        message: 'No menu items available right now',
      );
    }

    // Group by category
    final byCategory = <int, List<Map<String, dynamic>>>{};
    for (final it in _items) {
      final m = it as Map<String, dynamic>;
      final cid = (m['category_id'] is int) ? m['category_id'] as int : 0;
      byCategory.putIfAbsent(cid, () => []).add(m);
    }

    final catNames = <int, String>{};
    for (final c in _categories) {
      final m = c as Map<String, dynamic>;
      catNames[(m['id'] as num).toInt()] = (m['name'] ?? 'Other').toString();
    }

    final categoryIds = byCategory.keys.toList();

    return ListView.builder(
      padding: const EdgeInsets.symmetric(vertical: 8),
      itemCount: categoryIds.length,
      itemBuilder: (_, idx) {
        final cid = categoryIds[idx];
        final items = byCategory[cid]!;
        final catName = catNames[cid] ?? 'Other';
        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Padding(
              padding: const EdgeInsets.fromLTRB(16, 16, 16, 4),
              child: Text(
                catName,
                style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
            ),
            ...items.map(_buildItemTile),
          ],
        );
      },
    );
  }

  Widget _buildItemTile(Map<String, dynamic> item) {
    final id = (item['id'] as num).toInt();
    final qty = _cart[id] ?? 0;
    final price = (item['price'] as num?)?.toDouble() ?? 0;
    return ListTile(
      title: Text((item['name'] ?? '').toString()),
      subtitle: Text('₹${price.toStringAsFixed(2)}'),
      trailing: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          IconButton(
            icon: const Icon(Icons.remove_circle_outline),
            onPressed: qty > 0
                ? () => setState(() {
                      if (qty <= 1) {
                        _cart.remove(id);
                      } else {
                        _cart[id] = qty - 1;
                      }
                    })
                : null,
          ),
          SizedBox(
            width: 24,
            child: Text(qty.toString(), textAlign: TextAlign.center),
          ),
          IconButton(
            icon: const Icon(Icons.add_circle),
            onPressed: () => setState(() => _cart[id] = qty + 1),
          ),
        ],
      ),
    );
  }
}

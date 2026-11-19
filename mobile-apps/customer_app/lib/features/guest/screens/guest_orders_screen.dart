import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import '../../auth/providers/auth_provider.dart';

/// Customer Orders Screen: In-stay room service & restaurant dining orders.
class GuestOrdersScreen extends StatefulWidget {
  const GuestOrdersScreen({super.key});

  @override
  State<GuestOrdersScreen> createState() => _GuestOrdersScreenState();
}

class _GuestOrdersScreenState extends State<GuestOrdersScreen> with SingleTickerProviderStateMixin {
  final ApiClient _api = ApiClient();
  late TabController _tabController;
  bool _loading = false;
  List<dynamic> _orders = [];
  List<dynamic> _reservations = [];

  @override
  void initState() {
    super.initState();
    _tabController = TabController(length: 2, vsync: this);
    _fetch();
  }

  @override
  void dispose() {
    _tabController.dispose();
    super.dispose();
  }

  Future<void> _fetch() async {
    final auth = context.read<AuthProvider>();
    if (!auth.isAuthenticated) {
      if (mounted) setState(() => _loading = false);
      return;
    }

    setState(() {
      _loading = true;
    });

    try {
      final res = await _api.get('/v1/user/in-stay/orders');
      List<dynamic> ordersList = [];
      if (res is Map && res['data'] is List) {
        ordersList = res['data'];
      } else if (res is List) {
        ordersList = res;
      } else if (res is Map && res['orders'] is List) {
        ordersList = res['orders'];
      }

      // Also try fetching dining reservations
      List<dynamic> resvList = [];
      try {
        final rRes = await _api.get('/v1/user/dining-reservations');
        if (rRes is Map && rRes['data'] is List) {
          resvList = rRes['data'];
        } else if (rRes is List) {
          resvList = rRes;
        }
      } catch (_) {}

      if (!mounted) return;
      setState(() {
        _orders = ordersList;
        _reservations = resvList;
        _loading = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
      });
    }
  }

  Color _statusColor(String status) {
    final s = status.toLowerCase();
    if (s.contains('deliver') || s.contains('complete') || s.contains('confirm')) return MistralColors.green;
    if (s.contains('prepar') || s.contains('cook') || s.contains('process')) return MistralColors.orange;
    if (s.contains('cancel') || s.contains('reject')) return MistralColors.red;
    return MistralColors.blue;
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();

    return Scaffold(
      backgroundColor: MistralColors.bg,
      appBar: AppBar(
        backgroundColor: MistralColors.surface,
        elevation: 0,
        title: const Text('My Orders & Dining', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 18, color: MistralColors.ink)),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: MistralColors.ink),
            onPressed: _fetch,
          ),
        ],
        bottom: TabBar(
          controller: _tabController,
          labelColor: MistralColors.orange,
          unselectedLabelColor: MistralColors.muted,
          indicatorColor: MistralColors.orange,
          indicatorWeight: 3,
          labelStyle: const TextStyle(fontWeight: FontWeight.w700, fontSize: 13),
          tabs: [
            Tab(text: 'Food & Room Service (${_orders.length})'),
            Tab(text: 'Table Bookings (${_reservations.length})'),
          ],
        ),
      ),
      body: !auth.isAuthenticated
          ? _buildGuestPrompt()
          : _loading
              ? const Center(child: CircularProgressIndicator())
              : TabBarView(
                  controller: _tabController,
                  children: [
                    _buildOrdersTab(),
                    _buildReservationsTab(),
                  ],
                ),
    );
  }

  Widget _buildGuestPrompt() {
    return Center(
      child: SingleChildScrollView(
        padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          crossAxisAlignment: CrossAxisAlignment.center,
          children: [
            Container(
              width: 80,
              height: 80,
              decoration: BoxDecoration(
                color: MistralColors.orange.withValues(alpha: 0.12),
                shape: BoxShape.circle,
              ),
              child: const Icon(Icons.receipt_long_rounded, size: 40, color: MistralColors.orange),
            ),
            const SizedBox(height: 20),
            const Text(
              'Track Your Food & Dining',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 18, fontWeight: FontWeight.w800, color: MistralColors.ink),
            ),
            const SizedBox(height: 8),
            const Text(
              'Sign in to view real-time updates for your room service orders and restaurant reservations.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 13, color: MistralColors.muted, height: 1.4),
            ),
            const SizedBox(height: 24),
            Center(
              child: ConstrainedBox(
                constraints: const BoxConstraints(maxWidth: 320),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    ElevatedButton.icon(
                      onPressed: () => context.push('/login'),
                      icon: const Icon(Icons.login_rounded, size: 18),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: MistralColors.orange,
                        foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 14),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                        elevation: 0,
                      ),
                      label: const Text('Sign In to Account', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                    ),
                    const SizedBox(height: 10),
                    OutlinedButton.icon(
                      onPressed: () => context.push('/guest/in-stay-order'),
                      icon: const Icon(Icons.restaurant_menu_rounded, size: 18),
                      style: OutlinedButton.styleFrom(
                        foregroundColor: MistralColors.ink,
                        side: const BorderSide(color: MistralColors.line),
                        padding: const EdgeInsets.symmetric(vertical: 13),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                      ),
                      label: const Text('Browse In-Stay Menu', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 14)),
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildOrdersTab() {
    if (_orders.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.lunch_dining_outlined, size: 60, color: MistralColors.muted),
              const SizedBox(height: 16),
              const Text('No Food Orders Yet', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16)),
              const SizedBox(height: 8),
              const Text('Craving delicious food? Order room service or browse dining outlets.', textAlign: TextAlign.center, style: TextStyle(color: MistralColors.muted, fontSize: 13)),
              const SizedBox(height: 20),
              ElevatedButton.icon(
                onPressed: () => context.push('/guest/in-stay-order'),
                icon: const Icon(Icons.add_shopping_cart_rounded, size: 18),
                label: const Text('Order Room Service'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: MistralColors.orange,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(MistralRadius.control)),
                ),
              ),
            ],
          ),
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView.separated(
        padding: const EdgeInsets.all(16),
        itemCount: _orders.length,
        separatorBuilder: (_, _) => const SizedBox(height: 12),
        itemBuilder: (context, i) {
          final order = Map<String, dynamic>.from(_orders[i] as Map);
          final status = (order['status'] ?? 'PENDING').toString().toUpperCase();
          final total = order['total_amount'] ?? order['total'] ?? 0;
          final items = (order['items'] as List<dynamic>?) ?? [];
          final orderNumber = order['order_number'] ?? order['id'] ?? 'N/A';
          final createdAt = order['created_at']?.toString().split('T').first ?? '';

          return Container(
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              borderRadius: BorderRadius.circular(MistralRadius.card),
              border: Border.all(color: MistralColors.line),
              boxShadow: [
                BoxShadow(color: Colors.black.withValues(alpha: 0.02), blurRadius: 8, offset: const Offset(0, 2)),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text('Order #$orderNumber', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 14)),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                      decoration: BoxDecoration(
                        color: _statusColor(status).withValues(alpha: 0.14),
                        borderRadius: BorderRadius.circular(MistralRadius.pill),
                      ),
                      child: Text(
                        status,
                        style: TextStyle(fontWeight: FontWeight.w700, fontSize: 11, color: _statusColor(status)),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text('Placed on: $createdAt', style: const TextStyle(fontSize: 11.5, color: MistralColors.muted)),
                const Divider(height: 18, color: MistralColors.line),
                if (items.isNotEmpty) ...[
                  ...items.take(3).map((item) {
                    final name = item['name'] ?? item['item_name'] ?? 'Item';
                    final qty = item['quantity'] ?? item['qty'] ?? 1;
                    final price = item['price'] ?? 0;
                    return Padding(
                      padding: const EdgeInsets.only(bottom: 4.0),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(child: Text('$qty x $name', style: const TextStyle(fontSize: 12.5, color: MistralColors.ink))),
                          Text('₹$price', style: const TextStyle(fontSize: 12.5, fontWeight: FontWeight.w600)),
                        ],
                      ),
                    );
                  }),
                  if (items.length > 3)
                    Text('+${items.length - 3} more items', style: const TextStyle(fontSize: 11, color: MistralColors.muted, fontStyle: FontStyle.italic)),
                  const SizedBox(height: 6),
                ],
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Total Amount', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 13)),
                    Text('₹$total', style: const TextStyle(fontWeight: FontWeight.w800, fontSize: 15, color: MistralColors.orange)),
                  ],
                ),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildReservationsTab() {
    if (_reservations.isEmpty) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.table_restaurant_outlined, size: 60, color: MistralColors.muted),
              const SizedBox(height: 16),
              const Text('No Table Bookings', style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16)),
              const SizedBox(height: 8),
              const Text('Reserve tables at verified hotel restaurants & dining outlets.', textAlign: TextAlign.center, style: TextStyle(color: MistralColors.muted, fontSize: 13)),
            ],
          ),
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _fetch,
      child: ListView.separated(
        padding: const EdgeInsets.all(16),
        itemCount: _reservations.length,
        separatorBuilder: (_, _) => const SizedBox(height: 12),
        itemBuilder: (context, i) {
          final resv = Map<String, dynamic>.from(_reservations[i] as Map);
          final outletName = resv['outlet_name'] ?? resv['restaurant'] ?? 'Restaurant';
          final date = resv['reservation_date'] ?? resv['date'] ?? '';
          final time = resv['reservation_time'] ?? resv['time'] ?? '';
          final guests = resv['guests'] ?? resv['guest_count'] ?? 2;
          final status = (resv['status'] ?? 'CONFIRMED').toString().toUpperCase();

          return Container(
            padding: const EdgeInsets.all(14),
            decoration: BoxDecoration(
              color: MistralColors.surface,
              borderRadius: BorderRadius.circular(MistralRadius.card),
              border: Border.all(color: MistralColors.line),
            ),
            child: Row(
              children: [
                Container(
                  width: 44,
                  height: 44,
                  decoration: BoxDecoration(
                    color: MistralColors.blue.withValues(alpha: 0.12),
                    shape: BoxShape.circle,
                  ),
                  child: const Icon(Icons.table_restaurant_rounded, color: MistralColors.blue),
                ),
                const SizedBox(width: 14),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(outletName, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                      const SizedBox(height: 2),
                      Text('$date at $time • $guests Guests', style: const TextStyle(fontSize: 12, color: MistralColors.muted)),
                    ],
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                  decoration: BoxDecoration(
                    color: _statusColor(status).withValues(alpha: 0.12),
                    borderRadius: BorderRadius.circular(MistralRadius.pill),
                  ),
                  child: Text(status, style: TextStyle(color: _statusColor(status), fontWeight: FontWeight.w700, fontSize: 11)),
                ),
              ],
            ),
          );
        },
      ),
    );
  }
}

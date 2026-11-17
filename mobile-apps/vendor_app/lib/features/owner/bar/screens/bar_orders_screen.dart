import 'package:flutter/material.dart';
import 'package:shared_core/core/theme/app_mistral_theme.dart';
import 'package:shared_core/core/api/api_client.dart';
import 'package:shared_core/core/config/app_config.dart';
import 'package:url_launcher/url_launcher.dart';

class BarOrdersScreen extends StatefulWidget {
  const BarOrdersScreen({super.key});

  @override
  State<BarOrdersScreen> createState() => _BarOrdersScreenState();
}

class _BarOrdersScreenState extends State<BarOrdersScreen> {
  final ApiClient _api = ApiClient();
  bool _isLoading = true;
  String? _loadError;
  List<Map<String, dynamic>> _orders = [];

  @override
  void initState() {
    super.initState();
    _fetchOrders();
  }

  /// Normalize an orders payload into a list of order maps. Handles:
  /// - bare List
  /// - paginator-shaped Map (`{data: [...], current_page, ...}`)
  /// - numerically-indexed Map (`{"0": {...}, "1": {...}}`)
  /// - `null` / unexpected shapes (empty list)
  List<Map<String, dynamic>> _asOrderList(dynamic raw) {
    if (raw == null) return <Map<String, dynamic>>[];
    if (raw is List) {
      return raw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
    }
    if (raw is Map) {
      final data = raw['data'];
      if (data is List) {
        return data.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
      }
      return raw.values.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList();
    }
    return <Map<String, dynamic>>[];
  }

  Future<void> _fetchOrders() async {
    try {
      final response = await _api.get('/features/bar/orders');
      if (!mounted) return;
      dynamic ordersField;
      if (response is Map) {
        ordersField = response['orders'];
      } else if (response is List) {
        ordersField = response;
      }
      setState(() {
        _orders = _asOrderList(ordersField);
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

  Color _getStatusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'pending': return MistralColors.orange;
      case 'served': return MistralColors.blue;
      case 'paid': return MistralColors.green;
      case 'cancelled': return MistralColors.red;
      default: return MistralColors.muted;
    }
  }

  void _showOrderDetails(Map<String, dynamic> order) {
    final itemsRaw = order['items'];
    final items = (itemsRaw is List)
        ? itemsRaw.whereType<Map>().map((e) => Map<String, dynamic>.from(e)).toList()
        : <Map<String, dynamic>>[];

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (context) {
        return Container(
          padding: const EdgeInsets.all(24),
          height: MediaQuery.of(context).size.height * 0.7,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Text('Bar Order #${order['id'] ?? ''}', style: const TextStyle(fontSize: 24, fontWeight: FontWeight.bold)),
                  IconButton(icon: const Icon(Icons.close), onPressed: () => Navigator.pop(context)),
                ],
              ),
              const Divider(),
              ListTile(
                title: const Text('Status'),
                trailing: Chip(
                  label: Text(order['status']?.toString().toUpperCase() ?? 'UNKNOWN', style: const TextStyle(color: MistralColors.ink)),
                  backgroundColor: _getStatusColor(order['status']?.toString()),
                ),
              ),
              ListTile(
                title: const Text('Guest / Table'),
                trailing: Text(
                  (order['table'] ?? order['guest_name'] ?? 'Walk-in').toString(),
                  style: const TextStyle(fontWeight: FontWeight.bold),
                ),
              ),
              ListTile(
                title: const Text('Total Amount'),
                trailing: Text('₹${order['total_amount'] ?? '0.00'}', style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              ),
              const SizedBox(height: 16),
              const Text('Items', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 18)),
              Expanded(
                child: ListView.builder(
                  itemCount: items.length,
                  itemBuilder: (context, index) {
                    final item = items[index];
                    return ListTile(
                      title: Text(item['item_name']?.toString() ?? 'Item'),
                      subtitle: Text('Qty: ${item['quantity'] ?? 0}'),
                      trailing: Text('₹${item['subtotal'] ?? 0}'),
                    );
                  },
                ),
              ),
              if (order['status'] != 'paid')
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    style: ElevatedButton.styleFrom(backgroundColor: MistralColors.green, foregroundColor: Colors.white, padding: const EdgeInsets.all(16)),
                    onPressed: () async {
                      try {
                        await _api.post('/features/bar/orders/status/${order['id']}', {'status': 'paid'});
                        if (context.mounted) {
                          Navigator.pop(context);
                          _fetchOrders();
                        }
                      } catch (e) {
                        if (context.mounted) {
                          ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: $e')));
                        }
                      }
                    },
                    child: const Text('Mark as Paid'),
                  ),
                ),
              const SizedBox(height: 8),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  icon: const Icon(Icons.print),
                  label: Text(order['booking_id'] != null ? 'Bound to Booking #${order['booking_id']}' : 'Print 3-inch Receipt'),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: order['booking_id'] != null ? MistralColors.muted : MistralColors.steel950,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.all(16),
                  ),
                  onPressed: () async {
                    if (order['booking_id'] != null) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(
                          SnackBar(content: Text('Print the main booking invoice — this order is consolidated into Booking #${order['booking_id']}.')),
                        );
                      }
                      return;
                    }
                    final url = Uri.parse('${AppConfig.baseDomain}/vendor/print/bot/${order['id']}');
                    try {
                      await launchUrl(url, mode: LaunchMode.externalApplication);
                    } catch (e) {
                      if (context.mounted) {
                        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Unable to open print: $e')));
                      }
                    }
                  },
                ),
              )
            ],
          ),
        );
      },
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
                'Could not load bar orders',
                style: TextStyle(color: MistralColors.ink, fontSize: 16, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 8),
              Text(_loadError!, textAlign: TextAlign.center, style: const TextStyle(color: MistralColors.muted, fontSize: 12)),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: () {
                  setState(() => _isLoading = true);
                  _fetchOrders();
                },
                icon: const Icon(Icons.refresh),
                label: const Text('Retry'),
              ),
            ],
          ),
        ),
      );
    }

    return Scaffold(
      backgroundColor: Colors.transparent,
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Bar Orders', style: TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: MistralColors.ink)),
                IconButton(
                  icon: const Icon(Icons.refresh, color: MistralColors.ink),
                  onPressed: () {
                    setState(() => _isLoading = true);
                    _fetchOrders();
                  },
                )
              ],
            ),
            const SizedBox(height: 12),
            Expanded(
              child: _orders.isEmpty
                  ? const Center(child: Text('No orders found.', style: TextStyle(color: MistralColors.muted)))
                  : ListView.separated(
                      itemCount: _orders.length,
                      separatorBuilder: (context, index) => Divider(height: 1, color: MistralColors.line),
                      itemBuilder: (context, index) {
                        final order = _orders[index];
                        final status = order['status']?.toString() ?? 'unknown';
                        return ListTile(
                          leading: CircleAvatar(
                            backgroundColor: _getStatusColor(status).withOpacity(0.2),
                            child: Icon(Icons.liquor, color: _getStatusColor(status)),
                          ),
                          title: Text(
                            'Order #${order['id'] ?? ''} - ₹${order['total_amount'] ?? '0.00'}',
                            style: const TextStyle(color: MistralColors.ink),
                          ),
                          subtitle: Text(
                            '${order['guest_name'] ?? 'Walk-in'} • Table: ${order['table'] ?? 'None'}',
                            style: const TextStyle(color: MistralColors.muted),
                          ),
                          trailing: Chip(
                            label: Text(status.toUpperCase(), style: const TextStyle(color: MistralColors.ink, fontSize: 10)),
                            backgroundColor: _getStatusColor(status),
                          ),
                          onTap: () => _showOrderDetails(order),
                        );
                      },
                    ),
            ),
          ],
        ),
      ),
    );
  }
}
